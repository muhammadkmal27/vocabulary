<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analytics) {}

    public function overview()
    {
        return response()->json($this->analytics->overview());
    }

    public function features(Request $request)
    {
        $days = (int) $request->query('days', 30);

        return response()->json($this->analytics->features($days));
    }

    public function attribution()
    {
        return response()->json($this->analytics->attribution());
    }
}
