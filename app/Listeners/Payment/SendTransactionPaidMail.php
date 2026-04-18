<?php

namespace App\Listeners\Payment;

use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Mail\TransactionPaidMail; 
use App\Events\Payment\TransactionPaidEvent;

class SendTransactionPaidMail
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
   public function handle(TransactionPaidEvent $event): void
{
    $transaction = $event->transaction->load('user');

    if (!$transaction->user || !$transaction->user->email) {
        \Log::error('TransactionPaidMail: user/email not found', [
            'transaction_id' => $transaction->id
        ]);
        return;
    }

    Mail::to($transaction->user->email)
        ->send(new TransactionPaidMail($transaction));
}

}
