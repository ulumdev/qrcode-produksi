<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $logs = LogActivity::with('user')
            ->when($request->search, function($query) use ($request) {
                return $query->search($request->search);
            })
            ->when($request->user_id, function($query) use ($request) {
                return $query->byUser($request->user_id);
            })
            ->when($request->table_name, function($query) use ($request) {
                return $query->byTable($request->table_name);
            })
            ->when($request->start_date && $request->end_date, function($query) use ($request) {
                return $query->dateRange($request->start_date, $request->end_date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $users = User::whereIn('id', LogActivity::distinct()->pluck('user_id'))->get();
        $tables = LogActivity::distinct()->whereNotNull('table_name')->pluck('table_name');

        return view('dashboard.log-activity.index', compact('logs', 'users', 'tables'));
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $log = LogActivity::with('user')->findOrFail($id);

        return view('dashboard.log-activity.show', compact('log'));
    }

    /**
     * Get statistics for dashboard
     */
    public function statistics()
    {
        $today = now()->format('Y-m-d');
        $weekStart = now()->startOfWeek()->format('Y-m-d');
        $monthStart = now()->startOfMonth()->format('Y-m-d');

        $stats = [
            'today' => LogActivity::whereDate('created_at', $today)->count(),
            'this_week' => LogActivity::whereDate('created_at', '>=', $weekStart)->count(),
            'this_month' => LogActivity::whereDate('created_at', '>=', $monthStart)->count(),
            'total' => LogActivity::count(),
        ];

        // Top active users
        $topUsers = LogActivity::select('user_id', DB::raw('count(*) as total'))
            ->with('user')
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // Recent activities
        $recentActivities = LogActivity::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'stats' => $stats,
            'top_users' => $topUsers,
            'recent_activities' => $recentActivities
        ]);
    }

    /**
     * Clean old logs (older than 30 days)
     */
    public function cleanOldLogs()
    {
        $thirtyDaysAgo = now()->subDays(30);
        $deleted = LogActivity::where('created_at', '<', $thirtyDaysAgo)->delete();

        return response()->json([
            'message' => 'Successfully deleted ' . $deleted . ' old logs',
            'deleted_count' => $deleted
        ]);
    }
}
