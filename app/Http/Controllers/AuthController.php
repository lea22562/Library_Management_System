<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Member;
use App\Models\BorrowingItem;

class AuthController extends Controller
{
    // Display the login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Process login
    public function login(Request $request)
    {
        // Validate the submitted information
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Check email and password
        if (Auth::attempt($credentials)) {

            // Regenerate session for security
            $request->session()->regenerate();

            // Redirect to dashboard
            if (Auth::user()->role === 'admin') {
                    return redirect()->route('admin.dashboard');
                }

                if (Auth::user()->role === 'librarian') {
                    return redirect()->route('librarian.dashboard');
                }

            Auth::logout();

        return redirect('/login');
          }

        // Login failed
        return back()->withErrors([
            'email' => 'The email or password is incorrect.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // Admin dashboard
    public function adminDashboard()
    {
        $stats = $this->getDashboardStats();

        return view('admin.dashboard', compact('stats'));
    }

    // Librarian dashboard
    public function librarianDashboard()
    {
        $stats = $this->getDashboardStats();

        return view('librarian.dashboard', compact('stats'));
    }

    // Dashboard statistics
    private function getDashboardStats()
    {

        return [

            'total_books' => Book::count(),

            'total_copies' => BookCopy::count(),

            'available_copies' => BookCopy::where('status', 'available')->count(),

            'borrowed_copies' => BookCopy::where('status', 'borrowed')->count(),

            'total_members' => Member::count(),

            'active_members' => Member::where('status', 'active')->count(),

            'blacklisted_members' => Member::where('status', 'blacklisted')->count(),

            'overdue_books' => BorrowingItem::where(function ($query) {
                $query->whereIn('return_status', ['late', 'no_return'])
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('return_status', 'borrowed')
                            ->whereDate('due_date', '<', today());
                    });
            })->count(),


            'lost_copies' => \App\Models\BookCopy::where(
                'status',
                'lost'
            )->count(),

            'damaged_copies' => \App\Models\BookCopy::where(
                'status',
                'damaged'
            )->count(),

            'low_stock_books' => \App\Models\Book::whereHas('copies', function ($query) {
                $query->where('status', 'available');
            }, '<=', 2)->count(),
        ];
    }
}