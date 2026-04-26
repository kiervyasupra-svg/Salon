<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalServices     = Service::count();
        $totalAppointments = Appointment::count();
        $totalPaid         = Payment::where('status', 'paid')->sum('amount');
        $totalUnpaid       = Payment::where('status', 'unpaid')->sum('amount');
        $pendingCount      = Appointment::where('status', 'pending')->count();
        $recentAppointments = Appointment::with(['service', 'payment'])
                                ->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalServices', 'totalAppointments',
            'totalPaid', 'totalUnpaid',
            'pendingCount', 'recentAppointments'
        ));
    }
}