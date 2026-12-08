<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Profil akun
        </h2>
    </x-slot>

    <main class="account-content">
        <a class="account-back" href="{{ route('home') }}">← Kembali ke pelacakan</a>
        <div class="account-grid">
            <section class="account-card">@include('profile.partials.update-profile-information-form')</section>
            <section class="account-card">@include('profile.partials.update-password-form')</section>
            <section class="account-card account-danger-card">@include('profile.partials.delete-user-form')</section>
        </div>
    </main>
</x-app-layout>
