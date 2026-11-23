<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public string $paymentUrl
    ) {}

    public function build(): self
    {
        return $this->subject('Detail transaksi '.$this->order->transaction_id)
            ->view('emails.order-created');
    }
}
