<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipPayment extends Model
{
    protected $fillable = ['user_id', 'paypal_order_id', 'capture_id', 'amount', 'currency', 'status', 'paid_at'];
    protected $casts = ['amount' => 'decimal:2', 'paid_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Receipt number shown on the email, print page and Payment History, e.g. ACG-MEM-000012. */
    public function receiptNumber(): string
    {
        return 'ACG-MEM-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    /** The member's first successful membership payment is the registration; later ones are renewals. */
    public function isRegistration(): bool
    {
        return ! static::where('user_id', $this->user_id)
            ->where('status', 'successful')
            ->where('id', '<', $this->id)
            ->exists();
    }
}
