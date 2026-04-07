<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\ActivityLog;

class ActivityLogExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = ActivityLog::with('user', 'loggable');

        if ($this->request->filled('user_id')) {
            $query->where('user_id', $this->request->user_id);
        }

        if ($this->request->filled('module')) {
            $query->where('module', $this->request->module);
        }

        if ($this->request->filled('action')) {
            $query->where('action', $this->request->action);
        }

        if ($this->request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $this->request->date_from);
        }

        if ($this->request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $this->request->date_to);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'User',
            'Action',
            'Module',
            'Description',
            'IP Address',
            'User Agent',
            'Loggable Type',
            'Loggable ID',
            'Created At'
        ];
    }

    public function map($log): array
    {
        return [
            $log->id,
            $log->user ? $log->user->name : 'N/A',
            $log->action,
            $log->module,
            $log->description,
            $log->ip_address,
            $log->user_agent,
            $log->loggable_type,
            $log->loggable_id,
            $log->created_at->format('Y-m-d H:i:s')
        ];
    }
}
