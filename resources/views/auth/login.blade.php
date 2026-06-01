<x-guest-layout title="Sign In">

    <div style="margin-bottom:24px;">
        <h2 style="font-size:20px;font-weight:700;color:#1a1a1a;margin:0;">Sign in</h2>
        <p style="font-size:13px;color:#b4b4b4;margin:4px 0 0 0;">Enter your credentials to continue</p>
    </div>

    @if ($errors->any())
    <div style="margin-bottom:16px;padding:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;">
        @foreach ($errors->all() as $error)
            <p style="font-size:13px;color:#dc2626;margin:0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}" style="display:flex;flex-direction:column;gap:16px;">
        @csrf

        <div>
            <label for="email" style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="input-field" placeholder="you@example.com">
        </div>

        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <label for="password" style="font-size:11px;font-weight:600;color:#636363;text-transform:uppercase;letter-spacing:0.06em;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:12px;color:#8a8a8a;text-decoration:none;">Forgot?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" required class="input-field" placeholder="••••••••">
        </div>

        <div style="display:flex;align-items:center;gap:8px;">
            <input id="remember_me" type="checkbox" name="remember"
                style="width:16px;height:16px;accent-color:#1a1a1a;cursor:pointer;">
            <label for="remember_me" style="font-size:13px;color:#636363;cursor:pointer;">Remember me</label>
        </div>

        <button type="submit" class="btn-primary">Sign in →</button>
    </form>

    @if (Route::has('register'))
    <p style="text-align:center;font-size:13px;color:#b4b4b4;margin-top:24px;margin-bottom:0;">
        Don't have an account?
        <a href="{{ route('register') }}" style="color:#1a1a1a;font-weight:600;text-decoration:none;">Create one</a>
    </p>
    @endif

</x-guest-layout>
