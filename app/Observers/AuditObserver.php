<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->log('create', $model, null, $model->toArray());
    }

    public function updated(Model $model): void
    {
        $old = $model->getOriginal();
        $new = $model->getChanges();

        unset($new['updated_at'], $old['updated_at']);

        if (!empty($new)) {
            $this->log('update', $model, $old, $new);
        }
    }

    public function deleted(Model $model): void
    {
        $this->log('delete', $model, $model->toArray(), null);
    }

    protected function log(string $action, Model $model, ?array $old, ?array $new): void
    {
        if ($model instanceof AuditLog) {
            return;
        }

        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model_type' => get_class($model),
                'model_id' => $model->getKey(),
                'old_values' => $old,
                'new_values' => $new,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            logger()->error('Audit log failed: ' . $e->getMessage());
        }
    }
}

