<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'author_name',
        'body',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}