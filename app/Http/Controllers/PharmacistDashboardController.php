<?php

namespace App\Http\Controllers;

use App\Models\Prescription;

class PharmacistDashboardController extends Controller
{
    public function index()
    {
        $draftPrescriptionsCount = Prescription::draft()->count();
        $paidPrescriptionsCount = Prescription::paid()->count();
        $totalRevenue = Prescription::paid()->sum('total_price');

        $recentPrescriptions = Prescription::with(['examination.patient', 'examination.doctor'])
            ->draft()
            ->latest()
            ->limit(5)
            ->get();

        return view('pharmacist.dashboard', compact(
            'draftPrescriptionsCount',
            'paidPrescriptionsCount',
            'totalRevenue',
            'recentPrescriptions'
        ));
    }
}
