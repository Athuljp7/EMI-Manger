<?php

namespace App\Repositories\Contracts;

use Carbon\Carbon;
use Illuminate\Support\Collection;

interface LoanRepositoryInterface
{
    public function getAllLoans(): Collection;

    public function getMinDate(): ?Carbon;

    public function getMaxDate(): ?Carbon;
}
