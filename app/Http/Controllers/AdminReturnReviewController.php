<?php

namespace App\Http\Controllers;

use App\Models\ReturnReview;
use App\Models\Member;
use App\Models\MemberStatusHistory;
use App\Models\MemberGradeHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminReturnReviewController extends Controller
{
    // Display all return reviews
    public function index()
    {
        $reviews = ReturnReview::with([
            'member',
            'borrowingItem.bookCopy.book'
        ])
        ->latest()
        ->get();

        return view('admin.return-reviews.index', compact('reviews'));
    }

    // Approve a member's reactivation
    public function approve(Request $request, ReturnReview $returnReview)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $returnReview) {

            $review = ReturnReview::whereKey($returnReview->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($review->admin_decision !== 'pending') {
                throw ValidationException::withMessages([
                    'review' => 'This review has already been processed.',
                ]);
            }

            $member = Member::whereKey($review->member_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($member->status !== 'blacklisted') {
                throw ValidationException::withMessages([
                    'review' => 'This member is not currently blacklisted.',
                ]);
            }

            $oldStatus = $member->status;
            $oldGrade = $member->grade;

            // Reactivate the member and assign grade F
            $member->forceFill([
                'status' => 'active',
                'grade' => 'F',
                'reactivated_at' => now(),
                'reactivated_by' => Auth::id(),
            ])->save();

            // Record status history
            MemberStatusHistory::create([
                'member_id' => $member->id,
                'old_status' => $oldStatus,
                'new_status' => 'active',
                'reason' => 'Admin approved reactivation after the no-return book was returned.',
                'changed_by' => Auth::id(),
            ]);

            // Record grade history if the grade changed
            if ($oldGrade !== 'F') {
                MemberGradeHistory::create([
                    'member_id' => $member->id,
                    'old_grade' => $oldGrade,
                    'new_grade' => 'F',
                    'reason' => 'Grade reset to F after admin-approved reactivation.',
                    'changed_by' => Auth::id(),
                ]);
            }

            // Record the admin decision
            $review->update([
                'admin_decision' => 'approved',
                'admin_note' => $validated['admin_note'] ?? null,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.return-reviews.index')
            ->with('success', 'Review approved. Member has been reactivated with grade F.');
    }

    // Reject a member's reactivation
    public function reject(Request $request, ReturnReview $returnReview)
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $returnReview) {

            $review = ReturnReview::whereKey($returnReview->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($review->admin_decision !== 'pending') {
                throw ValidationException::withMessages([
                    'review' => 'This review has already been processed.',
                ]);
            }

            $member = Member::whereKey($review->member_id)
                ->lockForUpdate()
                ->firstOrFail();

            // The member must remain blacklisted
            if ($member->status !== 'blacklisted') {
                throw ValidationException::withMessages([
                    'review' => 'The member is not currently blacklisted.',
                ]);
            }

            $review->update([
                'admin_decision' => 'rejected',
                'admin_note' => $validated['admin_note'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);
        });

        return redirect()->route('admin.return-reviews.index')
            ->with('success', 'Review rejected. The member remains blacklisted.');
    }
}