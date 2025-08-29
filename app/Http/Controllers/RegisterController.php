<?php

namespace App\Http\Controllers;
use App\Models\User; 
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    //
     public function registerUser(Request $request){
       
        $request->validate([
            'name'=>'required|min:3',
            'email' => 'required|email',
            'password' => 'required|min:8|max:15',
            'role' =>'required',
            'image'=>'required'
        ]);
        // dd($request->all());

          $imageName = null;
      if ($request->hasFile('image')) {
                $imageExtension = $request->image->getClientOriginalExtension();
                $imageName = time() . "." . $imageExtension;
                $imageName =  $request->file('image')->store('images','public');
                // $data->profile_image_path = $imageName;
        }
   

        User::create([
            'name'=>$request->name,
            'email' => $request->email,
            'profile_image_path' =>$imageName,
            'password' =>$request->password,
            'role' => $request->role

        ]);
        
         
        session()->flash('success',' registered successfully');
        return redirect('/user/login');
    }
}
