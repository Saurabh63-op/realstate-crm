<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Commission extends Model {
    protected $fillable = ['agent_id','booking_id','percentage','amount','status','paid_date'];
    protected $casts = ['paid_date'=>'date'];
    public function agent() { return $this->belongsTo(User::class,'agent_id'); }
    public function booking() { return $this->belongsTo(Booking::class); }
}
