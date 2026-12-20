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
            AuditLog::record('created', $model, null, static::auditShorten(Arr::except($model->getAttributes(), $model->auditExcluded())));
        });

        static::updated(function (Model $model) {
            $changes = Arr::except($model->getChanges(), $model->auditExcluded());
            if ($changes === []) {
                return;
            }
            AuditLog::record('updated', $model, static::auditShorten(Arr::only($model->getOriginal(), array_keys($changes))), static::auditShorten($changes));
        });

        static::deleted(function (Model $model) {
            AuditLog::record('deleted', $model, static::auditShorten(Arr::except($model->getAttributes(), $model->auditExcluded())));
        });
    }

    /**
     * Long texts (article bodies ...) are cut so the log table stays small.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected static function auditShorten(array $values): array
    {
        return array_map(
            fn ($value) => is_string($value) && mb_strlen($value) > 300 ? mb_substr($value, 0, 300).'... (shortened)' : $value,
            $values,
        );
    }

    /**
     * Attributes that must never appear in the audit log.
     *
     * @return array<int, string>
     */
    public function auditExcluded(): array
    {
        return ['password', 'remember_token', 'created_at', 'updated_at', 'app_authentication_secret', 'app_authentication_recovery_codes'];
    }
}
