<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Booking extends Model {
    use SoftDeletes;
    protected $fillable = ['lead_id','property_id','unit_id','agent_id','booking_number','total_amount','paid_amount','booking_date','status'];
    protected $casts = ['booking_date'=>'date'];

    protected static function booted() {
        static::creating(function ($b) {
            if (empty($b->booking_number)) {
                $b->booking_number = 'BK'.date('Ymd').strtoupper(substr(uniqid(),-5));
            }
        });
    }
    public function lead() { return $this->belongsTo(Lead::class); }
    public function property() { return $this->belongsTo(Property::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
    public function agent() { return $this->belongsTo(User::class,'agent_id'); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function commission() { return $this->hasOne(Commission::class); }
    public function documents() { return $this->hasMany(Document::class); }

    public function getBalanceAttribute() {
        return $this->total_amount - $this->paid_amount;
    }

    public function syncPaidAmount() {
        $this->update([
            'paid_amount' => $this->payments()->where('status', 'paid')->sum('amount')
        ]);
    }

    public function getPaymentProgressAttribute() {
        if ($this->total_amount <= 0) return 0;
        return ($this->paid_amount / $this->total_amount) * 100;
    }
}
