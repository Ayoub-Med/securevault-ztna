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

        return view('security.dashboard', [
            'user' => $request->user(),
            'stats' => $stats,
            'topDocuments' => $topDocuments,
            'recentDenied' => $recentDenied,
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
            'actions' => ['login', 'upload', 'download', 'delete', 'denied'],
        ]);
    }
}
