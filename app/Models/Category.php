<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['name', 'description', 'image', 'is_active' ,'user_id' ];
    protected $casts = [
        'is_active' => 'boolean',
    ];
    protected $guarded = ['id'];

    // protected $hidden = ['created_at', 'updated_at'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

public function user()
{
    return $this->belongsTo(User::class, 'user_id')
                ->whereIn('role', [
                    User::ROLE_SELLER,
                    User::ROLE_ADMIN,
                    User::ROLE_OWNER
                ]);
}


}
