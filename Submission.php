<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'submissions';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_name',
        'assignment_title',
        'status',
    ];

    /**
     * The allowed status values.
     */
    const STATUSES = ['pending', 'submitted'];
}