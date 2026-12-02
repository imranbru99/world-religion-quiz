<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorldCard extends Model
{
    protected $table = 'world_cards';

    protected $fillable = ['question_text', 'tradition', 'answer_line', 'source_name', 'age_band', 'checked', 'explanation'];

    protected $casts = ['checked' => 'boolean'];
}
