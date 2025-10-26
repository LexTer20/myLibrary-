<?php

namespace App\Models; 
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model; 

class Student extends Model 
{ 
    use HasFactory; 
    
    protected $fillable = [ 
        'studentNumber', 'lname', 'fname', 'mi', 'email', 'contactNumber' 
    ]; 

    // Relationship with borrowings
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // Get active borrowings (not returned)
    public function activeBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed');
    }

    // Get overdue borrowings
    public function overdueBorrowings()
    {
        return $this->borrowings()->where('status', 'borrowed')
            ->where('due_date', '<', now());
    }

    // Check if student can borrow more books (limit of 5 books)
    public function canBorrow()
    {
        return $this->activeBorrowings()->count() < 5;
    }
} 