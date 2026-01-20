<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class PurchaseEmail extends Mailable
{
    public function __construct(public array $data) {}

    public function build()
    {
        return $this
            ->subject('Confirmación de compra')
            ->view('EmailPreview', $this->data);
    }
}

