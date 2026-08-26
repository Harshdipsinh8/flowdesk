<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['event_type', 'contact_id', 'description', 'created_at'];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }
}