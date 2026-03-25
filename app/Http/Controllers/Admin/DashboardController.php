<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobRequest;
use App\Models\Company;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * LIST PERMINTAAN
     */
    public function index()
    {
        $permintaans = JobRequest::with('company')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.permintaan.index', compact('permintaans'));
    }
}
