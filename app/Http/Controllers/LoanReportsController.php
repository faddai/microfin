<?php

namespace App\Http\Controllers;

use App\Entities\BusinessSector;
use App\Entities\LoanType;
use App\Entities\User;
use App\Queries\Reports\GetLoanReportQuery;
use App\Queries\Reports\GetLoanReportListQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LoanReportsController extends Controller
{
    public function index()
    {
        $reports = GetLoanReportListQuery::run();

        return view('dashboard.reports.loans.index', compact('reports'));
    }

    public function show(Request $request, $report)
    {
        $creditOfficers = User::creditOfficers();

        $loanTypes = LoanType::all();

        $sectors = BusinessSector::all();

        $report = GetLoanReportQuery::run($request, $report);

        return view('dashboard.reports.loans.show', compact('report', 'creditOfficers', 'loanTypes', 'sectors'));
    }

    public function download(Request $request, $report)
    {
        $options = [
            'view'     => 'pdf.'.Str::slug($report, '_'),
            'dataKey'  => 'report',
            'filename' => sprintf('%s-%s', $report, Carbon::today()->format('Y-m-d')),
        ];

        $report = GetLoanReportQuery::run($request, $report);

        return $this->export($request, $report, $options);
    }
}
