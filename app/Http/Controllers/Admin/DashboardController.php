<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\News;
use App\Models\Potential;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = ['news' => News::count(), 'published' => News::where('is_published', true)->count(), 'complaints' => Complaint::count(), 'newComplaints' => Complaint::where('status', 'Baru')->count(), 'potentials' => Potential::count()];
        $latestComplaints = Complaint::latest()->take(6)->get();
        return view('admin.dashboard', compact('stats', 'latestComplaints'));
    }
}
