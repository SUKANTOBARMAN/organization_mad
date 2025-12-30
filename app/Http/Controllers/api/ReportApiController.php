<?php

namespace App\Http\Controllers\api;
use App\Models\Report;
class ReportApiController
{
    public function index() {
        return Report::all();
    }
}
