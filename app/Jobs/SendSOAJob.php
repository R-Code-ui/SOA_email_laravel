<?php

namespace App\Jobs;

use App\Models\Account;
use App\Mail\StatementOfAccountMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendSOAJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Account $account;

    public function __construct(Account $account)
    {
        $this->account = $account;
    }

    public function handle(): void
    {
        // Ensure relations are loaded
        $this->account->loadMissing(['customer', 'transactions']);

        // Skip accounts with no valid email
        if (!$this->account->customer || !$this->account->customer->email) {
            Log::warning('SOA skipped due to missing customer/email', [
                'account_id' => $this->account->id,
            ]);
            return;
        }

        Mail::to($this->account->customer->email)
            ->send(new StatementOfAccountMail($this->account));
    }

}
