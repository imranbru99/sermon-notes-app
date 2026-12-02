<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SermonNote extends Model
{
    protected $table = 'sermon_notes';

    protected $fillable = ['sermon_title', 'preached_on', 'scripture', 'series_name', 'landed', 'voice', 'outline'];

    protected $casts = ['preached_on' => 'date', 'landed' => 'boolean'];
}
