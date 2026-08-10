<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait AuditsActions
{
    public static function bootAuditsActions(): void
    {
        static::created(function (Model $model): void {
            static::writeAuditLog('created', $model, null, $model->getAttributes());
        });

        static::updated(function (Model $model): void {
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if ($changes === []) {
                return;
            }

            $old = [];
            foreach (array_keys($changes) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            static::writeAuditLog('updated', $model, $old, $changes);
        });
    }

    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    protected static function writeAuditLog(
        string $event,
        Model $model,
        ?array $oldValues,
        ?array $newValues
    ): void {
        $table = $model->getTable();
        $action = match ($event) {
            'created' => $table === 'transactions' ? 'transaction_created'
                : ($table === 'attendances' ? 'attendance_created'
                    : ($table === 'sacraments' ? 'sacrament_created' : "{$table}_created")),
            'updated' => $table === 'transactions' ? 'transaction_updated'
                : ($table === 'attendances' ? 'attendance_updated'
                    : ($table === 'sacraments' ? 'sacrament_updated' : "{$table}_updated")),
            default => "{$table}_{$event}",
        };

        $parishId = null;
        if (isset($model->parish_id)) {
            $parishId = $model->parish_id;
        }

        $hidden = method_exists($model, 'getHidden') ? $model->getHidden() : [];

        AuditLog::query()->create([
            'parish_id' => $parishId,
            'user_id' => Auth::id(),
            'action' => $action,
            'table_name' => $table,
            'record_id' => $model->getKey(),
            'old_values' => $oldValues === null ? null : static::sanitizeAuditPayload($oldValues, $hidden),
            'new_values' => $newValues === null ? null : static::sanitizeAuditPayload($newValues, $hidden),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  list<string>  $hidden
     * @return array<string, mixed>
     */
    protected static function sanitizeAuditPayload(array $payload, array $hidden): array
    {
        foreach ($hidden as $key) {
            unset($payload[$key]);
        }

        unset($payload['password'], $payload['remember_token']);

        return $payload;
    }
}
