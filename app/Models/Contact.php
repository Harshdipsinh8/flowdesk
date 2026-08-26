<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'email', 'company', 'status'];

    public function notes()
    {
        return $this->hasMany(Note::class)->orderBy('created_at', 'asc');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}