<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'subject',
        'description',
        'due_date',
        'is_done',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
