<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', [
            'googleEnabled' => filled(config('services.google.client_id')) && filled(config('services.google.client_secret')),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = (string) config('services.google.client_id');
        if ($clientId === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Google Sign-In is not configured.',
            ]);
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $redirectUri = config('services.google.redirect') ?: route('auth.google.callback');

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $state = (string) $request->query('state', '');

        if ($expectedState === '' || !hash_equals($expectedState, $state)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google sign-in session expired. Please try again.',
            ]);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google sign-in was cancelled or denied.',
            ]);
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->withErrors([
                'email' => 'Missing Google authorization code.',
            ]);
        }

        $redirectUri = config('services.google.redirect') ?: route('auth.google.callback');

        $tokenResponse = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $redirectUri,
        ]);

        if (!$tokenResponse->successful() || !$tokenResponse->json('access_token')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Could not verify Google sign-in token. Check Authorized Redirect URI in Google Cloud Console.',
            ]);
        }

        $profileResponse = Http::withToken($tokenResponse->json('access_token'))
            ->timeout(10)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (!$profileResponse->successful()) {
            return redirect()->route('login')->withErrors([
                'email' => 'Could not fetch Google user profile.',
            ]);
        }

        $profile = $profileResponse->json();
        $email = strtolower(trim((string) ($profile['email'] ?? '')));
        $googleId = (string) ($profile['sub'] ?? '');
        $name = (string) ($profile['name'] ?? $email);
        $avatar = $profile['picture'] ?? null;
        $emailVerified = (bool) ($profile['email_verified'] ?? false);

        if ($email === '' || !$emailVerified) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your Google account email must be verified.',
            ]);
        }

        $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

        if (!$user) {
            $allowedEmails = config('services.google.allowed_emails', []);
            $isCompanyDomain = str_ends_with($email, '@likhatechnologies.online');

            if (!in_array($email, $allowedEmails, true) && !$isCompanyDomain) {
                return redirect()->route('login')->withErrors([
                    'email' => "Google account ({$email}) is not authorized for Likha Hub Admin. Add it to GOOGLE_ALLOWED_EMAILS or create a user first.",
                ]);
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleId ?: null,
                'avatar' => $avatar,
                'password' => Hash::make(Str::random(32)),
            ]);
        } else {
            $user->update([
                'google_id' => $googleId ?: $user->google_id,
                'avatar' => $avatar ?: $user->avatar,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
