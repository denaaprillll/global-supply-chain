<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_name',
        'endpoint',
        'method',
        'response_code',
        'response_time',
        'request_data',
        'response_data',
    ];

    protected $casts = [
        'response_time' => 'float',
        'response_code' => 'integer',
    ];

    // ─── Scopes ───────────────────────────────────────────────────

    public function scopeSuccessful($query)
    {
        return $query->whereBetween('response_code', [200, 299]);
    }

    public function scopeFailed($query)
    {
        return $query->where('response_code', '>=', 400);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeForApi($query, string $apiName)
    {
        return $query->where('api_name', $apiName);
    }

    // ─── Accessors ────────────────────────────────────────────────

    public function getStatusAttribute(): string
    {
        return match (true) {
            $this->response_code >= 200 && $this->response_code < 300 => 'success',
            $this->response_code >= 300 && $this->response_code < 400 => 'redirect',
            $this->response_code >= 400 && $this->response_code < 500 => 'client_error',
            $this->response_code >= 500 => 'server_error',
            default => 'unknown'
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'success' => 'bg-green-100 text-green-800',
            'redirect' => 'bg-blue-100 text-blue-800',
            'client_error' => 'bg-yellow-100 text-yellow-800',
            'server_error' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
}
