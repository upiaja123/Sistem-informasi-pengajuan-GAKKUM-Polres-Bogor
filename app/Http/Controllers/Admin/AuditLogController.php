<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', AuditLog::class);

        $action = trim((string) $request->query('action', ''));
        $actorId = (string) $request->query('actor_id', '');
        $from = (string) $request->query('from', '');
        $to = (string) $request->query('to', '');

        $query = AuditLog::with('actor')->latest('created_at');

        if ($action !== '') {
            $query->where('action', $action);
        }
        if ($actorId !== '') {
            $query->where('actor_id', (int) $actorId);
        }
        if ($from !== '') {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to !== '') {
            $query->whereDate('created_at', '<=', $to);
        }

        $logs = $query->paginate(30)->withQueryString();
        $actions = AuditLog::query()->select('action')->distinct()->orderBy('action')->pluck('action');
        $actors = User::query()->select('id', 'name', 'role')->orderBy('name')->get();

        return view('admin.audit-log.index', compact('logs', 'action', 'actorId', 'from', 'to', 'actions', 'actors'));
    }
}
