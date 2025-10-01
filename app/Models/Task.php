<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'title',
        'description',
        'due_date',
        'status',
        'category_id',
    ];

    public function student()
{
    return $this->belongsTo(\App\Models\Student::class, 'student_id');
}
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
