<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Models\Question;
use App\Models\User;
use App\Models\Payment;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_packages' => Package::count(),
            'total_questions' => Question::count(),
            'total_payments' => Payment::where('status', 'completed')->count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('total_amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'recent_users' => User::latest()->take(5)->get(),
            'recent_payments' => Payment::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', $stats);
    }
}
