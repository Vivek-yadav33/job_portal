<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSeeker extends Model
{
    use HasFactory;
    public function jobs(){
        return $this->belongsToMany(JobApplication::class,'job_job_seekers');
    }
    protected $fillable = [
        'id',
        'user_id',
        'phone',
        'address',
        'education',
        'resume_file_path',
        'experience',
        'about_me',
        'skills'

    ];
}
