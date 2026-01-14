<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    /**
     * Log a create action
     */
    public function logCreate(Model $model): void
    {
        $this->log('create', $model, null, $model->getAttributes());
    }

    /**
     * Log an update action
     */
    public function logUpdate(Model $model, array $originalValues): void
    {
        $changes = [];
        foreach ($model->getChanges() as $key => $value) {
            if (isset($originalValues[$key])) {
                $changes[$key] = $originalValues[$key];
            }
        }

        $this->log('update', $model, $changes, $model->getChanges());
    }

    /**
     * Log a delete action
     */
    public function logDelete(Model $model): void
    {
        $this->log('delete', $model, $model->getAttributes(), null);
    }

    /**
     * Generic log method
     */
    private function log(
        string $action,
        Model $model,
        ?array $oldValues,
        ?array $newValues
    ): void {
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'model' => get_class($model),
                'model_id' => $model->getKey(),
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to create audit log: ' . $e->getMessage());
        }
    }
}
