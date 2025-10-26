<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'genre',
        'description',
        'total_copies',
        'available_copies',
        'location',
        'status'
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_copies' => 'integer',
        'available_copies' => 'integer',
    ];

    // Relationship with borrowings
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // Check if book is available for borrowing
    public function isAvailable()
    {
        return $this->available_copies > 0 && $this->status === 'available';
    }

    // Get active borrowings (not returned)
    public function activeBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed');
    }
}
