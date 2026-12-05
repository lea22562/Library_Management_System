<?php

namespace App\Http\Controllers;
use App\Models\ReturnReview;
use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\BorrowingItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\InventoryTransaction;

class ReturnController extends Controller
{
    // Display borrowed books and their due dates
    public function index()
    {
        $items = BorrowingItem::with([
            'borrowing.member',
            'bookCopy.book'
        ])
        ->whereIn('return_status', ['borrowed', 'late', 'no_return'])
        ->orderBy('due_date')
        ->get();

        return view('returns.index', compact('items'));
    }

    // Process a normal book return
    public function complete(Request $request, BorrowingItem $borrowingItem)
    {
        $validated = $request->validate([
            'condition_on_return' => [
                'required',
                'in:good,fair,poor'
            ],
        ]);

        DB::transaction(function () use ($validated, $borrowingItem) {

            // Lock the borrowing item before processing
            $item = BorrowingItem::whereKey($borrowingItem->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($item->return_status !== 'borrowed') {
                throw ValidationException::withMessages([
                    'return' => 'This book has already been processed or is not eligible for a normal return.',
                ]);
            }

            $copy = $item->bookCopy()
                ->lockForUpdate()
                ->firstOrFail();

            // Determine whether the return is late
            $returnStatus = today()->gt($item->due_date)
                ? 'late'
                : 'returned';

            // Record the return
            $item->update([
                'returned_at' => now(),
                'return_status' => $returnStatus,
                'condition_on_return' => $validated['condition_on_return'],
            ]);

            // Update the physical copy
            $copy->update([
                'status' => 'available',
                'condition' => $validated['condition_on_return'],
            ]);
            InventoryTransaction::create([
                'book_copy_id' => $copy->id,
                'user_id' => Auth::id(),
                'transaction_type' => 'returned',
                'description' => 'Book returned from borrowing item ID: ' . $item->id,
                'transaction_date' => now(),
            ]);

            // Complete the borrowing if all items are returned
            $borrowing = Borrowing::findOrFail($item->borrowing_id);

            $remainingItems = $borrowing->items()
                ->whereIn('return_status', ['borrowed', 'no_return'])
                ->exists();

            if (!$remainingItems) {
                $borrowing->update([
                    'status' => 'completed',
                ]);
            }
        });

        return redirect()->route('returns.index')
            ->with('success', 'Book returned successfully.');
    }
    // Process a book returned after being marked as no_return
    public function completeNoReturn(Request $request, BorrowingItem $borrowingItem)
    {
        $validated = $request->validate([
            'condition_on_return' => [
                'required',
                'in:good,fair,poor'
            ],
            'member_explanation' => [
                'nullable',
                'string',
                'max:1000'
            ],
        ]);

        DB::transaction(function () use ($validated, $borrowingItem) {

            // Lock the borrowing item
            $item = BorrowingItem::whereKey($borrowingItem->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only allow books already marked no_return
            if ($item->return_status !== 'no_return') {
                throw ValidationException::withMessages([
                    'return' => 'This book is not eligible for this special return process.',
                ]);
            }

            // Get the book copy
            $copy = $item->bookCopy()
                ->lockForUpdate()
                ->firstOrFail();

            // Get borrowing and member
            $borrowing = Borrowing::findOrFail($item->borrowing_id);

            $member = \App\Models\Member::whereKey($borrowing->member_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate pending reviews
            $existingReview = ReturnReview::where(
                'borrowing_item_id',
                $item->id
            )
                ->where('admin_decision', 'pending')
                ->exists();

            if ($existingReview) {
                throw ValidationException::withMessages([
                    'return' => 'An admin review is already pending for this book.',
                ]);
            }

            // Record the physical return
            $item->update([
                'return_status' => 'returned_after_no_return',
                'returned_at' => now(),
                'condition_on_return' => $validated['condition_on_return'],
            ]);

            // Update physical book condition
            $copy->update([
                'status' => $validated['condition_on_return'] === 'poor'
                    ? 'damaged'
                    : 'available',
                'condition' => $validated['condition_on_return'],
            ]);
            InventoryTransaction::create([
                'book_copy_id' => $copy->id,
                'user_id' => Auth::id(),
                'transaction_type' => 'returned',
                'description' => 'Book returned after no_return status. Borrowing item ID: ' . $item->id,
                'transaction_date' => now(),
            ]);

            // Create an admin review request
            ReturnReview::create([
                'borrowing_item_id' => $item->id,
                'member_id' => $member->id,
                'submitted_at' => now(),
                'book_condition' => $validated['condition_on_return'],
                'member_explanation' => $validated['member_explanation'] ?? null,
                'admin_decision' => 'pending',
            ]);

            // Keep the member blacklisted until admin approval
            if ($member->status !== 'blacklisted') {
                throw ValidationException::withMessages([
                    'return' => 'This member must remain blacklisted during the review process.',
                ]);
            }

            // Complete borrowing if no unfinished items remain
            $remainingItems = $borrowing->items()
                ->whereIn('return_status', ['borrowed', 'no_return'])
                ->exists();

            if (!$remainingItems) {
                $borrowing->update([
                    'status' => 'completed',
                ]);
            }
        });

        return redirect()->route('returns.index')
            ->with('success', 'Book returned. Admin review is now pending.');
    }
}
