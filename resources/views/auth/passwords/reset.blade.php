@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="surface-card rounded-3xl border border-slate-200 bg-white p-8 shadow-lg">
            <h1 class="text-2xl font-bold text-slate-900">Reset Password</h1>
            <p class="mt-2 text-sm text-slate-600">Masukkan password baru Anda untuk mengaktifkan kembali akun.</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token ?? $request->route('token') }}">

                <div>
                    <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $request->email ?? $email ?? '') }}" required autofocus readonly aria-readonly="true" class="mt-2 w-full cursor-not-allowed rounded-3xl border border-slate-200 bg-slate-100 px-5 py-3 text-sm text-slate-900 shadow-sm outline-none" />
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="text-sm font-semibold text-slate-700">Password Baru</label>
                    <div class="relative mt-2" style="position:relative;width:100%;">
                        <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-3xl border border-slate-200 bg-slate-50 py-3 pl-5 pr-12 text-sm text-slate-900 shadow-sm outline-none transition duration-200 focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/20" />
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan password baru" aria-pressed="false" class="absolute inset-y-0 right-3 my-auto flex h-8 w-8 items-center justify-center rounded-full p-0 text-slate-500 transition hover:bg-slate-100 hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]" style="position:absolute;right:0.75rem;top:0;bottom:0;margin:auto 0;z-index:1;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;padding:0;">
                            <svg data-password-eye viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="block h-4 w-4">
                                <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg data-password-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="hidden h-4 w-4">
                                <path d="m3 3 18 18"></path>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                                <path d="M9.9 5.1A10.9 10.9 0 0 1 12 5c6 0 9.5 7 9.5 7a16.7 16.7 0 0 1-3.1 4.1"></path>
                                <path d="M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7a10 10 0 0 0 3.1-.5"></path>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                    <div class="relative mt-2" style="position:relative;width:100%;">
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-3xl border border-slate-200 bg-slate-50 py-3 pl-5 pr-12 text-sm text-slate-900 shadow-sm outline-none transition duration-200 focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/20" />
                        <button type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan konfirmasi password" aria-pressed="false" class="absolute inset-y-0 right-3 my-auto flex h-8 w-8 items-center justify-center rounded-full p-0 text-slate-500 transition hover:bg-slate-100 hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]" style="position:absolute;right:0.75rem;top:0;bottom:0;margin:auto 0;z-index:1;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;padding:0;">
                            <svg data-password-eye viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="block h-4 w-4">
                                <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            <svg data-password-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="hidden h-4 w-4">
                                <path d="m3 3 18 18"></path>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                                <path d="M9.9 5.1A10.9 10.9 0 0 1 12 5c6 0 9.5 7 9.5 7a16.7 16.7 0 0 1-3.1 4.1"></path>
                                <path d="M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.5 7 9.5 7a10 10 0 0 0 3.1-.5"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-2xl bg-[#5D4037] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#452a13]">Reset Password</button>
            </form>
        </div>
    </section>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((toggleButton) => {
            const passwordInput = document.getElementById(toggleButton.getAttribute('aria-controls'));
            const eyeIcon = toggleButton.querySelector('[data-password-eye]');
            const eyeOffIcon = toggleButton.querySelector('[data-password-eye-off]');

            if (!passwordInput || !eyeIcon || !eyeOffIcon) return;

            toggleButton.addEventListener('click', () => {
                const showPassword = passwordInput.type === 'password';
                passwordInput.type = showPassword ? 'text' : 'password';
                toggleButton.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
                toggleButton.setAttribute('aria-pressed', String(showPassword));
                eyeIcon.classList.toggle('hidden', showPassword);
                eyeOffIcon.classList.toggle('hidden', !showPassword);
            });
        });
    </script>
@endsection
