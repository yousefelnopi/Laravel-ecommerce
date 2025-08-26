<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';
    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
