<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id', 'is_available'];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover || ! Storage::disk('public')->exists($this->cover)) {
            return null;
        }

        return Storage::disk('public')->url($this->cover);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
