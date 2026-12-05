<?php

namespace App\Http\Controllers;

use App\Entities\Loan;
use App\Jobs\LoanSearchJob;
use Illuminate\Http\Request;

class LoanRestructureController extends Controller
{
    public function index(Request $request)
    {
        $request->merge(['status' => Loan::RESTRUCTURED]);

        $loans = $this->dispatchSync(new LoanSearchJob($request));

        return view('dashboard.loans.restructured', compact('loans'));
    }
}
