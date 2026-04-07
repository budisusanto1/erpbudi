<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;

class LogActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        // Only log if user is authenticated and it's not an AJAX request
        if (Auth::check() && !$request->ajax()) {
            $route = $request->route();
            
            if ($route) {
                $routeName = $route->getName();
                $method = $request->method();
                
                // Log specific actions based on route patterns
                if ($method === 'GET' && str_contains($routeName, 'index')) {
                    $module = $this->getModuleFromRoute($routeName);
                    ActivityLogService::log('view', $module, "Viewed {$module} list");
                } elseif ($method === 'GET' && str_contains($routeName, 'show')) {
                    $module = $this->getModuleFromRoute($routeName);
                    ActivityLogService::log('view', $module, "Viewed {$module} details");
                } elseif ($method === 'POST' && str_contains($routeName, 'store')) {
                    $module = $this->getModuleFromRoute($routeName);
                    ActivityLogService::log('create', $module, "Created new {$module}");
                } elseif ($method === 'PUT' || $method === 'PATCH') {
                    $module = $this->getModuleFromRoute($routeName);
                    ActivityLogService::log('update', $module, "Updated {$module}");
                } elseif ($method === 'DELETE') {
                    $module = $this->getModuleFromRoute($routeName);
                    ActivityLogService::log('delete', $module, "Deleted {$module}");
                }
            }
        }
        
        return $response;
    }

    private function getModuleFromRoute($routeName)
    {
        if (str_contains($routeName, 'users')) return 'users';
        if (str_contains($routeName, 'companies')) return 'companies';
        if (str_contains($routeName, 'products')) return 'products';
        if (str_contains($routeName, 'categories')) return 'categories';
        if (str_contains($routeName, 'suppliers')) return 'suppliers';
        if (str_contains($routeName, 'customers')) return 'customers';
        if (str_contains($routeName, 'transactions')) return 'transactions';
        if (str_contains($routeName, 'backup')) return 'backup';
        if (str_contains($routeName, 'activity-logs')) return 'activity-logs';
        
        return 'system';
    }
}
