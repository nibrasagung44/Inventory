<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'level',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
