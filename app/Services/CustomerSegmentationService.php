<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Quote;

class CustomerSegmentationService
{
    public function segmentAll(): array
    {
        return [
            'rejected_quotes' => $this->getCustomersWithRejectedQuotes(),
            'negotiating' => $this->getCustomersNegotiating(),
            'accepted_recently' => $this->getCustomersWithAcceptedQuotes(),
            'inactive' => $this->getInactiveCustomers(),
            'potential' => $this->getPotentialCustomers(),
        ];
    }

    public function getCustomersWithRejectedQuotes(): array
    {
        return Customer::whereHas('quotes', fn($q) => $q->where('status', 'rejected'))
            ->whereDoesntHave('quotes', fn($q) => $q->where('status', 'accepted'))
            ->get()->toArray();
    }

    public function getCustomersNegotiating(): array
    {
        return Customer::where('lifecycle_stage', 'negotiating')->get()->toArray();
    }

    public function getCustomersWithAcceptedQuotes(): array
    {
        return Customer::whereHas('quotes', fn($q) => $q->where('status', 'accepted'))
            ->where('lifecycle_stage', 'won')
            ->get()->toArray();
    }

    public function getInactiveCustomers(int $days = 30): array
    {
        return Customer::where('updated_at', '<', now()->subDays($days))
            ->where('lifecycle_stage', '!=', 'lost')
            ->get()->toArray();
    }

    public function getPotentialCustomers(): array
    {
        return Customer::where('lifecycle_stage', 'lead')
            ->orWhere('lifecycle_stage', 'contacted')
            ->get()->toArray();
    }
}
