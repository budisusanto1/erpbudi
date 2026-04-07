<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ActivityLogExport;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user', 'loggable')
            ->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);
        $users = \App\Models\User::pluck('name', 'id');
        $modules = ActivityLog::distinct()->pluck('module');
        $actions = ActivityLog::distinct()->pluck('action');

        return view('activity-logs.index', compact('logs', 'users', 'modules', 'actions'));
    }

    public function show($id)
    {
        $log = ActivityLog::with('user', 'loggable')->findOrFail($id);
        return view('activity-logs.show', compact('log'));
    }

    public function export(Request $request)
    {
        return Excel::download(new ActivityLogExport($request), 'activity-logs-' . date('Y-m-d') . '.xlsx');
    }

    public function destroy($id)
    {
        $log = ActivityLog::findOrFail($id);
        $log->delete();
        
        return redirect()->back()->with('success', 'Activity log deleted successfully');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No logs selected');
        }

        ActivityLog::whereIn('id', $ids)->delete();
        
        return redirect()->back()->with('success', 'Selected logs deleted successfully');
    }
}
