<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable {
    use HasFactory, Notifiable, SoftDeletes;
    protected $fillable = ['name','email','password','role','phone','avatar','is_active','commission_rate'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','password'=>'hashed','is_active'=>'boolean','commission_rate'=>'decimal:2'];

    public function isBuilder(): bool { return $this->role === 'builder'; }
    public function isAgent(): bool { return $this->role === 'agent'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }

    public function dashboardPath(): string {
        return match ($this->role) {
            'builder' => '/builder/dashboard',
            'agent' => '/agent/dashboard',
            'customer' => '/customer/dashboard',
            default => '/login',
        };
    }

    public function properties() { return $this->hasMany(Property::class, 'builder_id'); }
    public function leads() { return $this->hasMany(Lead::class, 'agent_id'); }
    public function commissions() { return $this->hasMany(Commission::class, 'agent_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'agent_id'); }
    public function followups() { return $this->hasMany(Followup::class, 'agent_id'); }
    public function siteVisits() { return $this->hasMany(SiteVisit::class, 'agent_id'); }
    public function initials(): string {
        $parts = explode(' ', trim($this->name));
        return strtoupper(substr($parts[0],0,1) . (isset($parts[1])?substr($parts[1],0,1):''));
    }
}
