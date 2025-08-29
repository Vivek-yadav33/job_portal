<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JobApplication;

class Employer extends Model
{
  use HasFactory;
 
  protected $fillable = [
    'company_name',
    'company_logo',
    'website',
    'industry',
    'id',
    'location',
    'description',
    'email',
    'user_id'
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }
   public function jobs()
  {
    return $this->hasMany(JobApplication::class,'employer_id');
  }
  
}
