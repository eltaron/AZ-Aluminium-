<?php

namespace App\Exceptions;

use App\Models\Customer;
use RuntimeException;

/** Thrown when deleting a customer that has quotes, orders or other transactions. */
class CustomerHasTransactionsException extends RuntimeException
{
    public function __construct(public readonly Customer $customer)
    {
        parent::__construct(admin_t('This customer has transactions (quotes, orders, ...) and cannot be deleted. Archive the customer instead.'));
    }
}
