<?php

namespace App\Http\Controllers;

use App\Models\BookCopy;
use Illuminate\Support\Facades\DB;

class LowStockController extends Controller
{
    public function index()
    {
        $books = DB::table('books')
            ->leftJoin('book_copies', function ($join) {
                $join->on('books.id', '=', 'book_copies.book_id')
                    ->where('book_copies.status', '=', 'available');
            })
            ->select(
                'books.id',
                'books.title',
                DB::raw('COUNT(book_copies.id) as available_copies')
            )
            ->groupBy('books.id', 'books.title')
            ->havingRaw('COUNT(book_copies.id) <= 2')
            ->orderBy('available_copies')
            ->get();

        return view('low-stock.index', compact('books'));
    }
}
