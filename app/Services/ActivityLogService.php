<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * ActivityLogService — Pusat pencatatan seluruh aktivitas sistem.
 *
 * Semua controller cukup memanggil:
 *   ActivityLogService::log(action: '...', description: '...');
 *
 * Service ini otomatis mengambil:
 *   - user_id   dari auth()->id()
 *   - ip_address dari request()->ip()
 *   - user_agent dari request()->userAgent()
 *
 * Seluruh pemanggilan dibungkus try-catch agar error logging
 * tidak pernah menyebabkan fitur utama crash.
 */
class ActivityLogService
{
    // ─── Core Logger ─────────────────────────────────────────────

    /**
     * Catat satu aktivitas ke tabel activity_logs.
     *
     * @param string       $action       Kode aksi, mis. 'login', 'create_user', 'sync_ports'
     * @param string       $description  Kalimat human-readable
     * @param string|null  $modelType    Nama class model terkait, mis. App\Models\User
     * @param int|null     $modelId      ID record terkait
     * @param array|null   $changes      Array perubahan data {old: ..., new: ...}
     * @param int|null     $userId       Override user_id (default: auth user saat ini)
     */
    public static function log(
        string  $action,
        string  $description,
        ?string $modelType = null,
        ?int    $modelId   = null,
        ?array  $changes   = null,
        ?int    $userId    = null
    ): void {
        try {
            ActivityLog::create([
                'user_id'    => $userId ?? auth()->id(),
                'action'     => $action,
                'model_type' => $modelType,
                'model_id'   => $modelId,
                'description'=> $description,
                'changes'    => $changes,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // Log ke Laravel log agar tidak silent-fail
            \Log::warning('ActivityLogService: gagal menyimpan log', [
                'action'    => $action,
                'error'     => $e->getMessage(),
            ]);
        }
    }

    // ─── Convenience Shortcuts ────────────────────────────────────

    /**
     * Log dari model Eloquent — otomatis isi model_type & model_id.
     */
    public static function logModel(
        string  $action,
        string  $description,
        Model   $model,
        ?array  $changes = null
    ): void {
        static::log(
            action:      $action,
            description: $description,
            modelType:   get_class($model),
            modelId:     $model->getKey(),
            changes:     $changes,
        );
    }

    /**
     * Log aktivitas authentication (user bisa juga null saat logout).
     */
    public static function logAuth(
        string $action,
        string $description,
        ?int   $userId = null
    ): void {
        static::log(
            action:      $action,
            description: $description,
            userId:      $userId,
        );
    }

    /**
     * Log aktivitas sistem / background tanpa user (mis. API sync).
     */
    public static function logSystem(
        string  $action,
        string  $description,
        ?string $modelType = null,
        ?int    $modelId   = null,
        ?array  $changes   = null
    ): void {
        static::log(
            action:      $action,
            description: $description,
            modelType:   $modelType,
            modelId:     $modelId,
            changes:     $changes,
            userId:      auth()->id(), // bisa null jika sistem/CLI
        );
    }

    // ─── Named Helpers untuk modul spesifik ──────────────────────

    /** Authentication */
    public static function login($user): void
    {
        static::logAuth('login', "User {$user->name} ({$user->email}) berhasil login.", $user->id);
    }

    public static function logout($user): void
    {
        static::logAuth('logout', "User {$user->name} ({$user->email}) logout dari sistem.", $user->id);
    }

    public static function register($user): void
    {
        static::logAuth('register', "User baru terdaftar: {$user->name} ({$user->email}).", $user->id);
    }

    /** User Management */
    public static function createUser($targetUser, $actorName = null): void
    {
        $actor = $actorName ?? (auth()->user()?->name ?? 'Admin');
        static::logModel(
            'create_user',
            "{$actor} membuat user baru: {$targetUser->name} ({$targetUser->email}).",
            $targetUser
        );
    }

    public static function updateUser($targetUser, array $changes = []): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'update_user',
            "{$actor} mengubah data user: {$targetUser->name} ({$targetUser->email}).",
            $targetUser,
            $changes ?: null
        );
    }

    public static function deleteUser($targetUser): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'delete_user',
            "{$actor} menghapus user: {$targetUser->name} ({$targetUser->email}).",
            $targetUser
        );
    }

    public static function toggleUserStatus($targetUser, bool $activated): void
    {
        $actor  = auth()->user()?->name ?? 'Admin';
        $status = $activated ? 'mengaktifkan' : 'menonaktifkan';
        $action = $activated ? 'activate_user' : 'deactivate_user';
        static::logModel(
            $action,
            "{$actor} {$status} akun user: {$targetUser->name}.",
            $targetUser
        );
    }

    public static function resetUserPassword($targetUser): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'reset_password',
            "{$actor} mereset password user: {$targetUser->name}.",
            $targetUser
        );
    }

    /** Port Dataset */
    public static function syncPorts(int $count): void
    {
        $actor = auth()->user()?->name ?? 'System';
        static::logSystem(
            'sync_ports',
            "{$actor} melakukan sync dataset pelabuhan — {$count} port diimport/diperbarui.",
            \App\Models\Port::class
        );
    }

    public static function syncPortsFailed(string $errorMessage): void
    {
        $actor = auth()->user()?->name ?? 'System';
        static::logSystem(
            'sync_ports_failed',
            "{$actor} gagal sync dataset pelabuhan: {$errorMessage}."
        );
    }

    /** Article / News */
    public static function analyzeArticle($article): void
    {
        $actor = auth()->user()?->name ?? 'System';
        static::logModel(
            'analyze_article',
            "{$actor} menjalankan analisis sentimen pada artikel: {$article->title}.",
            $article
        );
    }

    public static function analyzeAllArticles(int $count): void
    {
        $actor = auth()->user()?->name ?? 'System';
        static::logSystem(
            'analyze_all_articles',
            "{$actor} menjalankan analisis sentimen batch — {$count} artikel diproses.",
            \App\Models\News::class
        );
    }

    public static function publishArticle($article): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'publish_article',
            "{$actor} mempublish artikel: {$article->title}.",
            $article
        );
    }

    public static function unpublishArticle($article): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'unpublish_article',
            "{$actor} mengubah artikel ke draft: {$article->title}.",
            $article
        );
    }

    public static function deleteArticle($article): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'delete_article',
            "{$actor} menghapus artikel: {$article->title}.",
            $article
        );
    }

    /** Contact Messages */
    public static function contactSubmitted($contactMessage): void
    {
        static::log(
            action:      'contact_submitted',
            description: "Pesan baru dari {$contactMessage->name} ({$contactMessage->email}) — Subjek: {$contactMessage->subject}.",
            modelType:   \App\Models\ContactMessage::class,
            modelId:     $contactMessage->id,
            userId:      null, // Guest action
        );
    }

    public static function contactRead($contactMessage): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'contact_read',
            "{$actor} membaca pesan dari {$contactMessage->name} ({$contactMessage->email}).",
            $contactMessage
        );
    }

    public static function contactReplied($contactMessage): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'contact_replied',
            "{$actor} membalas pesan dari {$contactMessage->name} ({$contactMessage->email}).",
            $contactMessage
        );
    }

    public static function contactDeleted($contactMessage): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logModel(
            'contact_deleted',
            "{$actor} menghapus pesan dari {$contactMessage->name} ({$contactMessage->email}).",
            $contactMessage
        );
    }

    /** Settings */
    public static function updateSettings(string $settingsType = 'General'): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logSystem(
            'update_settings',
            "{$actor} memperbarui {$settingsType} Settings."
        );
    }

    public static function clearCache(string $cacheType): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        static::logSystem(
            'clear_cache',
            "{$actor} membersihkan cache: {$cacheType}."
        );
    }

    public static function backupDatabase(bool $success): void
    {
        $actor = auth()->user()?->name ?? 'Admin';
        $status = $success ? 'berhasil membuat backup database' : 'gagal membuat backup database';
        static::logSystem(
            'backup_database',
            "{$actor} {$status}."
        );
    }

    public static function toggleMaintenance(bool $maintenanceOn): void
    {
        $actor  = auth()->user()?->name ?? 'Admin';
        $status = $maintenanceOn ? 'mengaktifkan' : 'menonaktifkan';
        static::logSystem(
            'toggle_maintenance',
            "{$actor} {$status} maintenance mode."
        );
    }

    /** Risk Score */
    public static function generateRiskScores(int $count): void
    {
        $actor = auth()->user()?->name ?? 'System';
        static::logSystem(
            'generate_risk_scores',
            "{$actor} menghitung ulang risk score — {$count} negara diproses.",
            \App\Models\RiskScore::class
        );
    }
}
