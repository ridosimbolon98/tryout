<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->get();
        return view('index', compact('packages'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $purchasedPackages = $user->userPackages()->with('package')->get();
        $recentTryouts = $user->tryouts()->orderBy('created_at', 'desc')->take(5)->get();

        return view('user.dashboard', compact('user', 'purchasedPackages', 'recentTryouts'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female',
        ]);

        auth()->user()->update($request->only(['name', 'email', 'phone', 'address', 'birth_date', 'gender']));

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
