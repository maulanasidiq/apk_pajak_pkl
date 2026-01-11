<?php

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

if (!function_exists('audit')) {
    function audit(
        string $action,
        ?string $model = null,
        ?int $modelId = null,
        ?string $description = null
    ): void {
        AuditLog::create([
            'user_id'     => Auth::id(),
            'role'        => Auth::check() ? Auth::user()->role : null,
            'action'      => $action,
            'model'       => $model,
            'model_id'    => $modelId,
            'description' => $description,
            'ip_address'  => Request::ip(),
        ]);
    }
}
