<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\SiteVisitor;
use Illuminate\Http\Request;

class VisitorTrackingController extends Controller
{
    /**
     * Handle incoming visitor activity heartbeat/ping.
     */
    public function ping(Request $request)
    {
        $validated = $request->validate([
            'visitor_id' => 'required|string|max:64|regex:/^[a-zA-Z0-9_\-]+$/',
            'path'       => 'nullable|string|max:255',
        ]);

        $visitorId = $validated['visitor_id'];
        $path = $validated['path'] ?? '/';
        $user = auth('sanctum')->user();
        $ip = $request->ip();
        $userAgent = substr($request->userAgent() ?? '', 0, 500);

        $now = now();
        $visitor = SiteVisitor::where('visitor_id', $visitorId)->first();
        $currentUserId = $user?->id;
        $shouldRecordPageView = false;

        if ($visitor) {
            // New session if returning after 30 minutes of inactivity
            $isNewSession = $visitor->last_seen_at && $visitor->last_seen_at->lt($now->copy()->subMinutes(30));
            $isNewPage = $visitor->last_page !== $path
                || ($currentUserId && $visitor->user_id !== $currentUserId);

            $visitor->update([
                'user_id'      => $currentUserId ?? $visitor->user_id,
                'ip_address'   => $ip,
                'user_agent'   => $userAgent,
                'last_page'    => $path,
                'first_page'   => $visitor->first_page ?: $path,
                'visits_count' => $isNewSession ? $visitor->visits_count + 1 : $visitor->visits_count,
                'last_seen_at' => $now,
            ]);

            $shouldRecordPageView = $isNewPage || $isNewSession;
        } else {
            SiteVisitor::create([
                'visitor_id'   => $visitorId,
                'user_id'      => $currentUserId,
                'ip_address'   => $ip,
                'user_agent'   => $userAgent,
                'last_page'    => $path,
                'first_page'   => $path,
                'visits_count' => 1,
                'last_seen_at' => $now,
            ]);

            $shouldRecordPageView = true;
        }

        if ($shouldRecordPageView) {
            PageView::create([
                'visitor_id' => $visitorId,
                'user_id'    => $currentUserId,
                'path'       => $path,
                'visited_at' => $now,
            ]);
        }

        return response()->json([
            'status' => 'ok',
        ]);
    }

    /**
     * Handle immediate departure when browser/tab is closed or navigated away.
     */
    public function leave(Request $request)
    {
        $validated = $request->validate([
            'visitor_id' => 'required|string|max:64|regex:/^[a-zA-Z0-9_\-]+$/',
        ]);

        $visitorId = $validated['visitor_id'];

        // Sejurus pelawat tutup pelayar, tolak masa last_seen_at ke masa lalu supaya terus terkeluar dari 'Live now'
        SiteVisitor::where('visitor_id', $visitorId)->update([
            'last_seen_at' => now()->subMinutes(5),
        ]);

        return response()->json([
            'status' => 'left',
        ]);
    }
}

