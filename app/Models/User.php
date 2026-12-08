<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'google_id',
    'code',
    'name',
    'email',
    'password',
    'no_whatsapp',
    'role',
    'avatar',
    'suspended_until',
    'suspend_reason',
])]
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
            'suspended_until' => 'datetime',
        ];
    }

    // Otomatis generate US-{id} setelah akun pengguna dibuat
    protected static function booted(): void
    {
        static::created(function (User $user) {
            if (empty($user->code)) {
                $user->forceFill([
                    'code' => 'US-' . $user->id,
                ])->saveQuietly();
            }
        });
    }

    public function isProfileComplete(): bool
    {
        return !empty($this->no_whatsapp);
    }

    public function isSuspended(): bool
    {
        return $this->suspended_until !== null && now()->lt($this->suspended_until);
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