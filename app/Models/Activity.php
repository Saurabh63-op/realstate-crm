<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Activity extends Model {
    protected $fillable = ['lead_id','user_id','action','description'];
    public function lead() { return $this->belongsTo(Lead::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function log(int $leadId, string $action, ?string $description = null): self {
        return static::create([
            'lead_id' => $leadId,
            'user_id' => auth()->id() ?? 1,
            'action' => $action,
            'description' => $description,
        ]);
    }
}
