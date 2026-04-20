<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            $modelName = class_basename($model);
            ActivityLog::log(
                action: 'created',
                description: "{$modelName} baru dibuat" . (isset($model->nomor_peminjaman) ? ": {$model->nomor_peminjaman}" : (isset($model->nomor_pengembalian) ? ": {$model->nomor_pengembalian}" : " (ID: {$model->id})")),
                modelType: get_class($model),
                modelId: $model->id,
                properties: ['attributes' => $model->getAttributes()],
            );
        });

        static::updated(function ($model) {
            $modelName = class_basename($model);
            $changes = $model->getChanges();
            unset($changes['updated_at']);

            if (empty($changes)) {
                return;
            }

            $original = collect($model->getOriginal())
                ->only(array_keys($changes))
                ->toArray();

            ActivityLog::log(
                action: 'updated',
                description: "{$modelName} diperbarui" . (isset($model->nomor_peminjaman) ? ": {$model->nomor_peminjaman}" : (isset($model->nomor_pengembalian) ? ": {$model->nomor_pengembalian}" : " (ID: {$model->id})")),
                modelType: get_class($model),
                modelId: $model->id,
                properties: ['old' => $original, 'new' => $changes],
            );
        });

        static::deleted(function ($model) {
            $modelName = class_basename($model);
            ActivityLog::log(
                action: 'deleted',
                description: "{$modelName} dihapus (ID: {$model->id})",
                modelType: get_class($model),
                modelId: $model->id,
                properties: ['attributes' => $model->getAttributes()],
            );
        });
    }
}
