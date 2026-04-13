<?php

namespace App\Services;

use App\Models\LoanDetail;
use App\Repositories\Contracts\LoanRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmiService
{
    public function __construct(
        private readonly LoanRepositoryInterface $loanRepository
    ) {}

    public function processAndPersistEmiData(): void
    {
        $loans = $this->loanRepository->getAllLoans();
        if ($loans->isEmpty()) {
            return;
        }

        $minDate = $this->loanRepository->getMinDate();
        $maxDate = $this->loanRepository->getMaxDate();

        if ($minDate === null || $maxDate === null) {
            return;
        }

        $monthColumns = $this->generateMonthColumnNames($minDate, $maxDate);
        $this->recreateEmiDetailsTableRaw($monthColumns);

        $rowsByClient = [];

        foreach ($loans as $loan) {
            $clientId = (int) $loan->clientid;
            $schedule = $this->buildEmiScheduleForLoan($loan);

            if (! isset($rowsByClient[$clientId])) {
                $rowsByClient[$clientId] = array_fill_keys($monthColumns, 0.0);
            }

            foreach ($schedule as $column => $amount) {
                if (! array_key_exists($column, $rowsByClient[$clientId])) {
                    continue;
                }
                $rowsByClient[$clientId][$column] = round(
                    $rowsByClient[$clientId][$column] + $amount,
                    2
                );
            }
        }

        $this->insertEmiRows($rowsByClient);
    }

    public function generateMonthColumnNames(Carbon $minDate, Carbon $maxDate): array
    {
        $columns = [];
        $current = $minDate->copy()->startOfMonth();
        $end = $maxDate->copy()->startOfMonth();

        while ($current->lte($end)) {
            $columns[] = $this->monthKey($current);
            $current->addMonth();
        }

        return $columns;
    }

    public function recreateEmiDetailsTableRaw(array $monthColumns): void
    {
        DB::statement('DROP TABLE IF EXISTS emi_details');

        $escapedMonthColumns = array_map(
            fn ($name) => '`'.$this->escapeSqlIdentifier($name).'` DECIMAL(10,2) NOT NULL DEFAULT 0',
            $monthColumns
        );

        $columnSql = implode(",\n            ", $escapedMonthColumns);
        $sql = <<<SQL
            CREATE TABLE emi_details (
                clientid INT NOT NULL,
                {$columnSql}
            )
            SQL;

        DB::statement($sql);
    }

    public function insertEmiRows(array $rowsByClient): void
    {
        foreach ($rowsByClient as $clientId => $values) {
            DB::table('emi_details')->insert(array_merge(
                ['clientid' => $clientId],
                $values
            ));
        }
    }

    public function buildEmiScheduleForLoan(LoanDetail $loan): array
    {
        $loanAmount = (float) $loan->loan_amount;
        $numPayments = (int) $loan->num_of_payment;
        if ($numPayments < 1) {
            return [];
        }

        $baseEmi = round($loanAmount / $numPayments, 2);
        $lastEmi = round($loanAmount - $baseEmi * ($numPayments - 1), 2);

        $cursor = Carbon::parse($loan->first_payment_date)->startOfDay();
        $schedule = [];

        for ($i = 0; $i < $numPayments; $i++) {
            $amount = $i === $numPayments - 1 ? $lastEmi : $baseEmi;
            $key = $this->monthKey($cursor);

            $schedule[$key] = ($schedule[$key] ?? 0) + $amount;

            $cursor->addMonth();
        }

        foreach ($schedule as $k => $v) {
            $schedule[$k] = round($v, 2);
        }

        return $schedule;
    }

    public function emiDetailsTableExists(): bool
    {
        return DB::getSchemaBuilder()->hasTable('emi_details');
    }

    public function getEmiDetailsForDisplay(): array
    {
        if (! $this->emiDetailsTableExists()) {
            return ['monthColumns' => [], 'rows' => collect()];
        }

        $monthColumns = [];
        foreach (DB::select('SHOW COLUMNS FROM emi_details') as $col) {
            if ($col->Field === 'clientid') {
                continue;
            }
            $monthColumns[] = $col->Field;
        }

        return [
            'monthColumns' => $monthColumns,
            'rows' => DB::table('emi_details')->orderBy('clientid')->get(),
        ];
    }

    private function monthKey(Carbon $date): string
    {
        return $date->format('Y').'_'.$date->format('M');
    }

    private function escapeSqlIdentifier(string $name): string
    {
        return str_replace('`', '``', $name);
    }
}
