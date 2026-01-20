<?php

namespace App\Http\Controllers;

use App\Mail\PurchaseEmail;
use Illuminate\Support\Facades\Mail;

class EmailSendController extends Controller
{
    public function __invoke()
    {
        request()->validate([
            'recipient_email' => ['required', 'email'],
            'customer' => ['required', 'string'],
            'email' => ['required', 'email'],
            'payment_method' => ['required', 'numeric', 'in:1,2,3'],
            'products' => ['required', 'array'],
            'products.*.name' => ['required', 'string', 'max:50'],
            'products.*.price' => ['required', 'numeric', 'gt:0'],
            'products.*.quantity' => ['required', 'integer','gte:1'],
        ]);
        
        $data = app(EmailPreviewController::class)();

        Mail::to(request('recipient_email'))
            ->send(new PurchaseEmail($data->getData()));

        return response()->json([
            'message' => 'Correo enviado correctamente'
        ]);
    }
}

