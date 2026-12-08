<x-guest-layout>
    <div class="auth-heading"><span class="auth-kicker">AKUN RAILTRACK</span><h2>Masuk ke akun</h2><p>Masukkan email dan kata sandi yang sudah terdaftar.</p></div>
    <x-auth-session-status class="auth-status" :status="session('status')" />
    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="auth-field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@perusahaan.co.id"><x-input-error :messages="$errors->get('email')" class="auth-error" /></div>
        <div class="auth-field"><div class="auth-label-row"><label for="password">Kata sandi</label>@if(Route::has('password.request'))<a href="{{ route('password.request') }}">Lupa kata sandi?</a>@endif</div><input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"><x-input-error :messages="$errors->get('password')" class="auth-error" /></div>
        <label class="auth-remember"><input type="checkbox" name="remember" value="1"><span>Ingat saya di perangkat ini</span></label>
        <button type="submit" class="auth-submit">Masuk <span>→</span></button>
    </form>
    <p class="auth-switch">Belum memiliki akun? <a href="{{ route('register') }}">Buat akun</a></p>
</x-guest-layout>
