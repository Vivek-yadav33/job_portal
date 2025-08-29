<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppliedJob extends Model
{
    protected $guarded =[];
    use HasFactory;

    public function employer(){
        return $this->belongsTo(Employer::class,'id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}

