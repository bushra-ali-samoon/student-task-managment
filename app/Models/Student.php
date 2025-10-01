<?php

namespace App\Models;
 
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
//     public function tasks()
// {
//     return $this->hasMany(Task::class);
// }
 public function tasks()
{
    return $this->hasMany(\App\Models\Task::class, 'student_id');
}

}
