<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    public const LETTERS = ['A', 'B', 'C', 'D', 'E'];

    protected $fillable = ['body', 'options', 'correct'];

    protected $casts = ['options' => 'array', 'correct' => 'integer'];
}
