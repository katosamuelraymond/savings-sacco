<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function branchStats($branch)
    {
        return response()->json(['data' => []]);
    }

    public function monthlyComparison()
    {
        return response()->json(['data' => []]);
    }

    public function loanPortfolio()
    {
        return response()->json(['data' => []]);
    }

    public function memberGrowth()
    {
        return response()->json(['data' => []]);
    }

    public function performanceMetrics()
    {
        return response()->json(['data' => []]);
    }
}
