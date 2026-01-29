<?php

namespace App\Http\Controllers;

use App\Jobs\SendSOAJob;
use Illuminate\Http\Request;
use App\Models\Account;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index',[
            'accounts' => $accounts
        ]);
    }

    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();
        $delaySeconds = 0;

        foreach ($accounts as $account) {

            Log::info("Dispatching SOA for Account ID: {$account->id}");

            SendSOAJob::dispatch($account)
                ->delay(Carbon::now()->addSeconds($delaySeconds));

            $delaySeconds += 5;
        }

        return redirect()
            ->route('soa.index')
            ->with('status', 'All SOAs have been queued successfully.');
    }

    private function getAccountsForSOA()
    {
        return Account::whereDay('start_date', 10)->get();

        // return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(10)->day)->get();

    //     return Account::whereDate(
    // 'start_date', \Carbon\Carbon::now()->addDays(10)->toDateString())->get();

        // return Account::with(['customer', 'transactions'])
        // ->whereDay('start_date', now()->day)
        // ->get();
    }
}
