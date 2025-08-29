<?php



namespace App\Http\Controllers;

use App\Mail\welcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function sendMail($email){
        $to='vy333670@gmail.com';
        $m='application applied successfully';
        $subject = 'welcome to Job Portal';
       Mail::to($to)->send(new welcomeMail($m,$subject));
    }
    //
}
