<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmployerController;
// use App\Http\Controllers\JobController;

use App\Http\Controllers\User;
use App\Http\Controllers\JobController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\JobSeekerController;

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleCheck;
use App\Models\AppliedJob;
use App\Models\Employer;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//employer group route

Route::prefix('/employer')->group(function(){
    Route::get('/dashboard',function (){
        return view(view: 'employers.dashboard');
    })->middleware(RoleCheck::class);
    Route::get('/create/job',function (){
        return view(view: 'employers.post_job');
    });
    Route::post('/create/job',[EmployerController::class,'createJob'])->name('upload.job');
    Route::get('/profile',[EmployerController::class,'profile']);
    Route::post('/profile/updates',[EmployerController::class,'profileUpdate']);
    Route::get('/jobs/show',[JobController::class,'showEmployer']);
    Route::get('/delete/job/{id}',[JobController::class,'delete']);
    Route::get('/update/job/{id}',[EmployerController::class,'updateJob']);
    Route::post('update/job/{id}',[EmployerController::class,'jobUpdate']);
    Route::post('/upload/details',[EmployerController::class,'uploadDetails']);
    Route::get('upload',function(){
        return view('employers.upload_details');
    });
})->middleware('auth');
            /* EMployer Group Route End */

//jobSeeker group route

Route::prefix('/job_seeker')->group(function(){
    Route::get('dashboard',function (){
    return view(view: 'seekers.dashboard');
  
    })->middleware([RoleCheck::class]);
    Route::get('/upload/details',function (){
        return view(view: 'seekers.upload_details');
    });
    Route::post('/upload/details',[JobSeekerController::class,'upload'])->name('upload.job_seeker');
    Route::get('/update/details',function (){
        return view(view: 'seekers.update');
    });
    Route::get('/jobs/show',function (){
        return view(view: 'seekers.job_show');
    });
   Route::post('/apply/job/{id}',[JobController::class,'applyJob']);
    Route::get('/edit',[JobSeekerController::class,'edit']);
    Route::post('/update',[JobSeekerController::class,'update'])->name('update.resume');
    Route::get('/profile',[JobSeekerController::class,'seekerProfile']);
    Route::post('/profile/update',[AuthController::class,'updateProfile']);
    Route::get('/show/job',[JobController::class,'show']);

    Route::get('/job/Details/{id}',[JobController::class,'jobDetail']);


})->middleware('auth');
                        //jobSeeker group route end

                    //user group route start

Route::prefix('/user')->group(function(){
    Route::get('/login',function (){
        return view(view: 'auth.login');
    })->middleware('guest');

    Route::get('/register',function (){
        return view(view: 'auth.register_candidate');
    })->name('register.candidate')->middleware('guest');

    Route::post('/login',[AuthController::class,'login']);
    Route::post('/register',[RegisterController::class,'registerUser']);
});
//user group route end
Route::get('/home',[JobController::class,'home']);

Route::get('/app', function () {
    return view('layouts.app');
});
Route::get('/register/u',function (){
    return view(view: 'auth.register');
})->name('register.employer');

Route::get('/admin',function (){
    return view(view: 'layouts.dashboard');
})->middleware(RoleCheck::class);
Route::get('/job-seeker/logout',[JobSeekerController::class,'logout']);
Route::post('/update/password',[AuthController::class,'updatePassword']);
Route::get('/test',function (){
    return view(view: 'test');
});
Route::get('/page/{id}',[JobController::class,'jobSubmit']);

  Route::get('/single/page',function (){
        return view(view: 'single_job_page');
    });
    Route::get('/send-mail',[EmailController::class,'sendMail']);