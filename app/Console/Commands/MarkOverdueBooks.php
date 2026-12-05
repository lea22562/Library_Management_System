<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\BorrowingItem;
use App\Models\Member;
use App\Models\MemberStatusHistory;

class MarkOverdueBooks extends Command
{
    protected $signature = 'books:mark-no-return';

    protected $description = 'Mark books overdue by 15 days as no return and blacklist their members';

    public function handle(): int
    {
        // Find borrowed books that are at least 15 days overdue.
        $overdueItems = BorrowingItem::where('return_status', 'borrowed')
            ->whereDate('due_date', '<=', today()->subDays(15))
            ->get();

        $count = 0;

        foreach ($overdueItems as $overdueItem) {
            DB::transaction(function () use ($overdueItem, &$count) {

                // Lock the borrowing item to prevent conflicting updates.
                $item = BorrowingItem::whereKey($overdueItem->id)
                    ->lockForUpdate()
                    ->first();

                // Check again in case its status changed.
                if (!$item || $item->return_status !== 'borrowed') {
                    return;
                }

                // Find the borrowing record and its member.
                $borrowing = $item->borrowing;
                $member = Member::whereKey($borrowing->member_id)
                    ->lockForUpdate()
                    ->first();

                if (!$member) {
                    return;
                }

                // Mark the book as no return.
                $item->update([
                    'return_status' => 'no_return',
                    'no_return_marked_at' => now(),
                ]);

                // Build a reason for the blacklist record.
                $item->load('bookCopy.book');

                $bookTitle = $item->bookCopy->book->title ?? 'Unknown book';
                $barcode = $item->bookCopy->barcode ?? 'Unknown barcode';

                $reason = "Book '{$bookTitle}' (barcode: {$barcode}) "
                    . "was not returned within 15 days after its due date.";

                // Only create history when the member changes status.
                if ($member->status !== 'blacklisted') {
                    MemberStatusHistory::create([
                        'member_id' => $member->id,
                        'old_status' => $member->status,
                        'new_status' => 'blacklisted',
                        'reason' => $reason,
                        'changed_by' => null,
                    ]);
                }

                // Keep the member blacklisted.
               $member->update([
                    'status' => 'blacklisted',
                    'blacklisted_at' => $member->blacklisted_at ?? now(),
                    'blacklist_reason' => $member->blacklist_reason ?? $reason,
                ]);

                $count++;
            });
        }

        $this->info("Processed {$count} overdue book(s).");

        return self::SUCCESS;
    }
}
