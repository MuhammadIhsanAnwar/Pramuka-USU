@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-4xl border border-slate-200 bg-white shadow-[0_30px_70px_rgba(15,23,42,0.08)] p-8 sm:p-10">
        <div class="grid gap-10 lg:grid-cols-[280px_auto] lg:items-start">
            <div class="space-y-5 rounded-[28px] border border-slate-200 bg-slate-50 p-6 text-center">
                    <div class="mx-auto flex h-40 w-28 items-center justify-center overflow-hidden rounded-[20px] bg-white shadow-sm sm:h-44 sm:w-32">
                        @if (filled($member->avatar_path))
                        <img src="{{ $member->avatar_url }}" alt="Foto {{ $member->name }}" class="h-full w-full object-cover" />
                        @else
                        <span class="text-4xl font-semibold text-slate-600">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div class="space-y-1">
                        <h1 class="text-2xl font-semibold text-slate-900">{{ $member->name }}</h1>
                        <p class="text-sm uppercase tracking-[0.18em] text-slate-500">{{ $member->satuan ?? 'Anggota' }}</p>
                    </div>

                    @if (filled($member->qr_code_url))
                    <div class="mt-6 rounded-4xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">QR Code Profil</p>
                        <div class="mx-auto mt-4 inline-flex h-24 w-24 items-center justify-center overflow-hidden rounded-3xl bg-slate-50 p-2">
                            <img src="{{ $member->qr_code_url }}" alt="QR Code profil {{ $member->name }}" loading="lazy" decoding="async" class="h-full w-full object-contain" />
                        </div>
                        <p class="mt-3 text-center text-sm text-slate-600">Scan atau simpan QR ini untuk membuka profil publik anggota kapan saja.</p>
                    </div>
                    @else
                    <div class="mt-6 rounded-4xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                        <p class="text-sm font-medium text-slate-700">QR Code belum tersedia.</p>
                        <p class="mt-2 text-xs text-slate-500">Silakan hubungi admin untuk mengaktifkan QR Code.</p>
                    </div>
                    @endif
                </div>

            <div class="space-y-8">
                <div class="mb-6 rounded-4xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-5 flex items-center justify-between gap-4">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Nomor Tanda Anggota</p>
                            <p class="mt-2 text-base font-semibold text-slate-900">{{ $member->nta ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Jabatan</p>
                            <p class="mt-2 text-base font-semibold text-slate-900">{{ $member->jabatan ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Satuan</p>
                            <p class="mt-2 text-base font-semibold text-slate-900">{{ $member->satuan ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Golongan</p>
                            <p class="mt-2 text-base font-semibold text-slate-900">{{ $member->golongan ?? '-' }}</p>
                        </div>

                        <div class="sm:col-span-2 rounded-3xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Tingkatan</p>
                            <p class="mt-2 text-base font-semibold text-slate-900">{{ $member->tingkatan ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                @php
                    $profileUrl = route('member.show', ['uuid' => $member->uuid]);
                @endphp
                <div class="rounded-4xl border border-slate-200 bg-slate-50 p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Tautan Profil</p>
                    <p class="mt-2 text-sm text-slate-700">Salin tautan ini untuk membagikan halaman profil anggota.</p>
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            data-copy-profile-url="{{ $profileUrl }}"
                            aria-describedby="profile-link-copy-status"
                            class="inline-flex items-center justify-center rounded-2xl bg-[#3E271A] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2e1d15] focus:outline-none focus:ring-2 focus:ring-[#C9A227] focus:ring-offset-2"
                        >
                            Salin Link Profil
                        </button>
                        <span id="profile-link-copy-status" role="status" aria-live="polite" class="text-sm text-slate-600"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const profileLinkCopyButton = document.querySelector('[data-copy-profile-url]');
    const profileLinkCopyStatus = document.getElementById('profile-link-copy-status');

    if (profileLinkCopyButton && profileLinkCopyStatus) {
        const copyWithFallback = (text) => {
            const temporaryInput = document.createElement('textarea');
            temporaryInput.value = text;
            temporaryInput.setAttribute('readonly', '');
            temporaryInput.style.position = 'fixed';
            temporaryInput.style.left = '-9999px';
            document.body.appendChild(temporaryInput);
            temporaryInput.select();
            temporaryInput.setSelectionRange(0, temporaryInput.value.length);
            const copied = document.execCommand('copy');
            temporaryInput.remove();

            if (!copied) {
                throw new Error('The browser did not allow copying the profile link.');
            }
        };

        profileLinkCopyButton.addEventListener('click', async () => {
            const profileUrl = profileLinkCopyButton.dataset.copyProfileUrl;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    try {
                        await navigator.clipboard.writeText(profileUrl);
                    } catch {
                        copyWithFallback(profileUrl);
                    }
                } else {
                    copyWithFallback(profileUrl);
                }

                profileLinkCopyStatus.textContent = 'Link profil berhasil disalin.';
            } catch (error) {
                profileLinkCopyStatus.textContent = 'Link profil tidak dapat disalin. Browser membatasi akses clipboard.';
                console.error('Unable to copy the member profile link.', error);
            }
        });
    }
</script>
@endsection