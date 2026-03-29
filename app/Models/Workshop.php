<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'scheduled_at',
        'ends_at',
        'capacity',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * The users enrolled in this workshop.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'workshop_user')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
