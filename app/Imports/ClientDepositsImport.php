<?php

namespace App\Imports;

use App\Entities\Accounting\Ledger;
use App\Entities\Branch;
use App\Entities\Client;
use App\Jobs\AddClientDepositJob;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ClientDepositsImport implements ToCollection, WithHeadingRow
{
    use DispatchesJobs;

    /**
     * @var Request
     */
    private $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Each row is keyed by its (slugified) heading: customer_number,
     * ledger_code, value_date, transaction_date, amount, narration,
     * business_unit_code.
     */
    public function collection(Collection $rows)
    {
        $rows->each(function ($transaction) {
            $client = Client::whereAccountNumber(trim(str_replace('\'', '', $transaction['customer_number'])))
                ->firstOrFail();

            $ledger = Ledger::whereCode(''.$transaction['ledger_code'])->firstOrFail();

            $txn = collect([
                'branch_id'  => $this->getBranchId($transaction),
                'value_date' => $transaction['value_date'],
                'created_at' => $transaction['transaction_date'],
                'ledger_id'  => $ledger->id,
                'cr'         => $transaction['amount'],
                'narration'  => $transaction['narration'],
            ]);

            $txn->client = $client;

            $request = new Request($txn->toArray());

            $request->setUserResolver(function () {
                return $this->request->user();
            });

            $this->dispatchSync(new AddClientDepositJob($request, $txn->client));

            logger('Transaction', $txn->toArray());
        });
    }

    /**
     * @param $transaction
     *
     * @throws \Exception
     *
     * @return mixed
     */
    private function getBranchId($transaction)
    {
        $branch = Branch::whereCode($transaction['business_unit_code'])->first() ?? $this->request->user()->branch;

        if (!$branch) {
            throw new \Exception('A transaction branch is missing for one or more transactions');
        }

        return $branch->id;
    }
}
