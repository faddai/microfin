<?php

namespace App\Jobs;

use App\Imports\ClientDepositsImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ImportClientDepositsFromExcelJob
{
    /**
     * @var Request
     */
    private $request;

    /**
     * Create a new job instance.
     *
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Execute the job.
     *
     * @throws \InvalidArgumentException
     * @throws \App\Exceptions\ClientTransactionException
     * @throws \Exception
     *
     * @return mixed
     */
    public function handle()
    {
        DB::transaction(function () {
            Excel::import(new ClientDepositsImport($this->request), $this->request->get('file'));
        });
    }
}
