<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model {
    protected $table = 'feedback';

    protected $fillable = [
        'rating',
        'liked',
        'disliked',
        'improvements',
    ];

    public function event(): BelongsTo {
        return $this->belongsTo(Event::class);
    }
}