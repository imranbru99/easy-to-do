<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EasyTodo extends Model
{
    protected $table = 'easy_todos';

    protected $fillable = ['task', 'minutes', 'tiny', 'cheer'];

    protected $casts = ['tiny' => 'boolean'];
}
