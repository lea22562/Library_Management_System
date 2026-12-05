<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Http\Request;
use App\Models\InventoryTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BookCopyController extends Controller
{
    // Display all physical book copies
    public function index()
    {
        $copies = BookCopy::with('book')
            ->latest()
            ->get();

        return view('book_copies.index', compact('copies'));
    }

    // Show form to register a physical copy
    public function create()
    {
        $books = Book::orderBy('title')->get();

        return view('book_copies.create', compact('books'));
    }

    // Save a new physical copy
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'barcode' => ['required', 'unique:book_copies,barcode'],
            'shelf_location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', 'in:good,fair,poor'],
            'acquired_at' => ['nullable', 'date'],
        ]);

        $validated['status'] = 'available';

        DB::transaction(function () use ($validated) {

            $copy = BookCopy::create($validated);

            InventoryTransaction::create([
                'book_copy_id' => $copy->id,
                'user_id' => Auth::id(),
                'transaction_type' => 'acquired',
                'description' => 'New physical book copy acquired.',
                'transaction_date' => now(),
            ]);
        });

        return redirect()->route('book-copies.index')
            ->with('success', 'Physical book copy added successfully.');
    }


    // Show edit form
    public function edit(BookCopy $bookCopy)
    {
        $bookCopy->load('book');

        return view('book_copies.edit', compact('bookCopy'));
    }

    public function update(Request $request, BookCopy $bookCopy)
    {
        $validated = $request->validate([
            'shelf_location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', 'in:good,fair,poor'],
            'status' => ['required', 'in:available,borrowed,damaged,lost'],
        ]);

        // Do not allow staff to mark a borrowed copy as lost or available.
        if ($bookCopy->status === 'borrowed' &&
            $validated['status'] !== 'borrowed') {
            return redirect()->back()
                ->with('error', 'A borrowed copy cannot be changed directly. Process its return first.');
        }

        DB::transaction(function () use ($validated, $bookCopy) {
            $oldCondition = $bookCopy->condition;
            $oldStatus = $bookCopy->status;

            $bookCopy->update($validated);

            // Record damaged transaction
            if (
                $validated['condition'] === 'poor' &&
                $oldCondition !== 'poor'
            ) {
                InventoryTransaction::create([
                    'book_copy_id' => $bookCopy->id,
                    'user_id' => Auth::id(),
                    'transaction_type' => 'damaged',
                    'description' => 'Book copy condition changed to poor.',
                    'transaction_date' => now(),
                ]);
            }

            // Record lost transaction
            if (
                $validated['status'] === 'lost' &&
                $oldStatus !== 'lost'
            ) {
                InventoryTransaction::create([
                    'book_copy_id' => $bookCopy->id,
                    'user_id' => Auth::id(),
                    'transaction_type' => 'lost',
                    'description' => 'Book copy marked as lost.',
                    'transaction_date' => now(),
                ]);
            }
        });

        return redirect()->route('book-copies.index')
            ->with('success', 'Physical book copy updated successfully.');
    }

    

        

    // Delete a physical copy
    
    public function destroy(BookCopy $bookCopy)
    {
        // Do not delete a borrowed copy.
        if ($bookCopy->status === 'borrowed') {
            return redirect()->route('book-copies.index')
                ->with('error', 'Cannot delete a borrowed book copy.');
        }

        // Preserve copies that have inventory history.
        if ($bookCopy->inventoryTransactions()->exists()) {
            return redirect()->route('book-copies.index')
                ->with('error', 'Cannot delete this copy because it has inventory transaction history.');
        }

        // Preserve copies that have borrowing history.
        if ($bookCopy->borrowingItems()->exists()) {
            return redirect()->route('book-copies.index')
                ->with('error', 'Cannot delete this copy because it has borrowing history.');
        }

        $bookCopy->delete();

        return redirect()->route('book-copies.index')
            ->with('success', 'Physical book copy deleted successfully.');
    }

}
