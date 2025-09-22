<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['tenant_id','name','email','phone'];

    public function media()
    {
        return $this->hasMany(Media::class);
    }
}
