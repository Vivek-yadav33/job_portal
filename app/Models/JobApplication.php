<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;
    public function employer(){
      return $this->belongsTo(Employer::class,'employer_id');
    } 
    
    public function jobSeeker(){
      return $this->belongsToMany(JobSeeker::class,'job_job_seekers');
    }
      protected $fillable = [
        'title',
        'salary',
        'requirements',
        'description',
        'location',
        'application_deadline',
        'job_type',
        'experience_level',
        'status',
        'id',
        'employer_id'
    ];
}
