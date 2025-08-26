<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsComments extends Model
{
    //
    protected $table = 'news_comments';
    protected $fillable = [
        'user_id',
        'new_id',
        'comment',
    ];

    public function new()
    {

        return $this->belongsTo(News::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
