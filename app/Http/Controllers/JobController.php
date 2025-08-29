<?php
namespace App\Http\Controllers;
use App\Mail\welcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\AppliedJob;

use App\Models\Employer;
use App\Models\JobApplication;
use App\Models\JobSeeker;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
  public function applyJob(Request $request,string $id){
    $request->validate([
      'name'=>'required',
      'email'=>'required|email',
      'phone_number'=>'required',
      'about'=>'required',
      'address'=>'required',
      'resume'=>'required'
    ]);
    // dd('under');
// dd($id);
    $userId = Auth::user()->id;
    $job = JobApplication::find($id);
    // dd($id);
    $emp = Employer::where('id','=')->first();

    AppliedJob::create([
      'name'=>$request->name,
      'email'=>$request->email,
      'resume'=>$request->resume,
      'location'=>$request->address,
      'about'=>$request->about,
      'phone_number'=>$request->phone_number,
      'user_id'=>$userId,
      'employer_id'=>$job->employer_id,
      'job_application_id'=>$id

    ]);
    $to=$request->email;
        $m='application applied successfully';
        $subject = 'welcome to Job Portal';
       Mail::to($to)->send(new welcomeMail($m,$subject));
     return redirect()->back()->with('success','job applied..');
   
  }


   public function jobDetail(string $id){
   
     $job = JobApplication::with('employer')->where('id','=',$id)->first();

     return view('seekers.job.details',compact('job'));
   }
   public function home(){
     $jobs = JobApplication::with('employer')->simplePaginate(10);
    //  dd($jobs);
       $jobCount = JobApplication::count();
       $seekerCount = JobSeeker::count();
       $employerCount = Employer::count();

      //  dd($jobs);
      //  dd($n);
        return view('test',compact('jobs','jobCount','seekerCount','employerCount'));
    }
   
    public function jobSubmit(string $id){
      $job = JobApplication::with('employer')->where('id','=',$id)->first();
      

      return view('single_job_page',compact('job'));
    }

   public function showEmployer(){
   $employers =Employer::with('jobs')->where('user_id','=',auth()->user()->id)->get();

    return view('employers.show_jobs',compact('employers'));
   }
    
    public function show(){
   $apply = AppliedJob::where('user_id','=',auth()->user()->id)->pluck('job_application_id');
  //  dd($apply);
    
   $jobs = JobApplication::with('employer')->whereIn('id',$apply)->simplePaginate(5);

  //  dd($jobs);
 
        return view('seekers.job_show',compact('jobs'));
    }
    public function delete(string $id){
    
      $job = JobApplication::where('id','=',$id)->first();
      JobApplication::destroy($job->id);
      return redirect()->back()->with('success','job deleted successfully');
    }
   
}
