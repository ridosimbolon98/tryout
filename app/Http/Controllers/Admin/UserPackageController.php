<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Tryout;
use App\Models\User;
use App\Models\UserPackage;
use Illuminate\Http\Request;

class UserPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = UserPackage::with(['user', 'package', 'payment'])->latest('purchased_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->integer('package_id'));
        }

        if ($request->filled('status')) {
            $status = $request->string('status')->toString();

            if ($status === 'active') {
                $query->where('is_active', true)->where('expires_at', '>=', now());
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($status === 'expired') {
                $query->where('expires_at', '<', now());
            }
        }

        if ($request->filled('purchased_from')) {
            $query->whereDate('purchased_at', '>=', $request->date('purchased_from'));
        }

        if ($request->filled('purchased_to')) {
            $query->whereDate('purchased_at', '<=', $request->date('purchased_to'));
        }

        $userPackages = $query->paginate(20)->withQueryString();

        $historyStats = Tryout::query()
            ->selectRaw('user_id, package_id, COUNT(*) as total_tryouts, MAX(finished_at) as last_tryout_at')
            ->where('status', 'completed')
            ->groupBy('user_id', 'package_id')
            ->get()
            ->keyBy(fn ($item) => $item->user_id . '-' . $item->package_id);

        $userPackages->getCollection()->transform(function ($userPackage) use ($historyStats) {
            $key = $userPackage->user_id . '-' . $userPackage->package_id;
            $stat = $historyStats->get($key);

            $userPackage->total_tryouts = (int) ($stat->total_tryouts ?? 0);
            $userPackage->last_tryout_at = $stat->last_tryout_at ?? null;

            return $userPackage;
        });

        $users = User::orderBy('name')->get(['id', 'name']);
        $packages = Package::orderBy('name')->get(['id', 'name']);

        return view('admin.user-packages.index', compact('userPackages', 'users', 'packages'));
    }

    public function update(Request $request, UserPackage $userPackage)
    {
        $validated = $request->validate([
            'expires_at' => 'required|date',
            'is_active' => 'nullable|boolean',
        ]);

        $userPackage->update([
            'expires_at' => $validated['expires_at'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.user-packages.index')->with('success', 'Paket user berhasil diperbarui.');
    }
}
