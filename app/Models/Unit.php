<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Unit extends Model {
    protected $fillable = ['property_id','unit_number','floor','block','type','size_sqft','price','status','features'];
    public function property() { return $this->belongsTo(Property::class); }
    public function leads() { return $this->hasMany(Lead::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
}
