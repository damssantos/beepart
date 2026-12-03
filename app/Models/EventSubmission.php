<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSubmission extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'slug',
        'title',
        'category',
        'organizer',
        'event_date',
        'event_time',
        'location',
        'price',
        'contact',
        'description',
        'thumbnail',
        'status',
        'admin_note',
    ];
}
