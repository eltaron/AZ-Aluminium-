<?php

namespace App\Services\Integrations;

use App\Models\Conversation;
use App\Models\Customer;

class ConversationMatcher
{
    public function match(Conversation $conversation): ?Customer
    {
        if ($conversation->customer_id) {
            return $conversation->customer;
        }

        $identifier = trim((string) $conversation->contact_identifier);
        if ($identifier === '') {
            return null;
        }

        $customer = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $this->matchByEmail($identifier)
            : $this->matchByPhone($identifier);

        if ($customer) {
            $conversation->update(['customer_id' => $customer->id]);
        }

        return $customer;
    }

    public function matchAll(): int
    {
        $matched = 0;

        Conversation::with('customer')
            ->whereNull('customer_id')
            ->whereNotNull('contact_identifier')
            ->get()
            ->each(function (Conversation $conversation) use (&$matched): void {
                if ($this->match($conversation)) {
                    $matched++;
                }
            });

        return $matched;
    }

    private function matchByEmail(string $email): ?Customer
    {
        return Customer::where('email', $email)->first();
    }

    private function matchByPhone(string $identifier): ?Customer
    {
        $tail = $this->phoneTail($identifier);
        if ($tail === null) {
            return null;
        }

        $candidates = Customer::query()
            ->where(function ($query) use ($tail) {
                foreach (['phone', 'mobile'] as $column) {
                    $query->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE({$column}, ' ', ''), '-', ''), '+', ''), '(', '') LIKE ?", ['%' . $tail]);
                }
            })
            ->get();

        foreach ($candidates as $customer) {
            foreach (['phone', 'mobile'] as $field) {
                if ($customer->{$field} && $this->phoneTail((string) $customer->{$field}) === $tail) {
                    return $customer;
                }
            }
        }

        return null;
    }

    private function phoneTail(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value);
        if ($digits === null || $digits === '') {
            return null;
        }

        return strlen($digits) >= 10 ? substr($digits, -10) : $digits;
    }
}
