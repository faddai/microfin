<?php
/**
 * Author: Francis Addai <me@faddai.com>
 * Date: 06/03/2017
 * Time: 00:46.
 */

namespace App\Queries;

use App\Entities\Accounting\Ledger;
use Illuminate\Http\Request;

class GetTrialBalanceQuery
{
    /**
     * @var Request
     */
    private $request;

    /**
     * GetTrialBalanceQuery constructor.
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
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function execute()
    {
        return Ledger::with('entries', 'category')
            ->orderBy('code')
            ->get();
    }
}
