<?php

namespace App\Actions\Accounting;

use App\Entities\Accounting\Ledger;
use App\Entities\Accounting\LedgerCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddLedgerAction
{
    /**
     * @var Request
     */
    private $request;

    /**
     * @var Ledger
     */
    private $ledger;

    /**
     * Create a new action instance.
     *
     * @param Request $request
     * @param Ledger  $ledger
     */
    public function __construct(Request $request, Ledger $ledger = null)
    {
        $this->request = $request;
        $this->ledger = $ledger ?? new Ledger();
    }

    /**
     * Run the action.
     */
    public static function run(Request $request, Ledger $ledger = null)
    {
        return (new static($request, $ledger))->execute();
    }

    /**
     * Execute the action.
     *
     * @throws \Exception
     *
     * @return Ledger
     */
    public function execute()
    {
        return DB::transaction(function () {
            return $this->addOrUpdateAccount();
        });
    }

    /**
     * @throws \Exception
     *
     * @return Ledger
     */
    private function addOrUpdateAccount()
    {
        if (!$this->ledger->exists && !$this->request->filled('category_id')) {
            throw new \Exception('You must specify a ledger category');
        }

        foreach ($this->ledger->getFillable() as $fillable) {
            if ($this->request->filled($fillable)) {
                $this->ledger->{$fillable} = $this->request->get($fillable);
            }
        }

        if (!$this->ledger->exists) {
            $this->ledger->code = $this->getLedgerCode();
        }

        $this->ledger->save();

        cache()->forget('ledgers');

        return $this->ledger;
    }

    /**
     * @return mixed
     */
    private function getLedgerCode()
    {
        $categoryId = $this->request->get('category_id');

        $category = LedgerCategory::with('ledgers')->findOrFail($categoryId);

        if ($lastLedger = $category->ledgers->last()) {
            return $lastLedger->code + 1;
        }

        return (int) $categoryId.'001';
    }
}
