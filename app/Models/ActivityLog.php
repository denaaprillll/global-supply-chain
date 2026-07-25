<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'description',
        'changes',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'changes' => 'array',
        'user_id' => 'integer',
        'model_id' => 'integer',
    ];

    // ─── Relationships ────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        if ($this->model_type && $this->model_id) {
            return $this->model_type::find($this->model_id);
        }
        return null;
    }

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByModel($query, string $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    // ─── Static Methods ───────────────────────────────────────────

    public static function log(array $attributes): self
    {
        return static::create(array_merge($attributes, [
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]));
    }

    public static function logLogin($user): self
    {
        return static::log([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => "User {$user->name} logged in",
        ]);
    }

    public static function logLogout($user): self
    {
        return static::log([
            'user_id' => $user->id,
            'action' => 'logout', 
            'description' => "User {$user->name} logged out",
        ]);
    }

    public static function logModelAction(string $action, Model $model, ?array $changes = null): self
    {
        $user = auth()->user();
        
        return static::log([
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'description' => static::generateDescription($action, $model, $user),
            'changes' => $changes,
        ]);
    }

    private static function generateDescription(string $action, Model $model, ?User $user): string
    {
        $modelName = class_basename($model);
        $userName = $user ? $user->name : 'System';
        
        return match ($action) {
            'created' => "{$userName} created {$modelName} #{$model->id}",
            'updated' => "{$userName} updated {$modelName} #{$model->id}",
            'deleted' => "{$userName} deleted {$modelName} #{$model->id}",
            'published' => "{$userName} published {$modelName} #{$model->id}",
            'unpublished' => "{$userName} unpublished {$modelName} #{$model->id}",
            default => "{$userName} performed {$action} on {$modelName} #{$model->id}",
        };
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getActionBadgeAttribute(): string
    {
        return match ($this->action) {
            'login' => 'bg-green-100 text-green-800',
            'logout' => 'bg-gray-100 text-gray-800',
            'created' => 'bg-blue-100 text-blue-800',
            'updated' => 'bg-yellow-100 text-yellow-800',
            'deleted' => 'bg-red-100 text-red-800',
            'published' => 'bg-emerald-100 text-emerald-800',
            default => 'bg-slate-100 text-slate-800'
        };
    }

    public function getActionIconAttribute(): string
    {
        return match ($this->action) {
            'login' => '🔑',
            'logout' => '👋',
            'created' => '✨',
            'updated' => '📝',
            'deleted' => '🗑️',
            'published' => '📢',
            'import' => '📥',
            'sync' => '🔄',
            default => '⚡'
        };
    }
}
