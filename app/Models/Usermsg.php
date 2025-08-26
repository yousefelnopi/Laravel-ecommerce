<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usermsg extends Model
{
    protected $table = 'usermsgs';

    // الأعمدة المسموح تعبئتها
    protected $fillable = ['user_id', 'profile_id', 'title', 'message'];

    // اللي بعت الرسالة
    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // اللي استقبل الرسالة
    public function receiver()
    {
        return $this->belongsTo(User::class, 'profile_id');
    }
}
