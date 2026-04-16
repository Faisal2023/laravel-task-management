<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
<<<<<<< HEAD
        'priority',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
=======
>>>>>>> 37714b0b7720ec1f4f8b6f101277334dd8f02d08
    ];
}
