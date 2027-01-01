@extends('layouts.public')

@section('content')
    <section class="mx-auto max-w-xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="surface-card rounded-3xl border border-slate-200 bg-white p-8 shadow-lg">
            <div class="mb-6 flex flex-col items-center justify-center gap-2 text-center">
                <img src="{{ asset('storage/logo/Logo Pramuka USU.png') }}" alt="Pramuka USU" width="72" height="72" style="width:72px;height:auto;max-width:100%;object-fit:contain;" class="object-contain" />
                <img src="{{ asset('storage/logo/SIPRAUSU.png') }}" alt="SIPRAUSU" style="width:160px;height:auto;max-width:100%;object-fit:contain;margin:0 auto;" />
                <div class="text-xs text-slate-500">Sistem Informasi Pramuka Universitas Sumatera Utara</div>
            </div>

            <h1 class="text-2xl font-bold text-slate-900">Masuk</h1>
            <p class="mt-2 text-sm text-slate-600">Silakan masuk dengan email dan password akun Anda.</p>

            <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-6">
                @csrf

                @if (session('login_error'))
                    <div class="rounded-3xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 shadow-sm">
                        {{ session('login_error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-3xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm">
                        <div class="font-semibold">Login gagal</div>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="Email Anda" class="mt-2 w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm text-slate-900 shadow-sm outline-none transition duration-200 focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/20" />
                </div>

                <div>
                    <label for="password" class="text-sm font-semibold text-slate-700">Password</label>
                    <div class="relative mt-2" style="position:relative;width:100%;">
                        <input id="password" name="password" type="password" required placeholder="Masukkan password" class="w-full rounded-3xl border border-slate-200 bg-slate-50 px-5 py-3 pr-12 text-sm text-slate-900 shadow-sm outline-none transition duration-200 focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/20" />
                        <button type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan password" aria-pressed="false" class="absolute inset-y-0 right-3 my-auto flex h-8 w-8 items-center justify-center rounded-full p-0 text-slate-500 transition hover:bg-slate-100 hover:text-[#5D4037] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]" style="position:absolute;right:0.75rem;top:0;bottom:0;transform:none;margin:auto 0;z-index:1;width:2rem;height:2rem;display:flex;align-items:center;justify-content:center;padding:0;">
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

                <div class="flex items-center justify-between text-sm text-slate-600">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-[#5D4037] focus:ring-[#5D4037]" />
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-[#5D4037] hover:text-[#452a13]">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="w-full rounded-2xl bg-[#5D4037] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#452a13]">Masuk</button>
            </form>

            <div class="mt-6 rounded-2xl border border-[#eadfd5] bg-[#FAF7F2] p-5 text-center">
                <p class="font-bold text-[#3E271A]">Ingin Bergabung dengan Pramuka USU?</p>
                <p class="mt-1 text-sm text-slate-600">Isi formulir pendaftaran calon anggota.</p>
                <a href="{{ route('registration.create') }}" class="mt-4 inline-flex items-center justify-center rounded-2xl bg-[#3E271A] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#2B1B10]">Ayo lakukan pendaftaran</a>
            </div>
        </div>
    </section>

    <script>
        (() => {
            const passwordInput = document.querySelector('#password');
            const toggleButton = document.querySelector('[data-password-toggle]');

            if (!passwordInput || !toggleButton) {
                return;
            }

            toggleButton.addEventListener('click', () => {
                const isVisible = passwordInput.type === 'text';
                const showPassword = !isVisible;

                passwordInput.type = showPassword ? 'text' : 'password';
                toggleButton.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
                toggleButton.setAttribute('aria-pressed', String(showPassword));
                toggleButton.querySelector('[data-password-eye]').classList.toggle('hidden', showPassword);
                toggleButton.querySelector('[data-password-eye-off]').classList.toggle('hidden', !showPassword);
            });
        })();
    </script>
@endsection
