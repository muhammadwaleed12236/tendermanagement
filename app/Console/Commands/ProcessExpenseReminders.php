<?php

namespace App\Console\Commands;

use App\Models\Expense;
use App\Models\ExpenseReminder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ProcessExpenseReminders extends Command
{
    protected $signature = 'expenses:check-reminders';
    protected $description = 'Synchronize and update due/overdue/snoozed universal expense payment reminders';

    public function handle(): int
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();

        // Ensure all active module expenses with a due date have a reminder record
        $expenses = Expense::module()
            ->whereNotNull('due_date')
            ->get();

        $synced = 0;
        foreach ($expenses as $expense) {
            if (ExpenseReminder::syncForExpense($expense)) {
                $synced++;
            }
        }

        // Release snoozed reminders whose snooze period expired
        $unsnoozed = ExpenseReminder::where('status', 'snoozed')
            ->whereNotNull('snoozed_until')
            ->where('snoozed_until', '<=', $now)
            ->get();

        foreach ($unsnoozed as $rem) {
            $newStatus = ($rem->due_date && $rem->due_date->lt($today)) ? 'overdue' : 'due';
            $rem->update([
                'status' => $newStatus,
                'snoozed_until' => null,
            ]);
        }

        // Promote pending reminders that crossed due_date or 24h remind_at without duplicating last_notified_at
        $pending = ExpenseReminder::whereIn('status', ['pending', 'due'])
            ->with('expense')
            ->get();

        $triggered = 0;
        foreach ($pending as $rem) {
            if (!$rem->expense || in_array($rem->expense->status, ['paid', 'cancelled'], true)) {
                $rem->update(['status' => 'completed', 'completed_at' => $now]);
                continue;
            }
            $due = $rem->due_date?->copy()->startOfDay();
            if ($due && $due->lt($today) && $rem->status !== 'overdue') {
                $rem->update([
                    'status' => 'overdue',
                    'last_notified_at' => $rem->last_notified_at ?: $now,
                ]);
                $triggered++;
            } elseif ($rem->isTriggerableNow($now) && $rem->status === 'pending') {
                $rem->update([
                    'status' => 'due',
                    'last_notified_at' => $rem->last_notified_at ?: $now,
                ]);
                $triggered++;
            }
        }

        $this->info("Processed {$synced} expenses; triggered/updated {$triggered} active reminders.");
        return self::SUCCESS;
    }
}
