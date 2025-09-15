<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VerificationCode;
use App\Models\User;
use Carbon\Carbon;

class VerifyController extends Controller
{
    public function show()
    {
        $userId = session('verification_user_id');
        return view('auth.verify', compact('userId'));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Invalid email']);
        }

        $vc = VerificationCode::where('user_id', $user->id)
            ->where('code', $request->code)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (! $vc) {
            return back()->withErrors(['code' => 'Invalid or expired code']);
        }

        // Mark user verified
        $user->email_verified_at = Carbon::now();
        $user->save();

        // remove codes for this user
        VerificationCode::where('user_id', $user->id)->delete();

        return redirect()->route('login')->with('success','Email verified.');
    }

    public function resend(Request $request)
    {
        $request->validate(['resend_email'=>'required|email']);

        $user = User::where('email', $request->resend_email)->first();
        if (!$user) {
            return back()->withErrors(['resend_email'=>'Unknown email']);
        }

        // Delete old codes for this user
        VerificationCode::where('user_id', $user->id)->delete();

        // Generate new code
        $code = rand(100000, 999999);

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => (string)$code,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // Send new code
        \Illuminate\Support\Facades\Mail::to($user->email)
            ->send(new \App\Mail\VerificationCodeMail($code));

        return back()->with('success','A new verification code has been sent. Please check database table(verification_codes) or storage/logs/laravel.log file for verification code.');
    }
}
