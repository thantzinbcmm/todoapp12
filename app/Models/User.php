// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username', 'email', 'password_hash',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    // JWTSubject interface methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Override password attribute to comply with Laravel conventions
    public function setPasswordAttribute($value)
    {
        $this->attributes['password_hash'] = bcrypt($value);
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'user_id', 'user_id');
    }
}