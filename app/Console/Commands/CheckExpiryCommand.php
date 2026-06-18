<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BusinessDocument;
use App\Models\ReminderLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckExpiryCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'documents:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates document expiry statuses and logs notifications for upcoming expiries.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting document expiry check...');
        
        $documents = BusinessDocument::with('business')->get();
        $today = Carbon::today();
        $updatesCount = 0;
        $remindersCount = 0;

        foreach ($documents as $doc) {
            $expiry = Carbon::parse($doc->expiry_date)->startOfDay();
            $oldStatus = $doc->status;
            
            // 1. Calculate dynamic status
            $newStatus = $doc->calculated_status;

            if ($oldStatus !== $newStatus) {
                $doc->status = $newStatus;
                $doc->save();
                $updatesCount++;
                $this->info("Updated Document ID {$doc->id} status: {$oldStatus} -> {$newStatus}");
            }

            // 2. Reminder thresholds check
            $daysDiff = $today->diffInDays($expiry, false); // Days until expiry (positive if in future, negative if past)
            
            $reminderType = null;
            if ($daysDiff === 30) {
                $reminderType = '30_days';
            } elseif ($daysDiff === 15) {
                $reminderType = '15_days';
            } elseif ($daysDiff === 7) {
                $reminderType = '7_days';
            } elseif ($daysDiff === 0) {
                $reminderType = 'on_expiry';
            }

            if ($reminderType) {
                // Find all users belonging to this Mother Business
                $motherBusinessId = $doc->business->mother_business_id;
                $users = User::where('mother_business_id', $motherBusinessId)->get();

                foreach ($users as $user) {
                    // Check if reminder was already sent
                    $exists = ReminderLog::where('document_id', $doc->id)
                        ->where('user_id', $user->id)
                        ->where('reminder_type', $reminderType)
                        ->exists();

                    if (!$exists) {
                        // Create reminder log
                        ReminderLog::create([
                            'document_id' => $doc->id,
                            'user_id' => $user->id,
                            'reminder_type' => $reminderType,
                            'sent_at' => Carbon::now(),
                            'status' => 'sent', // Prepared email payload state
                        ]);

                        $remindersCount++;
                        $this->info("Logged {$reminderType} reminder for User ID {$user->id} on Doc '{$doc->title}'");
                        
                        // Log to laravel log files as simulated email dispatch
                        Log::info("EMAIL NOTIFICATION: Sending {$reminderType} expiry reminder to {$user->email} for document '{$doc->title}' (ID: {$doc->id}). Expiry Date: {$doc->expiry_date->format('Y-m-d')}");
                    }
                }
            }
        }

        $this->info("Expiry check finished. Updated: {$updatesCount} document(s). Sent: {$remindersCount} notification log(s).");
        return Command::SUCCESS;
    }
}
