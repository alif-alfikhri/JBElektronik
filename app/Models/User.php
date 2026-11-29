<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'no_whatsapp', 'role', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function getAvatarUrlAttribute(): ?string
    {
        if (!empty($this->avatar)) {
            return asset('storage/' . $this->avatar);
        }

        return null;
    }

    public function getInitialAttribute(): string
    {
        $name = trim((string) ($this->name ?? 'U'));

        return mb_strtoupper(mb_substr($name, 0, 1));
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function isAdmin(): bool
    {
        return ($this->role ?? '') === 'admin';
    }

    public function warnings()
    {
        return $this->hasMany(\App\Models\UserWarning::class, 'user_id');
    }

    public function unreadWarnings()
    {
        return $this->hasMany(\App\Models\UserWarning::class, 'user_id')->where('is_read', false);
    }
}