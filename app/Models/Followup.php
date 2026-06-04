<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Followup extends Model
{
    protected $fillable = ['lead_id', 'agent_id', 'followup_date', 'type', 'note', 'is_completed'];

    protected $casts = ['followup_date' => 'datetime', 'is_completed' => 'boolean'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}

//
