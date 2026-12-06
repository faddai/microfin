<?php

namespace App\Queries;

use App\Entities\LoanRepayment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GetEffectiveLoanDeductionsQuery
{
    /**
     * @var Request
     */
    private $request;

    /**
     * Create a new query instance.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Run the query.
     */
    public static function run(Request $request)
    {
        return (new static($request))->execute();
    }

    /**
     * Execute the query.
     *
     * @return LoanRepayment
     */
    public function execute()
    {
        $startDate = $this->request->get('startDate', Carbon::yesterday());
        $endDate = $this->request->get('endDate', Carbon::today());

        return LoanRepayment::with(['loan', 'loan.client'])
            ->whereBetween('repayment_timestamp', [$startDate, $endDate])
            ->get();
    }
}
