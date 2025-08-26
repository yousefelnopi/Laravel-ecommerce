<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    //
    protected $table = 'news';
    protected $fillable = [

        'title',
        'slug',
        'content',
        'image',
        'user_id',
    ];
    protected $casts = [
        'published_at' => 'datetime',
    ];
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function comments()
{
    return $this->hasMany(NewsComments::class, 'new_id');
}

}
