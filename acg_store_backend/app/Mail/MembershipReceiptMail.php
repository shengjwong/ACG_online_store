<?php

namespace App\Mail;

use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\URL;

class MembershipReceiptMail extends Mailable
{
    public string $receiptNumber;
    public bool $isRegistration;
    public string $printUrl;

    public function __construct(public MembershipPayment $payment, public User $user)
    {
        $this->receiptNumber = $payment->receiptNumber();
        $this->isRegistration = $payment->isRegistration();

        // Signed link: only someone holding this exact URL (i.e. the email) can open the printable receipt.
        $this->printUrl = URL::signedRoute('membership.receipt', ['membershipPayment' => $payment->id]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Membership payment receipt - ' . $this->receiptNumber);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.membership-receipt');
    }
}
