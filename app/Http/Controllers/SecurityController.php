<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityController extends Controller
{
    public function dashboard(Request $request)
    {
        $since = now()->subDays(7);

        $stats = [
            'users' => User::count(),
            'documents' => Document::count(),
            'logins' => AuditLog::where('action', 'login')->where('created_at', '>=', $since)->count(),
            'downloads' => AuditLog::where('action', 'download')->where('created_at', '>=', $since)->count(),
            'denied' => AuditLog::where('action', 'denied')->where('created_at', '>=', $since)->count(),
        ];

        $topDocuments = AuditLog::query()
            ->select('document_id', DB::raw('count(*) as total'))
            ->where('action', 'download')
            ->whereNotNull('document_id')
            ->groupBy('document_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $row->document = Document::find($row->document_id);
                return $row;
            });

        $recentDenied = AuditLog::where('action', 'denied')->latest()->limit(5)->get();

        // Activité jour par jour sur 7 jours (pour la courbe)
        $start = now()->subDays(6)->startOfDay();
        $rows = AuditLog::query()
            ->where('created_at', '>=', $start)
            ->whereIn('action', ['login', 'download', 'denied'])
            ->get(['action', 'created_at']);

        $names = ['dim', 'lun', 'mar', 'mer', 'jeu', 'ven', 'sam'];
        $daily = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $start->copy()->addDays($i);
            $dayRows = $rows->filter(fn ($r) => $r->created_at->isSameDay($day));
            $daily[] = [
                'label' => $names[$day->dayOfWeek].' '.$day->format('d'),
                'logins' => $dayRows->where('action', 'login')->count(),
                'downloads' => $dayRows->where('action', 'download')->count(),
                'denied' => $dayRows->where('action', 'denied')->count(),
            ];
        }

        // Refus par raison (pour le graphique en anneau)
        $byReason = AuditLog::where('action', 'denied')
            ->where('created_at', '>=', $since)
            ->get(['details'])
            ->groupBy(fn ($log) => $log->details['reason'] ?? 'autre')
            ->map(fn ($group) => $group->count())
            ->sortDesc();

        return view('security.dashboard', [
            'user' => $request->user(),
            'stats' => $stats,
            'topDocuments' => $topDocuments,
            'recentDenied' => $recentDenied,
            'daily' => $daily,
            'byReason' => $byReason,
        ]);
    }

    public function audit(Request $request)
    {
        $logs = AuditLog::with(['user', 'document'])
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->string('action')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('security.audit', [
            'user' => $request->user(),
            'logs' => $logs,
            'actions' => ['login', 'signup', 'upload', 'download', 'delete', 'denied', 'user_update'],
        ]);
    }
}
