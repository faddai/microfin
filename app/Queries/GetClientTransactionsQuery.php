<?php

namespace App\Queries;

use App\Entities\ClientTransaction;
use Illuminate\Http\Request;

class GetClientTransactionsQuery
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
     */
    public function execute()
    {
        return ClientTransaction::with('client.clientable', 'ledger')
            ->where('branch_id', $this->request->user()->branch->id)
            ->latest()
            ->paginate(config('microfin.limit'));
    }
}
