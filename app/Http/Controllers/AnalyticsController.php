<?php

namespace App\Http\Controllers;

use App\Models\UserInteraction;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends BaseController
{

    /**
     * Show analytics dashboard
     */
    public function index()
    {
        $userId = Auth::user()->id;

        $interactionStats = UserInteraction::where('user_id', $userId)
            ->selectRaw('interaction_type, COUNT(*) as count')
            ->groupBy('interaction_type')
            ->get();

        $recentInteractions = UserInteraction::where('user_id', $userId)
            ->latest('created_at')
            ->limit(20)
            ->get();

        $totalInteractions = UserInteraction::where('user_id', $userId)->count();

        return view('analytics.index', [
            'interactionStats' => $interactionStats,
            'recentInteractions' => $recentInteractions,
            'totalInteractions' => $totalInteractions,
        ]);
    }

    /**
     * Get analytics data as JSON (for charts, etc.)
     */
    public function getData(Request $request)
    {
        $userId = Auth::user()->id;
        $days = $request->get('days', 7);

        $data = UserInteraction::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->selectRaw('DATE(created_at) as date, interaction_type, COUNT(*) as count')
            ->groupBy('date', 'interaction_type')
            ->get();

        return response()->json($data);
    }

    /**
     * Get interaction statistics
     */
    public function getStats(Request $request)
    {
        $userId = Auth::user()->id;

        $stats = [
            'total_interactions' => UserInteraction::where('user_id', $userId)->count(),
            'logins' => UserInteraction::where('user_id', $userId)->where('interaction_type', 'login')->count(),
            'notes_created' => UserInteraction::where('user_id', $userId)->where('interaction_type', 'create_note')->count(),
            'notes_viewed' => UserInteraction::where('user_id', $userId)->where('interaction_type', 'view_note')->count(),
            'notes_deleted' => UserInteraction::where('user_id', $userId)->where('interaction_type', 'delete_note')->count(),
        ];

        return response()->json($stats);
    }
}
?>
