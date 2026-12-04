<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    public const KATEGORI = ['Word (.docx)', 'Excel (.xlsx)', 'PowerPoint (.pptx)', 'Lainnya'];

    protected $fillable = [
        'name',
        'category',
        'description',
        'file_path',
    ];

    /** Kelas warna berdasarkan kategori (w = Word, x = Excel, p = PowerPoint, o = lainnya). */
    public function getCssAttribute(): string
    {
        $c = (string) $this->category;

        return match (true) {
            str_contains($c, 'Word') => 'w',
            str_contains($c, 'Excel') => 'x',
            str_contains($c, 'PowerPoint') => 'p',
            default => 'o',
        };
    }

    public function getIsImageAttribute(): bool
    {
        return $this->file_path
            && in_array(strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'gif', 'webp']);
    }
}
