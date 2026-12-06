<?php

namespace App\Queries\Reports;

use App\Exceptions\ReportJobClassNotDefinedException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GetLoanReportQuery
{
    /**
     * @var Request
     */
    private $request;
    /**
     * @var string
     */
    private $report;

    /**
     * Create a new query instance.
     *
     * @param Request $request
     * @param string  $report
     */
    public function __construct(Request $request, string $report)
    {
        $this->request = $request;
        $this->report = str_replace('report', '', $report); // if there's a report in report title, get rid of it
    }

    /**
     * Run the query.
     */
    public static function run(Request $request, string $report)
    {
        return (new static($request, $report))->execute();
    }

    /**
     * Execute the query.
     *
     * @throws \Exception
     * @throws ReportJobClassNotDefinedException
     *
     * @return Collection
     */
    public function execute()
    {
        // look up for the job that needs to work on this report
        $job = 'App\\Actions\\Reports\\'.Str::studly(sprintf('generate_%s_report_action', $this->report));

        if (!class_exists($job)) {
            throw new ReportJobClassNotDefinedException($job);
        }

        // a download request
        if ($this->isReportDownloadRequest()) {
            $object = new $job($this->request);
            $method = 'downloadAs'.ucfirst(strtolower($this->request->get('format')));

            if (!method_exists($object, $method)) {
                throw new \Exception(sprintf('Method "%s" has not been defined', $method));
            }

            return $object->{$method}();
        }

        return $job::run($this->request);
    }

    private function isReportDownloadRequest()
    {
        return $this->request->has('format') && $this->request->get('format');
    }
}
