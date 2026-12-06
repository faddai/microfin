<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 05/06/2017
 * Time: 10:34.
 */

namespace App\Queries;

use App\Entities\LoanPayoff;
use Illuminate\Http\Request;

class GetLoansAwaitingPayoffApprovalQuery
{
    /**
     * @var Request
     */
    private $request;

    /**
     * GetLoansAwaitingPayoffApproval constructor.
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
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function execute()
    {
        return LoanPayoff::with(['loan.client.clientable', 'createdBy', 'loan.schedule'])
            ->whereStatus(LoanPayoff::PENDING)
            ->paginate($this->request->get('limit', 30));
    }
}
