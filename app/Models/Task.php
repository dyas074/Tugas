<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    
    // Menentukan kolom yang bisa diisi secara massal
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'is_completed',
        'user_id'
    ];

    // Hubungan dengan model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
