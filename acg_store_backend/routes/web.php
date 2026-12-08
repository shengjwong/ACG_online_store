<?php

use App\Models\MembershipPayment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

// Printable membership receipt, opened from the "Print / Save as PDF" button in the receipt email.
// The 'signed' middleware rejects the link if anyone changes the URL (e.g. another payment ID).
Route::get('/receipts/membership/{membershipPayment}', function (MembershipPayment $membershipPayment) {
    abort_unless($membershipPayment->status === 'successful', 404);

    $user = $membershipPayment->user;

    return view('receipts.membership', [
        'payment' => $membershipPayment,
        'user' => $user,
        'receiptNumber' => $membershipPayment->receiptNumber(),
        'isRegistration' => $membershipPayment->isRegistration(),
    ]);
})->middleware('signed')->name('membership.receipt');

require __DIR__.'/auth.php';
