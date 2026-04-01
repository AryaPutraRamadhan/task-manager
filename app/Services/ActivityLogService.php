<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    public function log(
        User $user,
        string $action,
        Model $model,
        string $description = '',
        array $changes = []
    ): ActivityLog {
        return ActivityLog::create([
            'user_id'    => $user->id,
            'action'     => $action,
            'model_type' => class_basename($model),
            'model_id'   => $model->id,
            'description'=> $description,
            'changes'    => $changes ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}