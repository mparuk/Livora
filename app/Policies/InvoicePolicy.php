<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        if (($user->role ?? null) === 'admin') {
            return true;
        }

        return $invoice->lease?->user_id === $user->id;
    }

    public function pay(User $user, Invoice $invoice): bool
    {
        return $invoice->lease?->user_id === $user->id;
    }
}
