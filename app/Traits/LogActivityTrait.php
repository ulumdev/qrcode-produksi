<?php

namespace App\Traits;

use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogActivityTrait
{
    /**
     * Log activity
     */
    public static function logActivity($subject, $oldValues = null, $newValues = null, $tableName = null, $recordId = null)
    {
        $log = [
            'subject' => $subject,
            'url' => Request::fullUrl(),
            'method' => Request::method(),
            'ip' => Request::ip(),
            'agent' => Request::header('User-Agent'),
            'user_id' => Auth::id(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'table_name' => $tableName,
            'record_id' => $recordId,
        ];

        LogActivity::create($log);
    }

    /**
     * Auto log for model events
     */
    protected static function bootLogActivityTrait()
    {
        // Created event
        static::created(function ($model) {
            $subject = "Created {$model->getTable()} #{$model->id}";
            self::logActivity($subject, null, $model->toArray(), $model->getTable(), $model->id);
        });

        // Updated event
        static::updated(function ($model) {
            $changes = $model->getChanges();
            $oldValues = array_intersect_key($model->getOriginal(), $changes);

            $subject = "Updated {$model->getTable()} #{$model->id}";
            self::logActivity($subject, $oldValues, $changes, $model->getTable(), $model->id);
        });

        // Deleted event
        static::deleted(function ($model) {
            $subject = "Deleted {$model->getTable()} #{$model->id}";
            self::logActivity($subject, $model->toArray(), null, $model->getTable(), $model->id);
        });
    }
}
