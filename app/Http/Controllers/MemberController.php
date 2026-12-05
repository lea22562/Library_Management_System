<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MemberGradeHistory;
use App\Models\MemberStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // List all members
    public function index(Request $request)
    {
        $query = Member::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('member_code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $query->get();

        $search = $request->search;
        $status = $request->status;
        $grade = $request->grade;

        return view('members.index', compact(
            'members',
            'search',
            'status',
            'grade'
        ));
    }

    // Show create form
    public function create()
    {
        return view('members.create');
    }

    // Save new member
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'grade' => ['required', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'joined_at' => ['nullable', 'date'],
        ]);

        $validated['member_code'] = $this->generateMemberCode();
        $validated['status'] = 'active';
        $validated['joined_at'] = $validated['joined_at'] ?? now()->toDateString();

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Member registered successfully.');
    }

    // Show member details + history
    public function show(Member $member)
    {
        $member->load([
            'gradeHistory.changedBy',
            'statusHistory.changedBy',
            'borrowings.items.bookCopy.book',
        ]);

        return view('members.show', compact('member'));
    }

    // Show edit form
    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    // Update member
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'grade' => ['required', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'joined_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($validated, $member) {
            $oldGrade = $member->grade;

            $member->update($validated);

            // Record grade change if it changed
            if ($oldGrade !== $validated['grade']) {
                MemberGradeHistory::create([
                    'member_id' => $member->id,
                    'old_grade' => $oldGrade,
                    'new_grade' => $validated['grade'],
                    'reason' => 'Grade updated by staff.',
                    'changed_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('members.index')
            ->with('success', 'Member updated successfully.');
    }

    // Delete member (only if no active borrowings)
    public function destroy(Member $member)
    {
        $hasActiveBorrowings = $member->borrowings()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveBorrowings) {
            return redirect()->route('members.index')
                ->with('error', 'Cannot delete member with active borrowings.');
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member deleted successfully.');
    }

    // Manually blacklist a member
    public function blacklist(Request $request, Member $member)
    {
        $validated = $request->validate([
            'blacklist_reason' => ['required', 'string', 'max:1000'],
        ]);

        if ($member->status === 'blacklisted') {
            return redirect()->back()
                ->with('error', 'This member is already blacklisted.');
        }

        DB::transaction(function () use ($validated, $member) {
            $oldStatus = $member->status;

            $member->update([
                'status' => 'blacklisted',
                'blacklisted_at' => now(),
                'blacklist_reason' => $validated['blacklist_reason'],
            ]);

            MemberStatusHistory::create([
                'member_id' => $member->id,
                'old_status' => $oldStatus,
                'new_status' => 'blacklisted',
                'reason' => $validated['blacklist_reason'],
                'changed_by' => Auth::id(),
            ]);
        });

        return redirect()->route('members.show', $member)
            ->with('success', 'Member has been blacklisted.');
    }

    // Manually reactivate a member
    public function reactivate(Request $request, Member $member)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'reset_grade' => ['nullable', 'boolean'],
        ]);

        if ($member->status !== 'blacklisted') {
            return redirect()->back()
                ->with('error', 'Only blacklisted members can be reactivated.');
        }

        DB::transaction(function () use ($validated, $member, $request) {
            $oldStatus = $member->status;
            $oldGrade = $member->grade;
            $resetGrade = $request->boolean('reset_grade');

            $updateData = [
                'status' => 'active',
                'reactivated_at' => now(),
                'reactivated_by' => Auth::id(),
                'blacklist_reason' => null,
            ];

            if ($resetGrade) {
                $updateData['grade'] = 'F';
            }

            $member->update($updateData);

            MemberStatusHistory::create([
                'member_id' => $member->id,
                'old_status' => $oldStatus,
                'new_status' => 'active',
                'reason' => $validated['reason'],
                'changed_by' => Auth::id(),
            ]);

            if ($resetGrade && $oldGrade !== 'F') {
                MemberGradeHistory::create([
                    'member_id' => $member->id,
                    'old_grade' => $oldGrade,
                    'new_grade' => 'F',
                    'reason' => 'Grade reset to F on reactivation.',
                    'changed_by' => Auth::id(),
                ]);
            }
        });

        return redirect()->route('members.show', $member)
            ->with('success', 'Member has been reactivated.');
    }

    // Set member to inactive
    public function setInactive(Request $request, Member $member)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        if ($member->status === 'inactive') {
            return redirect()->back()
                ->with('error', 'This member is already inactive.');
        }

        $hasActiveBorrowings = $member->borrowings()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveBorrowings) {
            return redirect()->back()
                ->with('error', 'Cannot set inactive while member has active borrowings.');
        }

        DB::transaction(function () use ($validated, $member) {
            $oldStatus = $member->status;

            $member->update([
                'status' => 'inactive',
            ]);

            MemberStatusHistory::create([
                'member_id' => $member->id,
                'old_status' => $oldStatus,
                'new_status' => 'inactive',
                'reason' => $validated['reason'],
                'changed_by' => Auth::id(),
            ]);
        });

        return redirect()->route('members.show', $member)
            ->with('success', 'Member set to inactive.');
    }

    // Generate unique member code: MEM-0001, MEM-0002, ...
    private function generateMemberCode(): string
    {
        $lastMember = Member::orderByDesc('id')->first();
        $nextNumber = $lastMember
            ? ((int) substr($lastMember->member_code, 4)) + 1
            : 1;

        return 'MEM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}