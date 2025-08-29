<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use App\Models\JobSeeker;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(Request $request)
    {
          $request->validate([
            'email'=>'required|email',
            'password' =>'required|min:8|max:15'
        ]);
        
        if(!Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
            throw ValidationException::withMessages([
            'email' => 'Your credentials does not match'
            ]);
        }
        $user = auth()->user();
  
        if($user->role == 'employer'){
        session()->flash('success','user logged in');

            return redirect('/employer/dashboard');
        }
         elseif($user->role == 'job_seeker'){
        session()->flash('success','user logged in');

            return redirect('/job_seeker/dashboard');
        }

      
        return redirect('/app');

    }
    public function updatePassword(Request $request){
        // dd($request->all());
        $request->validate([
            'current_password'=>'required|current_password',
            'password'=>'required|confirmed|min:8',

        ]);

        
        $user = User::where('id','=',Auth::user()->id)->first();
        $user->update([
            'password'=>$request->password
        ]);
        return redirect()->back();
    }
     public function updateProfile(Request $request){
        // dd(Auth::user());
        $request->validate([
            'email'=>'required|email',
            'name'=>'required|min:3',
            'phone_number'=>'required|min:10|max:13',
            'about'=>'required'
        ]);
        $seeker = JobSeeker::where('user_id','=',Auth::user()->id)->first();
        // dd($data->all());
        $user = User::where('id','=',Auth::user()->id)->first();
         $imageName = null;
// dd($user->profile_image_path != $request->image && $request->image !=null);
if($user->profile_image_path != $request->image && $request->image !=null){
           
// dd('f1');
     if ($request->hasFile('image')) {
        // dd('under');
         
                $imageExtension = $request->image->getClientOriginalExtension();
                $imageName = time() . "." . $imageExtension;
                $imageName =  $request->file('image')->store('images','public');
      
        unlink(public_path('storage/' . $user->profile_image_path));

                $user->profile_image_path =$imageName;
    $user->save();
     }
        }
        // dd('mot');
        $user->update([
            'email'=>$request->email,
            'name'=>$request->name
        ]);
        
        $seeker->update([
            'phone'=>$request->phone_number,
            'about_me'=>$request->about
        ]);
      
        session()->flash('success','update successfully');
        return redirect()->back();
    }
}
