<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //    echo "this is role check middleware";
        // User::Auth()
        
        // $user = Auth::user()->first();
        // dd($user);

         

       
        if(Auth::user() && auth()->user()->role == 'admin') {
            session()->flash('success', 'Welcome to dashboard');
            return $next($request);
        }
        

        else if(Auth::user()  && auth()->user()->role == "job_seeker"){
            session()->flash('success', 'Welcome to job_seeker dashboard');
            return $next($request);
            // return redirect('/job_seeker/dashboard');
        }
         else if(Auth::user() && auth()->user()->role == "employer"){
            session()->flash('success', 'Welcome to employer dashboard');

            return $next($request);
            // return redirect('/employer/dashboard');
        }

        abort(403);
        // return $next($request);
    }
}
