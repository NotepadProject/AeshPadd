<x-guest-layout title="Create Account">

    <div style="margin-bottom:24px;">
        <h2 style="font-size:20px;font-weight:700;color:#1a1a1a;margin:0;">Create account</h2>
        <p style="font-size:13px;color:#b4b4b4;margin:4px 0 0 0;">Start your journey with AeshPadd</p>
    </div>

    @if ($errors->any())
    <div style="margin-bottom:16px;padding:12px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px;">
        @foreach ($errors->all() as $error)
            <p style="font-size:13px;color:#dc2626;margin:0;">{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}" style="display:flex;flex-direction:column;gap:16px;">
        @csrf

        <div>
            <label for="name" style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="input-field" placeholder="Your name">
        </div>

        <div>
            <label for="email" style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="you@example.com">
        </div>

        <div>
            <label for="password" style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Password</label>
            <input id="password" type="password" name="password" required class="input-field" placeholder="At least 8 characters">
        </div>

        <div>
            <label for="password_confirmation" style="display:block;font-size:11px;font-weight:600;color:#636363;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.06em;">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="input-field" placeholder="Repeat your password">
        </div>

        <button type="submit" class="btn-primary">Create account →</button>
    </form>

    <p style="text-align:center;font-size:13px;color:#b4b4b4;margin-top:24px;margin-bottom:0;">
        Already have an account?
        <a href="{{ route('login') }}" style="color:#1a1a1a;font-weight:600;text-decoration:none;">Sign in</a>
    </p>

</x-guest-layout>
