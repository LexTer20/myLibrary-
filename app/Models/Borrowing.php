<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'book_id',
        'borrowed_date',
        'due_date',
        'returned_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'borrowed_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date',
    ];

    // Relationship with student
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Relationship with book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Check if borrowing is overdue
    public function isOverdue()
    {
        return $this->status === 'borrowed' && $this->due_date < Carbon::today();
    }

    // Calculate days overdue
    public function daysOverdue()
    {
        if ($this->isOverdue()) {
            return Carbon::today()->diffInDays($this->due_date);
        }
        return 0;
    }

    // Mark as returned
    public function markAsReturned()
    {
        $this->update([
            'status' => 'returned',
            'returned_date' => Carbon::today()
        ]);

        // Update book available copies
        $this->book->increment('available_copies');
    }
}
