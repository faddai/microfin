<?php

namespace App\Actions;

use App\Entities\Accounting\UnapprovedLedgerTransaction;
use Illuminate\Http\Request;

class AddUnapprovedLedgerTransactionAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->transaction = new UnapprovedLedgerTransaction([
            'user_id'   => $this->request->user()->id,
            'branch_id' => $this->request->user()->branch->id,
        ]);
    }

    /**
     * Run the action.
     */
    public static function run(Request $request)
    {
        return (new static($request))->execute();
    }

    /**
     * Execute the action.
     *
     * @return UnapprovedLedgerTransaction
     */
    public function execute()
    {
        foreach ($this->transaction->getFillable() as $fillable) {
            if ($this->request->filled($fillable)) {
                $this->transaction->{$fillable} = $this->request->get($fillable);
            }
        }

        $this->transaction->save();

        return $this->transaction;
    }
}
