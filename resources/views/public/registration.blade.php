@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="surface-card overflow-hidden rounded-3xl border border-[#eadfd5] bg-white shadow-xl">
        <div class="bg-[#3E271A] px-6 py-8 text-white sm:px-10">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#E8C867]">Pendaftaran Anggota</span>
            <h1 class="mt-2 text-3xl font-extrabold">Bergabung dengan Pramuka USU</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/80">Isi data dengan benar dan gunakan email aktif. Admin akan meninjau pendaftaran sebelum akun dibuat.</p>
        </div>

        <form action="{{ route('registration.store') }}" method="POST" class="space-y-6 p-6 sm:p-10">
            @csrf

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-bold">Periksa kembali data pendaftaran:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="registration-name" class="text-sm font-semibold text-slate-700">Nama lengkap <span class="text-red-600">*</span></label>
                    <input id="registration-name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="registration-email" class="text-sm font-semibold text-slate-700">Email aktif <span class="text-red-600">*</span></label>
                    <input id="registration-email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                    <p class="mt-1 text-xs text-slate-500">Hasil persetujuan dan detail akun dikirim ke alamat ini.</p>
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="registration-email-confirmation" class="text-sm font-semibold text-slate-700">Ulangi email <span class="text-red-600">*</span></label>
                    <input id="registration-email-confirmation" name="email_confirmation" type="email" value="{{ old('email_confirmation') }}" required maxlength="255" autocomplete="email" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                    @error('email_confirmation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="registration-birth-place" class="text-sm font-semibold text-slate-700">Tempat lahir <span class="text-red-600">*</span></label>
                    <input id="registration-birth-place" name="birth_place" value="{{ old('birth_place') }}" required maxlength="255" autocomplete="address-level2" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                    @error('birth_place') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="registration-birth-date" class="text-sm font-semibold text-slate-700">Tanggal lahir <span class="text-red-600">*</span></label>
                    <div class="registration-date-field mt-2">
                        <input id="registration-birth-date" name="birth_date" type="date" value="{{ old('birth_date') }}" required max="{{ now()->toDateString() }}" autocomplete="bday" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-[#cdb9a8] focus:border-[#5D4037] focus:bg-white focus:ring-4 focus:ring-[#5D4037]/10" />
                    </div>
                    @error('birth_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="registration-phone" class="text-sm font-semibold text-slate-700">Nomor HP / WhatsApp <span class="text-red-600">*</span></label>
                    <input id="registration-phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="Contoh: 081234567890" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <fieldset>
                <legend class="text-sm font-semibold text-slate-700">Status pendidikan <span class="text-red-600">*</span></legend>
                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    @foreach ([
                        'usu_student' => 'Mahasiswa USU',
                        'other_student' => 'Mahasiswa kampus lain',
                        'non_student' => 'Bukan mahasiswa',
                    ] as $value => $label)
                        <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition has-[:checked]:border-[#5D4037] has-[:checked]:bg-[#F5F0E8] has-[:checked]:text-[#3E271A]">
                            <input type="radio" name="applicant_type" value="{{ $value }}" required @checked(old('applicant_type') === $value) class="h-4 w-4 accent-[#5D4037]" />
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @error('applicant_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </fieldset>

            <div id="other-college-field" @if (old('applicant_type') !== 'other_student') hidden @endif>
                <label for="registration-other-college" class="text-sm font-semibold text-slate-700">Nama perguruan tinggi <span class="text-red-600">*</span></label>
                <input id="registration-other-college" name="other_college" value="{{ old('other_college') }}" maxlength="255" class="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-[#5D4037] focus:bg-white focus:ring-2 focus:ring-[#5D4037]/15" />
                @error('other_college') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-[#3E271A] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#2B1B10]">Kirim Pendaftaran</button>
            </div>
        </form>
    </div>
</section>

@if ($wasSubmitted)
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/55 p-4" role="presentation" data-registration-success-overlay>
        <section class="w-full max-w-lg rounded-3xl bg-white p-7 shadow-2xl sm:p-9" role="dialog" aria-modal="true" aria-labelledby="registration-success-title">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-2xl font-bold text-emerald-700" aria-hidden="true">✓</div>
            <h2 id="registration-success-title" class="mt-4 text-center text-2xl font-extrabold text-[#3E271A]">Pendaftaran berhasil dikirim</h2>
            <p class="mt-3 text-center text-sm leading-6 text-slate-600">{{ $successMessage }}</p>
            <div class="mt-5 rounded-2xl border border-[#eadfd5] bg-[#FAF7F2] p-4 text-sm text-slate-700">
                <p class="font-bold text-[#3E271A]">Kontak admin pendaftaran</p>
                <p class="mt-1">{{ $adminName }}</p>
                <a href="mailto:{{ $adminEmail }}" class="mt-1 inline-block font-semibold text-[#5D4037] hover:underline">{{ $adminEmail }}</a>
                @if (filled($adminPhone))
                    @php($adminPhoneDigits = preg_replace('/\D+/', '', $adminPhone))
                    <a href="tel:{{ $adminPhoneDigits }}" class="mt-1 inline-block text-[#5D4037] hover:underline">{{ $adminPhone }}</a>
                @endif
            </div>
            <button type="button" data-registration-success-close class="mt-6 w-full rounded-2xl bg-[#3E271A] px-5 py-3 text-sm font-bold text-white hover:bg-[#2B1B10]">Tutup</button>
        </section>
    </div>
    <script>
        document.querySelector('[data-registration-success-close]')?.addEventListener('click', () => {
            document.querySelector('[data-registration-success-overlay]')?.remove();
        });
    </script>
@endif

<script>
    (() => {
        const otherCollege = document.querySelector('#other-college-field');
        const collegeInput = document.querySelector('#registration-other-college');

        const updateCollegeField = () => {
            const isOtherStudent = document.querySelector('input[name="applicant_type"]:checked')?.value === 'other_student';
            otherCollege.hidden = !isOtherStudent;
            collegeInput.required = isOtherStudent;
        };

        document.querySelectorAll('input[name="applicant_type"]').forEach((input) => {
            input.addEventListener('change', updateCollegeField);
        });
        updateCollegeField();
    })();
</script>
@endsection

@push('styles')
<style>
    .registration-date-field input[type="date"] {
        min-height: 3rem;
        color-scheme: light;
        accent-color: #3E271A;
    }
    .registration-date-field input[type="date"]::-webkit-calendar-picker-indicator {
        width: 1.15rem;
        height: 1.15rem;
        margin-left: .5rem;
        cursor: pointer;
        opacity: .72;
        filter: sepia(.35) saturate(1.25) hue-rotate(345deg);
    }
    .registration-date-field input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
</style>
@endpush
