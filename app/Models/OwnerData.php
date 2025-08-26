<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OwnerData extends Model
{
    //

    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $table = 'owners';
    protected $fillable = [

        'name',
        'email',
        'note',
        'facebook',
        'instagram',
        'linkedin',
        'image',
        'user_id',
    ];
    protected $guarded = [
        'id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

public static function getOwnersList()
{
    return self::select('id', 'name', 'email', 'note', 'facebook', 'instagram', 'linkedin', 'image')->get();
}


}
