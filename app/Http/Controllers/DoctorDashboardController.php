<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\Patient;
use App\Models\Prescription;

class DoctorDashboardController extends Controller
{
    public function index()
    {
        $examinationsCount = Examination::where('doctor_id', auth()->id())->count();
        $patientsCount = Patient::count();
        $prescriptionsCount = Prescription::whereHas('examination', function ($query) {
            $query->where('doctor_id', auth()->id());
        })->count();

        $recentExaminations = Examination::where('doctor_id', auth()->id())
            ->with('patient')
            ->latest('examined_at')
            ->limit(5)
            ->get();

        return view('doctor.dashboard', compact(
            'examinationsCount',
            'patientsCount',
            'prescriptionsCount',
            'recentExaminations'
        ));
    }
}
