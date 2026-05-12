<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.audit_trail', compact('logs'));
    }

    public function clearOldLogs()
    {
        $count = ActivityLog::where('created_at', '<', now()->subMonths(6))->count();
        ActivityLog::where('created_at', '<', now()->subMonths(6))->delete();

        return redirect()->route('admin.audit-trail')->with('success', $count . ' Log lama (berusia > 6 bulan) berhasil dibersihkan!');
    }
}
