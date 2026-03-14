<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\ForgotMail;
use App\Mail\SendMail;
use Mail;
use Str;
use Hash;
use Auth;

class ResetPasswordController extends Controller
{
    public function email(){
        return view('admin.password.email');
    }
    public function reset(){
        return view('admin.password.reset');
    }

    public function forgot_send(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:users',
        ]);

        $token=Str::random(60);

        $usercheck = User::where('email', $request->email)->first();

        if (@$usercheck->email) {
            $password = mt_rand(100000, 999999);
            $usercheck->password = bcrypt($password);
            $usercheck->save();
            Mail::to($usercheck->email)->send(new SendMail($password));
            return redirect('/admin')->with('success', 'You password has been send successfully!!');
        } else {
            return back()->with('error', 'Email Id Invalid');
        }
    }

//     public function forgot_send(Request $request){

//     $user = User::where('email', $request->email)->first();

//     if (!$user) {
//         return response()->with('error', 'User not found');
//     }

//     $password = Str::random(8); // Generate a random password
//     $user->password = Hash::make($password); // Hash the password
//     $user->save();

//     Mail::to(Auth::user()->email)->send(new PasswordReset($user, $password)); // Send the email

//     return response()->with('success', 'Password sent successfully!!');
// }


}
