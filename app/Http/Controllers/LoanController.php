<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\LoanRepositoryInterface;
use App\Services\EmiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function __construct(
        private readonly LoanRepositoryInterface $loanRepository,
        private readonly EmiService $emiService
    ) {}

    public function dashboard(): View
    {
        $emi = $this->emiService->getEmiDetailsForDisplay();

        return view('dashboard', [
            'loans' => $this->loanRepository->getAllLoans(),
            'monthColumns' => $emi['monthColumns'],
            'emiRows' => $emi['rows'],
        ]);
    }

    public function process(): RedirectResponse
    {
        $this->emiService->processAndPersistEmiData();

        return redirect()->route('dashboard')->with('status', 'EMI table updated.');
    }
}
