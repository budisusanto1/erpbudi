<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogService
{
    public static function log($action, $module, $description = null, $oldValues = null, $newValues = null, $loggable = null)
    {
        if (!Auth::check()) {
            return;
        }

        $data = [
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => Auth::id(),
        ];

        // Only add morphable fields if loggable is provided
        if ($loggable) {
            $data['loggable_id'] = $loggable->getKey();
            $data['loggable_type'] = get_class($loggable);
        } else {
            // For non-morphable logs, set default values
            $data['loggable_id'] = null;
            $data['loggable_type'] = null;
        }

        ActivityLog::create($data);
    }

    public static function logCreate($model, $description = null)
    {
        $module = class_basename($model);
        $description = $description ?? "Created new {$module}";
        
        self::log('create', strtolower($module), $description, null, $model->getAttributes(), $model);
    }

    public static function logUpdate($model, $oldValues, $newValues = null, $description = null)
    {
        $module = class_basename($model);
        $description = $description ?? "Updated {$module}";
        $newValues = $newValues ?? $model->getDirty();
        
        self::log('update', strtolower($module), $description, $oldValues, $newValues, $model);
    }

    public static function logDelete($model, $description = null)
    {
        $module = class_basename($model);
        $description = $description ?? "Deleted {$module}";
        
        self::log('delete', strtolower($module), $description, $model->getAttributes(), null, $model);
    }

    public static function logView($model, $description = null)
    {
        $module = class_basename($model);
        $description = $description ?? "Viewed {$module}";
        
        self::log('view', strtolower($module), $description, null, null, $model);
    }

    public static function logLogin($user)
    {
        self::log('login', 'auth', "User {$user->name} logged in", null, null, $user);
    }

    public static function logLogout($user)
    {
        self::log('logout', 'auth', "User {$user->name} logged out", null, null, $user);
    }
}
