<x-guest-layout>
    <div class="auth-heading"><span class="auth-kicker">AKSES RAILTRACK</span><h2>Buat akun</h2><p>Daftarkan akun untuk mengakses area RailTrack.</p></div>
    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf
        <div class="auth-field"><label for="name">Nama</label><input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama lengkap"><x-input-error :messages="$errors->get('name')" class="auth-error" /></div>
        <div class="auth-field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@perusahaan.co.id"><x-input-error :messages="$errors->get('email')" class="auth-error" /></div>
        <div class="auth-field"><label for="password">Kata sandi</label><input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"><x-input-error :messages="$errors->get('password')" class="auth-error" /></div>
        <div class="auth-field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi"><x-input-error :messages="$errors->get('password_confirmation')" class="auth-error" /></div>
        <button type="submit" class="auth-submit">Buat akun <span>→</span></button>
    </form>
    <p class="auth-switch">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
</x-guest-layout>
