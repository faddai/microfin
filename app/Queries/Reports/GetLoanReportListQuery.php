<?php

namespace App\Queries\Reports;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class GetLoanReportListQuery
{
    /**
     * Run the query.
     */
    public static function run()
    {
        return (new static())->execute();
    }

    /**
     * Execute the query.
     *
     * @return Collection
     */
    public function execute()
    {
        return collect(config('microfin.reports.loans'))
            ->reject(function (array $report) {
                return array_key_exists('hide', $report) && app()->environment() !== 'local';
            })
            ->map(function (array $report) {
                $report['url'] = route('reports.loans.show', ['report' => Str::slug($report['title'])]);

                return collect($report);
            });
    }
}
