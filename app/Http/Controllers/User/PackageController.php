<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\UserPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)->paginate(12);
        return view('user.packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        $hasAccess = auth()->user()->hasPackage($package->id);
        $questionsCount = $package->questions()->count();
        $categories = $package->questions()->distinct()->pluck('category_id');

        return view('user.packages.show', compact('package', 'hasAccess', 'questionsCount', 'categories'));
    }

    public function myPackages()
    {
        $user = auth()->user();
        $packages = $user->userPackages()
            ->with('package')
            ->where('is_active', true)
            ->where('expires_at', '>=', now())
            ->paginate(12);

        return view('user.packages.my-packages', compact('packages'));
    }
}
