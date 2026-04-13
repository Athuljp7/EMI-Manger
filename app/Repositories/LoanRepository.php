<?php

namespace App\Repositories;

use App\Models\LoanDetail;
use App\Repositories\Contracts\LoanRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LoanRepository implements LoanRepositoryInterface
{
    public function getAllLoans(): Collection
    {
        return LoanDetail::query()->orderBy('id')->get();
    }

    public function getMinDate(): ?Carbon
    {
        $value = LoanDetail::query()->min('first_payment_date');

        return $value !== null ? Carbon::parse($value) : null;
    }

    public function getMaxDate(): ?Carbon
    {
        $value = LoanDetail::query()->max('last_payment_date');

        return $value !== null ? Carbon::parse($value) : null;
    }
}
