<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Property extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['builder_id','name','description','location','address','latitude','longitude','total_units','price_range','status','amenities'];
    protected $casts = ['amenities'=>'array'];
    public function builder() { return $this->belongsTo(User::class,'builder_id'); }
    public function units() { return $this->hasMany(Unit::class); }
    public function images() { return $this->hasMany(PropertyImage::class); }
    public function featuredImage() { return $this->hasOne(PropertyImage::class)->where('is_featured', true); }
    public function leads() { return $this->hasMany(Lead::class); }
    public function siteVisits() { return $this->hasMany(SiteVisit::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
}
