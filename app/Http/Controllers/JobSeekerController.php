<?php
namespace App\Http\Controllers;

use App\Models\JobSeeker;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class JobSeekerController extends Controller
{
    //
       public function upload(Request $request){
       
       
        $user = Auth::user();
      
        $resume = null;
        
          if ($request->hasFile('cv')) {
            // dd('un');
                $resumeExtension = $request->cv->getClientOriginalExtension();
                $resume = time() . "." . $resumeExtension;
                $resume =  $request->file('cv')->store('resumes','public');
        }
        
        JobSeeker::create([
            'address'=>$request->address,
            'resume_file_path' => $resume,
            'education' =>$request->education,
            'phone' =>$request->phone_number,
            'user_id' => $user->id,
            'skills' => $request->skills,
            'experience' => $request->experience,
            'about_me' => $request->about_me
        ]);
        
         
        session()->flash('success','upload successfully');
        return redirect('/job_seeker/dashboard');
    }
    public function seekerProfile(){
        // dd(Auth::user()->id);
        $seeker = JobSeeker::where('user_id','=',Auth::user()->id)->first();
        $user = User::where('id','=',Auth::user()->id)->first();


        return view('seekers.profile',compact('user','seeker'));

    }
    public function edit(){

        $seeker = JobSeeker::where('user_id','=',auth()->user()->id)->first();
        return view('seekers.update',compact('seeker'));
    }

    public function update(Request $request ){
      
        $data = JobSeeker::where('user_id','=',auth()->user()->id)->first();
        
 $resume = null;

if($data->resume_file_path != $request->cv && $request->cv !=null){
           

     if ($request->hasFile('cv')) {
         
                $resumeExtension = $request->cv->getClientOriginalExtension();
                $resume = time() . "." . $resumeExtension;
                $resume =  $request->file('cv')->store('resumes','public');
      
        unlink(public_path('storage/' . $data->resume_file_path));

                $data->resume_file_path =$resume;
    $data->save();

        } 
}
//  dd('not come');

        $data->update([
            'phone'=>$request->phone_number,
            'education'=>$request->education,
            'skills'=>$request->skills,
            'address'=>$request->address,
            'about_me'=>$request->about,
            'experience'=>$request->experience
        ]);
        $data->save();
        session()->flash('success','data updated..');
        return redirect('/job_seeker/dashboard');
    }
   
     public function logout(){
        Auth::logout();
        session()->flash('success','User logout successfully');
        return redirect('/user/login');
    }
}
