<?php

namespace App\Actions;

use App\Imports\ClientDepositsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ImportClientDepositsFromExcelAction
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
     * @throws \InvalidArgumentException
     * @throws \App\Exceptions\ClientTransactionException
     * @throws \Exception
     *
     * @return mixed
     */
    public function execute()
    {
        DB::transaction(function () {
            Excel::import(new ClientDepositsImport($this->request), $this->request->get('file'));
        });
    }
}
