<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Lead extends Model {
    use SoftDeletes;
    protected $fillable = ['agent_id','client_name','client_phone','client_email','property_id','unit_id','budget_min','budget_max','source','status','requirements'];
    public function agent() { return $this->belongsTo(User::class,'agent_id'); }
    public function property() { return $this->belongsTo(Property::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function followups() { return $this->hasMany(Followup::class); }
    public function activities() { return $this->hasMany(Activity::class)->latest(); }
    public function siteVisits() { return $this->hasMany(SiteVisit::class); }
    public function booking() { return $this->hasOne(Booking::class); }
    public function documents() { return $this->hasMany(Document::class); }

    public function statusBadge(): string {
        return match($this->status) {
            'new' => 'bg-gray-100 text-gray-700',
            'contacted' => 'bg-sky-100 text-sky-700',
            'site_visit' => 'bg-amber-100 text-amber-700',
            'negotiation' => 'bg-blue-100 text-blue-700',
            'booked','closed_won' => 'bg-green-100 text-green-700',
            'closed_lost' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
    public function clientInitials(): string {
        $parts = explode(' ', trim($this->client_name));
        return strtoupper(substr($parts[0],0,1) . (isset($parts[1])?substr($parts[1],0,1):''));
    }
}
