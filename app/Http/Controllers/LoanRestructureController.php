<?php

namespace App\Http\Controllers;

use App\Entities\Loan;
use App\Queries\LoanSearchQuery;
use Illuminate\Http\Request;

class LoanRestructureController extends Controller
{
    public function index(Request $request)
    {
        $request->merge(['status' => Loan::RESTRUCTURED]);

        $loans = LoanSearchQuery::run($request);

        return view('dashboard.loans.restructured', compact('loans'));
    }
}
