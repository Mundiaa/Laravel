<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->onlyInput('email');
        }
        // Track login interaction
        $user->interactions()->create([
            'interaction_type' => 'login',
            'interaction_details' => 'User logged in',
            'page_url' => url()->previous(),
        ]);

        Auth::login($user);
        session()->regenerate();
        session()->regenerate();

        return redirect('/dashboard')->with('success', 'Logged in successfully!');
    }

    /**
     * Show registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
            'fullname' => 'required|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'email' => $request->email,
            'fullname' => $request->fullname,
            'password' => Hash::make($request->password),
        ]);

        // Send verification email
        $this->sendVerificationEmail($user->email, $user->fullname);

        return redirect('/')->with('success', 'Registration successful! Please check your email to verify your account.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset email
     */
    public function sendResetEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        // Generate reset token
        $resetToken = \Illuminate\Support\Str::random(64);

        // Store token in cache for 1 hour
        cache()->put("password_reset_{$resetToken}", $user->id, now()->addHour());

        // Send reset email
        $resetLink = route('password.reset', ['token' => $resetToken]);
        $this->sendPasswordResetEmail($user->email, $user->fullname, $resetLink);

        return back()->with('success', 'Password reset link sent to your email.');
    }

    /**
     * Show reset password form
     */
    public function showResetPassword($token)
    {
        if (!cache()->has("password_reset_{$token}")) {
            return redirect('/')->withErrors(['token' => 'Invalid or expired token.']);
        }

        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle password reset
     */
    public function resetPassword(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $userId = cache()->get("password_reset_{$token}");
        if (!$userId) {
            return back()->withErrors(['token' => 'Invalid or expired token.']);
        }

        $user = User::find($userId);
        if (!$user) {
            return back()->withErrors(['token' => 'User not found.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        cache()->forget("password_reset_{$token}");

        return redirect('/')->with('success', 'Password reset successfully!');
    }

    /**
     * Send verification email using PHPMailer
     */
    private function sendVerificationEmail($email, $fullname)
    {
        try {
            $config = config('iap');
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = $config['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['smtp_user'];
            $mail->Password = $config['smtp_pass'];
            $mail->SMTPSecure = $config['smtp_secure'];
            $mail->Port = $config['smtp_port'];

            $mail->setFrom(config('mail.from.address'), config('app.name'));
            $mail->addAddress($email, $fullname);
            $mail->Subject = 'Welcome to ' . config('app.name');
            $mail->Body = "Dear $fullname,\n\nWelcome to " . config('app.name') . "!\n\nYour account has been created successfully.";
            $mail->isHTML(false);

            $mail->send();
        } catch (Exception $e) {
            Log::error('Email send failed: ' . $mail->ErrorInfo);
        }
    }

    /**
     * Send password reset email
     */
    private function sendPasswordResetEmail($email, $fullname, $resetLink)
    {
        try {
            $config = config('iap');
            $mail = new PHPMailer(true);

            $mail->isSMTP();
            $mail->Host = $config['smtp_host'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['smtp_user'];
            $mail->Password = $config['smtp_pass'];
            $mail->SMTPSecure = $config['smtp_secure'];
            $mail->Port = $config['smtp_port'];

            $mail->setFrom(config('mail.from.address'), config('app.name'));
            $mail->addAddress($email, $fullname);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "Dear $fullname,\n\nClick the link below to reset your password:\n\n$resetLink";
            $mail->isHTML(false);

            $mail->send();
        } catch (Exception $e) {
            Log::error('Email send failed: ' . $mail->ErrorInfo);
        }
    }
}
?>
