<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['tenant_id','lead_id','disk','path','original_name','mime','size'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
