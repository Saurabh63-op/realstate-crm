<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model {
    protected $fillable = ['booking_id','invoice_number','milestone','amount','due_date','paid_date','status','payment_method','transaction_id','remarks','proof_path','is_verified'];
    protected $casts = ['due_date'=>'date','paid_date'=>'date','is_verified'=>'boolean'];

    protected static function booted() {
        static::created(function ($p) {
            if (empty($p->invoice_number)) {
                $p->invoice_number = 'INV-' . str_pad($p->id, 4, '0', STR_PAD_LEFT);
                $p->saveQuietly();
            }
            $p->syncBookingPaidAmount();
        });

        static::updated(function ($p) {
            $p->syncBookingPaidAmount();
        });

        static::deleted(function ($p) {
            $p->syncBookingPaidAmount();
        });
    }

    public function syncBookingPaidAmount() {
        if ($this->booking) {
            $this->booking->syncPaidAmount();
        }
    }

    public function booking() { return $this->belongsTo(Booking::class); }
}
