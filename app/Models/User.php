<?php

namespace App\Models;

use App\Mail\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Cart;
use App\Models\Message;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // إضافة الدور هنا
        'phone',
        'image',
    ];

    protected $visible = [
        'name',
        'email',
    ];

    protected $guarded = [
        'id',
    ];
    // The Role Is String BS The Type Is Enum
    // -1 = Owner, 0 = Admin, 1 = User
    const ROLE_OWNER = -1;
    const ROLE_ADMIN = 0;
    const ROLE_SELLER = 1;
    const ROLE_USER = 2;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // Relation with Cart
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Relation with Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }


    //Relation with Message
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Relation with Category
    public function categories()
    {
        return $this->hasMany(Category::class, 'user_id');
    }

    public function news()
    {
        return $this->hasMany(News::class, 'user_id');
    }

    public function ownerData()
{
    return $this->hasOne(OwnerData::class, 'user_id');
}

public function comments()
{
    return $this->hasMany(NewsComments::class , 'user_id');
}

public function usermsg()
{
    return $this->hasMany(Usermsg::class,'user_id');
}

    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\VerifyEmail);
    }

}
