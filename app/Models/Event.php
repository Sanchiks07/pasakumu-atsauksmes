<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model {
    protected $fillable = [
        'title',
        'event_date',
        'description',
        'feedback_open',
    ];

    public function feedback(): HasMany {
        return $this->hasMany(Feedback::class);
    }
}