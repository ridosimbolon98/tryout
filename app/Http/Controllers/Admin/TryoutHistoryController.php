<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Tryout;
use App\Models\User;
use Illuminate\Http\Request;

class TryoutHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Tryout::with(['user', 'package'])
            ->where('status', 'completed')
            ->select('tryouts.*')
            ->selectRaw("(
                SELECT COUNT(*) + 1
                FROM tryouts t2
                WHERE t2.package_id = tryouts.package_id
                  AND t2.status = 'completed'
                  AND (
                    t2.score > tryouts.score
                    OR (
                        t2.score = tryouts.score
                        AND (
                            t2.finished_at < tryouts.finished_at
                            OR (t2.finished_at = tryouts.finished_at AND t2.id < tryouts.id)
                        )
                    )
                  )
            ) as package_rank");

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->integer('package_id'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('finished_at', '>=', $request->date('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('finished_at', '<=', $request->date('date_to'));
        }

        if ($request->filled('min_score')) {
            $query->where('score', '>=', (float) $request->input('min_score'));
        }

        if ($request->filled('max_score')) {
            $query->where('score', '<=', (float) $request->input('max_score'));
        }

        $history = $query
            ->orderByDesc('finished_at')
            ->paginate(20)
            ->withQueryString();

        $packages = Package::orderBy('name')->get(['id', 'name']);
        $users = User::orderBy('name')->get(['id', 'name']);

        $stats = [
            'total_tryouts' => Tryout::where('status', 'completed')->count(),
            'highest_score' => Tryout::where('status', 'completed')->max('score') ?? 0,
            'average_score' => round((float) (Tryout::where('status', 'completed')->avg('score') ?? 0), 2),
        ];

        return view('admin.tryout-history.index', compact('history', 'packages', 'users', 'stats'));
    }
}
