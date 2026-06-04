<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Document extends Model {
    protected $fillable = ['lead_id','booking_id','type','file_name','file_path','uploaded_by'];
    public function lead() { return $this->belongsTo(Lead::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function uploader() { return $this->belongsTo(User::class,'uploaded_by'); }
}
