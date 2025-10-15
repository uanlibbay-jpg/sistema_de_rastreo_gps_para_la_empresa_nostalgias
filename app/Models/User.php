<?php

namespace App\Models;

use App\Models\Conductor;
use App\Models\Operadora;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /* ==========================
     | Constantes de Roles
     |========================== */
    public const ROLE_ADMIN     = 'admin';
    public const ROLE_OPERADORA = 'operadora';
    public const ROLE_CONDUCTOR = 'conductor';

    /* ==========================
     | Campos asignables
     |========================== */
    protected $fillable = [
        'name',
        'email',        // opcional
        'username',     // opcional (para login alternativo)
        'phone',        // opcional (para SMS/WhatsApp)
        'password',
        'role',
        'conductor_id',
        'operadora_id',
        'is_active',
    ];

    /* ==========================
     | Campos ocultos
     |========================== */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ==========================
     | Casts
     |========================== */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active'         => 'boolean',
    ];

    /* ==========================
     | Relaciones
     |========================== */
    public function conductor()
    {
        return $this->belongsTo(Conductor::class, 'conductor_id');
    }

    public function operadora()
    {
        return $this->belongsTo(Operadora::class, 'operadora_id');
    }

    /* ==========================
     | Helpers de rol
     |========================== */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOperadora(): bool
    {
        return $this->role === self::ROLE_OPERADORA;
    }

    public function isConductor(): bool
    {
        return $this->role === self::ROLE_CONDUCTOR;
    }

    /* ==========================
     | Scopes
     |========================== */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function scopeActive($query, bool $active = true)
    {
        return $query->where('is_active', $active);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (!$term) return $query;

        return $query->where(function ($q) use ($term) {
            $like = '%'.$term.'%';
            $q->where('name', 'like', $like)
              ->orWhere('username', 'like', $like)
              ->orWhere('email', 'like', $like);
        });
    }

    /* ==========================
     | Mutadores / Atributos
     |========================== */

    /** Hash automático de password */
    protected function password(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                if (blank($value)) return null;
                return Hash::needsRehash($value) ? Hash::make($value) : $value;
            }
        );
    }

    /** Normaliza email */
    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value !== null ? mb_strtolower(trim($value)) : null
        );
    }

    /** Normaliza username */
    protected function username(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => $value !== null ? trim($value) : null
        );
    }

    /** Accesor para mostrar identificador de login */
    public function getLoginIdAttribute(): string
    {
        return $this->username
            ?? $this->email
            ?? (string) $this->id;
    }

    /* ==========================
     | Notificaciones
     |========================== */

    /** Reset de contraseña (email) */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \Illuminate\Auth\Notifications\ResetPassword($token));
    }

    /** Para SMS vía Vonage/Twilio */
    public function routeNotificationForVonage($notification)
    {
        return $this->phone ?: null;
    }

    /** Para WhatsApp (si implementas canal custom) */
    public function routeNotificationForWhatsApp($notification)
    {
        return $this->phone ?: null;
    }
}
