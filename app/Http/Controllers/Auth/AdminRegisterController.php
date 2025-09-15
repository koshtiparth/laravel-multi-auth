<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRegisterRequest;
use App\Models\User;
use App\Models\VerificationCode;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AdminRegisterController extends Controller
{
    public function show()
    {
        return view('auth.register_admin');
    }

    public function store(AdminRegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'admin';
        $user = User::create($data);

        // generate code
        $code = rand(100000, 999999);
        VerificationCode::create([
            'user_id' => $user->id,
            'code' => (string)$code,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        // send mail
        Mail::to($user->email)->send(new VerificationCodeMail($code));

        session(['verification_user_id' => $user->id]);

        return redirect()->route('verification.notice')->with('success','Admin registered. Please check database table(verification_codes) or storage/logs/laravel.log file for verification code.');
    }
}
