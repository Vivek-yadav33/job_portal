<?php

namespace App\Http\Controllers;
use App\Models\Employer;
use App\Models\User;

use App\Models\JobApplication;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
   


    public function jobUpdate(Request $request ,string $id){
         $request->validate([
            'requirement'=>'required|min:1',
            'salary'=>'required',
            'deadline' =>'required',
            'title' =>'required',
            'address'=>'required',
            'status' =>'required',
            'experience'=>'required',
            'job_type'=>'required',
            'about'=>'required|min:10',
        ]);

        $job = JobApplication::where('id','=',$id)->first();
    
        $job->update([
            'title'=>$request->title,
            'location'=>$request->address,
            'description'=>$request->about,
            'job_type'=>$request->job_type,
            'status'=>$request->status,
            'experience_level'=>$request->experience,
            'application_deadline'=>$request->deadline,
            'requirements'=>$request->requirement,
            'salary'=>$request->salary,
        ]);
        return redirect()->back()->with('success','job update successful..');
    }
    public function profile(){
          
        // dd(Auth::user()->id);
        $employer = Employer::where('user_id','=',Auth::user()->id)->first();
        $user = User::where('id','=',Auth::user()->id)->first();


        return view('employers.profile',compact('user','employer'));
        // dd($data2->email);

    
    }
    public function createJob(Request $request){

         $request->validate([
            'requirement'=>'required|min:1',
            'salary'=>'required',
            'deadline' =>'required',
            'title' =>'required',
            'address'=>'required',
            'status' =>'required',
            'experience'=>'required',
            'job_type'=>'required',
            'job_description'=>'required|min:10',

        ]);
      
        $user=auth()->user();
          //employers table data store
     
        $emp = Employer::where('user_id','=',$user->id)->first();

        JobApplication::create([

            'title'=>$request->title,
            'salary' => $request->salary,
            'requirements' =>$request->requirement,
            'description' =>$request->job_description,
            'location' => $request->address,
            'application_deadline' => $request->deadline,
            'experience_level' => $request->experience,
            'job_type' => $request->job_type,
            'status' => $request->status,
            'employer_id'=>$emp->id

        ]);
        return redirect('/employer/dashboard')->with('success','job post successfully');
        
    }
    public function uploadDetails(Request $request){
        // $request->validate([
            
        //     'about'=>'required|min:10',
        //     'company_name'=>'required',
        //     'website'=>'required',
        //     'industry'=>'required',
        //     'logo'=>'required',
        //     'email' =>'required|email',
        //     'location' =>'required',
        // ]);

               $imageName = null;
      if ($request->hasFile('logo')) {
                $imageExtension = $request->logo->getClientOriginalExtension();
                $imageName = time() . "." . $imageExtension;
                $imageName =  $request->file('logo')->store('images','public');
               
        }
          $employer = Employer::create([
             'user_id'=>Auth::user()->id,
            'company_name'=>$request->company_name,
            'company_logo' => $imageName,
            'website' =>$request->website,
            'industry' =>$request->industry,
            'location' => $request->location,
            'description' => $request->about,
            'email' => $request->Email

        ]);
        dd('detail');

    }

    public function deleteJob($id){
        $data = Employer::find($id);
        $data->delete();
        session()->flash('success','job deleted successfully');
        return redirect('/employer/dashboard');


    }
    public function updateJob(string $id){
        $job = JobApplication::with('employer')->where('id','=',$id)->first();
        // dd($job);
        return view('employers.job_update   ',compact('job'));
    }

    public function profileUpdate(Request $request){

        // dd($request->all());
        // $request->validate([
        //     'name'=>'required',

        //     'user_email'=>'required|email',

        //     'company_name'=>'required',
           

        //     'website'=>'required',
        //     'industry'=>'required',
        //     'location'=>'required',
        //     'description'=>'required',
        //     'email'=>'required',
        //     'about'=>'required',

        // ]);
//  dd('work');

        // return redirect('/employer/dashboard');


        $user = User::where('id','=',auth()->user()->id)->first();
        // dd($user->profile_image_path);
        $employer = Employer::where('user_id','=',auth()->user()->id);
      
    $imageName = null;
    if($user->profile_image_path !=$request->image && $request !=null){
          if ($request->hasFile('image')) {
        // dd('enter');
                $imageExtension = $request->image->getClientOriginalExtension();
                $imageName = time() . "." . $imageExtension;
                $imageName =  $request->file('image')->store('images','public');
                unlink(public_path('storage/'.$user->profile_image_path));
             $user->profile_image_path=$imageName;
             $user->save();  
        }
    }
        $user->update([
            'name'=>$request->name,
            'email'=>$request->user_email,

        ]);
        $employer ->update([
            'website'=>$request->website,
            'location'=>$request->location,
            'industry'=>$request->industry,
            'email'=>$request->email,
            'company_name'=>$request->company_name,
            'description'=>$request->about,
        ]);
   
        session()->flash('success','update successfully');
        return redirect()->back();

    }

    public function logout(){
        Auth::logout();
        session()->flash('success','User logout successfully');
        return redirect('/user/login');
    }

}
