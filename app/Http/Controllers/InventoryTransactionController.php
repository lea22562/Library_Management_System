<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class InventoryTransactionController extends Controller
{
    
    public function index(Request $request)
    {
        $query = InventoryTransaction::with([
            'bookCopy.book',
            'user'
        ]);

        // Search by book title or barcode
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('bookCopy', function ($copyQuery) use ($search) {
                $copyQuery->where('barcode', 'like', "%{$search}%")
                    ->orWhereHas('book', function ($bookQuery) use ($search) {
                        $bookQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by transaction type
        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('transaction_date', $request->date);
        }

        $transactions = $query
        ->latest('transaction_date')
        ->paginate(10)
        ->withQueryString();

        return view('inventory-transactions.index', compact('transactions'));
    }

}