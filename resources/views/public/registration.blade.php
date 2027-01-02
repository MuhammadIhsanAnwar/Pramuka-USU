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
                    <div class="registration-date-field mt-2" data-registration-calendar data-max-date="{{ now()->toDateString() }}">
                        <input id="registration-birth-date-display" type="text" inputmode="none" readonly aria-haspopup="dialog" aria-expanded="false" autocomplete="bday" value="{{ old('birth_date') ? \Illuminate\Support\Carbon::parse(old('birth_date'))->format('d/m/Y') : '' }}" placeholder="Pilih tanggal lahir" class="registration-date-input w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition hover:border-[#cdb9a8] focus:border-[#5D4037] focus:bg-white focus:ring-4 focus:ring-[#5D4037]/10" />
                        <input id="registration-birth-date" name="birth_date" type="hidden" value="{{ old('birth_date') }}" required />
                        <div class="registration-calendar" data-calendar-popover hidden role="dialog" aria-label="Pilih tanggal lahir">
                            <div class="registration-calendar__header">
                                <button type="button" data-calendar-prev aria-label="Bulan sebelumnya">‹</button>
                                <button type="button" data-calendar-month aria-label="Pilih bulan dan tahun"></button>
                                <button type="button" data-calendar-next aria-label="Bulan berikutnya">›</button>
                            </div>
                            <div class="registration-calendar__weekdays" aria-hidden="true"><span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span></div>
                            <div class="registration-calendar__days" data-calendar-days></div>
                            <div class="registration-calendar__footer">
                                <button type="button" data-calendar-clear>Hapus</button>
                                <button type="button" data-calendar-today>Hari ini</button>
                            </div>
                        </div>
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
                @if (filled($adminEmail))
                    <a href="mailto:{{ $adminEmail }}" class="mt-1 inline-block font-semibold text-[#5D4037] hover:underline">{{ $adminEmail }}</a>
                @endif
                @if (filled($adminPhone))
                    @php($adminPhoneDigits = preg_replace('/\D+/', '', $adminPhone))
                    @if (str_starts_with($adminPhoneDigits, '0'))
                        @php($adminPhoneDigits = '62'.substr($adminPhoneDigits, 1))
                    @endif
                    <p class="mt-1">{{ $adminPhone }}</p>
                @endif
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @if (filled($adminEmail))
                    <a href="mailto:{{ $adminEmail }}?subject={{ rawurlencode('Pertanyaan pendaftaran Pramuka USU') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-2xl border border-[#5D4037] px-4 py-3 text-sm font-bold text-[#5D4037] transition hover:bg-[#F5F0E8]">
                        <span aria-hidden="true">✉</span> Hubungi lewat email
                    </a>
                @endif
                @if (filled($adminPhone) && filled($adminPhoneDigits))
                    <a href="https://wa.me/{{ $adminPhoneDigits }}?text={{ rawurlencode('Halo Admin Pendaftaran Pramuka USU, saya ingin bertanya tentang pendaftaran.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-2xl bg-[#3E271A] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#2B1B10]">
                        <span aria-hidden="true">◉</span> Hubungi lewat WhatsApp
                    </a>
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
        const root = document.querySelector('[data-registration-calendar]');
        if (!root) return;

        const display = root.querySelector('.registration-date-input');
        const valueInput = root.querySelector('#registration-birth-date');
        const popover = root.querySelector('[data-calendar-popover]');
        const monthButton = root.querySelector('[data-calendar-month]');
        const days = root.querySelector('[data-calendar-days]');
        const maxDate = new Date(`${root.dataset.maxDate}T00:00:00`);
        const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        let selected = valueInput.value ? new Date(`${valueInput.value}T00:00:00`) : null;
        let shown = selected ? new Date(selected.getFullYear(), selected.getMonth(), 1) : new Date(maxDate.getFullYear(), maxDate.getMonth(), 1);

        const iso = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        const format = (date) => `${String(date.getDate()).padStart(2, '0')}/${String(date.getMonth() + 1).padStart(2, '0')}/${date.getFullYear()}`;
        const render = () => {
            monthButton.textContent = `${monthNames[shown.getMonth()]} ${shown.getFullYear()}`;
            days.replaceChildren();
            const first = new Date(shown.getFullYear(), shown.getMonth(), 1);
            const start = new Date(shown.getFullYear(), shown.getMonth(), 1 - first.getDay());
            for (let i = 0; i < 42; i++) {
                const date = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = String(date.getDate());
                button.setAttribute('aria-label', format(date));
                button.className = 'registration-calendar__day';
                if (date.getMonth() !== shown.getMonth()) button.classList.add('is-outside');
                if (selected && iso(date) === iso(selected)) button.classList.add('is-selected');
                if (iso(date) === iso(maxDate)) button.classList.add('is-today');
                if (date > maxDate) button.disabled = true;
                button.addEventListener('click', () => {
                    selected = date;
                    valueInput.value = iso(date);
                    display.value = format(date);
                    valueInput.dispatchEvent(new Event('change', { bubbles: true }));
                    close();
                });
                days.append(button);
            }
        };
        const open = () => {
            popover.hidden = false;
            display.setAttribute('aria-expanded', 'true');
            render();
        };
        const close = () => {
            popover.hidden = true;
            display.setAttribute('aria-expanded', 'false');
        };

        display.addEventListener('click', () => popover.hidden ? open() : close());
        display.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); open(); }
            if (event.key === 'Escape') close();
        });
        root.querySelector('[data-calendar-prev]').addEventListener('click', () => { shown = new Date(shown.getFullYear(), shown.getMonth() - 1, 1); render(); });
        root.querySelector('[data-calendar-next]').addEventListener('click', () => { shown = new Date(shown.getFullYear(), shown.getMonth() + 1, 1); render(); });
        monthButton.title = 'Gunakan panah untuk berpindah bulan';
        root.querySelector('[data-calendar-clear]').addEventListener('click', () => {
            selected = null;
            valueInput.value = '';
            display.value = '';
            close();
        });
        root.querySelector('[data-calendar-today]').addEventListener('click', () => {
            selected = new Date(maxDate);
            valueInput.value = iso(selected);
            display.value = format(selected);
            close();
        });
        document.addEventListener('click', (event) => { if (!root.contains(event.target)) close(); });
        document.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(); });
        if (selected) display.value = format(selected);
    })();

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
    .registration-date-field { position: relative; }
    .registration-date-input { cursor: pointer; }
    .registration-date-field::after { position:absolute; top:50%; right:16px; width:17px; height:17px; transform:translateY(-50%); color:#5d4037; content:'▦'; font-size:18px; line-height:1; pointer-events:none; }
    .registration-calendar { position:absolute; z-index:40; top:calc(100% + 8px); left:0; width:min(320px, calc(100vw - 48px)); padding:14px; border:1px solid #e9dfd6; border-radius:18px; background:#fff; box-shadow:0 18px 45px rgba(47,29,19,.18), 0 3px 10px rgba(47,29,19,.08); }
    .registration-calendar[hidden] { display:none; }
    .registration-calendar__header { display:grid; grid-template-columns:40px 1fr 40px; align-items:center; gap:6px; padding-bottom:12px; border-bottom:1px solid #f0e9e2; }
    .registration-calendar__header button { display:grid; min-height:36px; place-items:center; border:0; border-radius:11px; background:transparent; color:#3e271a; cursor:pointer; }
    .registration-calendar__header button:hover { background:#f7f1e9; }
    .registration-calendar__header [data-calendar-month] { font-size:14px; font-weight:750; }
    .registration-calendar__header [data-calendar-prev], .registration-calendar__header [data-calendar-next] { background:#f8f4ef; font-size:24px; line-height:1; }
    .registration-calendar__weekdays, .registration-calendar__days { display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:3px; }
    .registration-calendar__weekdays { padding:12px 0 7px; color:#8a715f; font-size:11px; font-weight:700; text-align:center; }
    .registration-calendar__days { row-gap:4px; }
    .registration-calendar__day { display:grid; aspect-ratio:1; place-items:center; border:0; border-radius:10px; background:transparent; color:#334155; font-size:12px; cursor:pointer; transition:background .15s ease,color .15s ease; }
    .registration-calendar__day:hover:not(:disabled) { background:#f3ebe2; color:#3e271a; }
    .registration-calendar__day.is-outside { color:#b6aaa0; }
    .registration-calendar__day.is-today { box-shadow:inset 0 0 0 1px #c9a227; font-weight:700; }
    .registration-calendar__day.is-selected { background:#3e271a; color:#fff; font-weight:750; }
    .registration-calendar__day:disabled { color:#d4d4d8; cursor:not-allowed; }
    .registration-calendar__footer { display:flex; justify-content:space-between; margin-top:11px; padding-top:10px; border-top:1px solid #f0e9e2; }
    .registration-calendar__footer button { padding:7px 10px; border:0; border-radius:9px; background:transparent; color:#5d4037; font-size:12px; font-weight:700; cursor:pointer; }
    .registration-calendar__footer button:hover { background:#f7f1e9; }
    @media (max-width:480px) { .registration-calendar { width:min(300px, calc(100vw - 40px)); } }
</style>
@endpush
