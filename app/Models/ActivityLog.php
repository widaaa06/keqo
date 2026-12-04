<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const TAG = ['Login' => 'i', 'Template' => 'p', 'Dokumen' => 'w', 'AI' => 'x', 'Berbagi' => 'x'];

    protected $fillable = ['user_id', 'jenis', 'aktivitas'];

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Catat satu aktivitas sistem (dipakai juga oleh fitur sisi User). */
    public static function record(string $jenis, string $aktivitas, ?int $userId = null): self
    {
        return static::create([
            'user_id' => $userId ?? auth()->id(),
            'jenis' => $jenis,
            'aktivitas' => $aktivitas,
        ]);
    }
}
