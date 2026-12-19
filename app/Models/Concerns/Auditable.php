<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * Add `use Auditable;` to a model to log create / update / delete.
 * Secrets are never logged (see auditExcluded()).
 */
trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            AuditLog::record('created', $model, null, Arr::except($model->getAttributes(), $model->auditExcluded()));
        });

        static::updated(function (Model $model) {
            $changes = Arr::except($model->getChanges(), $model->auditExcluded());
            if ($changes === []) {
                return;
            }
            AuditLog::record('updated', $model, Arr::only($model->getOriginal(), array_keys($changes)), $changes);
        });

        static::deleted(function (Model $model) {
            AuditLog::record('deleted', $model, Arr::except($model->getAttributes(), $model->auditExcluded()));
        });
    }

    /**
     * Attributes that must never appear in the audit log.
     *
     * @return array<int, string>
     */
    public function auditExcluded(): array
    {
        return ['password', 'remember_token', 'created_at', 'updated_at'];
    }
}
