<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hobby extends Model
{
    protected $fillable = [
        'family_head_id',
        'hobby_name',
    ];

    public function familyHead()
    {
        return $this->belongsTo(FamilyHead::class);
    }
}
