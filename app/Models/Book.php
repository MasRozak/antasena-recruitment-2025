<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'description',
        'status',
        'available_copies',
    ];

    protected $casts = [
        'available_copies' => 'integer',
    ];

    public function bookLoans()
    {
        return $this->hasMany(BookLoan::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available')->where('available_copies', '>', 0);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available' && $this->available_copies > 0;
    }

    public function decrementAvailableCopies(): void
    {
        if ($this->available_copies > 0) {
            $this->decrement('available_copies');
        }
    }

    public function incrementAvailableCopies(): void
    {
        $this->increment('available_copies');
    }
}