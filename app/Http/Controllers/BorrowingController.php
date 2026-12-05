<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingItem;
use App\Models\BookCopy;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\InventoryTransaction;

class BorrowingController extends Controller
{
    // Display borrowing records
    // Display and search borrowing records
    public function index(Request $request)
    {
        $query = Borrowing::with([
            'member',
            'processor',
            'items.bookCopy.book'
        ]);

        // Search by member name or member code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('member', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('member_code', 'like', "%{$search}%");
            });
        }

        // Filter by borrowing status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $borrowings = $query->latest()->get();

        $search = $request->search;
        $status = $request->status;

        return view('borrowings.index', compact(
            'borrowings',
            'search',
            'status'
        ));
    }

    // Show borrowing form
    public function create()
    {
        $members = Member::where('status', 'active')
            ->orderBy('name')
            ->get();

        $copies = BookCopy::with('book')
            ->where('status', 'available')
            ->orderBy('barcode')
            ->get();

        return view('borrowings.create', compact('members', 'copies'));
    }

    // Save borrowing record
    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_copies' => ['required', 'array', 'min:1'],
            'book_copies.*' => ['required', 'distinct', 'exists:book_copies,id'],
        ]);

        DB::transaction(function () use ($validated) {

            // Lock and verify selected copies
            $copies = BookCopy::whereIn('id', $validated['book_copies'])
                ->lockForUpdate()
                ->get();

            if (
                $copies->count() !== count($validated['book_copies']) ||
                $copies->contains(fn ($copy) => $copy->status !== 'available')
            ) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'book_copies' => 'One or more selected copies are no longer available.',
                ]);
            }

            // Verify member is still active
            $member = Member::whereKey($validated['member_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($member->status !== 'active') {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'member_id' => 'This member is not eligible to borrow books.',
                ]);
            }

            // Create main borrowing record
            $borrowing = Borrowing::create([
                'member_id' => $member->id,
                'processed_by' => Auth::id(),
                'borrowed_at' => now(),
                'status' => 'active',
            ]);

            // Create one borrowing item for each copy
            foreach ($copies as $copy) {

                BorrowingItem::create([
                    'borrowing_id' => $borrowing->id,
                    'book_copy_id' => $copy->id,
                    'due_date' => now()->addDays(7)->toDateString(),
                    'return_status' => 'borrowed',
                ]);

                // Mark physical copy as borrowed
                $copy->update([
                    'status' => 'borrowed',
                ]);
                InventoryTransaction::create([
                    'book_copy_id' => $copy->id,
                    'user_id' => Auth::id(),
                    'transaction_type' => 'borrowed',
                    'description' => 'Book borrowed by member ID: ' . $member->id,
                    'transaction_date' => now(),
                ]);
            }
        });

        

        return redirect()->route('borrowings.index')
            ->with('success', 'Books borrowed successfully. Due date is 7 days from today.');
    }

    public function show(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }

    public function edit(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }

    public function destroy(Borrowing $borrowing)
    {
        return redirect()->route('borrowings.index');
    }
}
