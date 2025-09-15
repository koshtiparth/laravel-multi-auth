<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerRegisterRequest;
use App\Models\User;
use App\Models\VerificationCode;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CustomerRegisterController extends Controller
{
    public function show()
    {
        return view('auth.register_customer');
    }

    public function store(CustomerRegisterRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'customer';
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

        // store user id in session for convenience on verify page
        session(['verification_user_id' => $user->id]);

        return redirect()->route('verification.notice')->with('success','Registered successfully.  Please check database table(verification_codes) or storage/logs/laravel.log file for verification code.');
    }
}
