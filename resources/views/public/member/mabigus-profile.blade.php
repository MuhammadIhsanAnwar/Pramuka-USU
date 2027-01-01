@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
    @php($profileUrl = route('mabigus.show', ['uuid' => $member->uuid]))
    <article class="mx-auto flex w-full max-w-md flex-col overflow-hidden rounded-3xl border border-[#5D4037]/10 bg-[#FFFEF8] shadow-[0_24px_80px_rgba(93,64,55,0.12)]">
        <div class="w-full overflow-hidden bg-[#F5F5DC]" style="aspect-ratio: 3 / 4;">
            @if (filled($member->photo_path))
                <img
                    src="{{ asset('storage/'.$member->photo_path) }}"
                    alt="Foto {{ $member->name }}"
                    class="h-full w-full object-cover object-top"
                    style="width: 100%; height: 100%; object-fit: cover; object-position: top;"
                >
            @else
                <div role="img" aria-label="Foto profil {{ $member->name }} belum tersedia" class="flex h-full w-full items-center justify-center text-[#5D4037]/40">
                    <svg aria-hidden="true" class="h-20 w-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10" />
                        <circle cx="12" cy="9" r="3" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.8 19a6.7 6.7 0 0 1 12.4 0" />
                    </svg>
                </div>
            @endif
        </div>

        <div class="flex flex-1 flex-col p-5 sm:p-6">
            <p class="min-h-8 text-xs font-semibold uppercase tracking-[0.12em] text-[#5D4037]">Majelis Pembimbing Gugus Depan dan LPK</p>
            <h1 class="mt-1 min-h-20 text-2xl font-bold text-slate-900">{{ $member->name }}</h1>

            <dl class="mt-4 grid gap-3 border-t border-[#5D4037]/10 pt-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-[#F5F5DC]/70 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Jabatan</dt>
                    <dd class="mt-2 font-semibold text-slate-900">{{ $member->jabatan ?: '-' }}</dd>
                </div>
                <div class="rounded-2xl bg-[#F5F5DC]/70 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">NTA</dt>
                    <dd class="mt-2 font-semibold text-slate-900">{{ $member->nta ?: '-' }}</dd>
                </div>
            </dl>

            @if (filled($member->qr_code_url))
                <div class="mt-5 flex items-center gap-3 border-t border-[#5D4037]/10 pt-4">
                    <img
                        src="{{ $member->qr_code_url }}"
                        alt="QR profil {{ $member->name }}"
                        loading="lazy"
                        decoding="async"
                        class="h-16 w-16 shrink-0 rounded-lg border border-[#5D4037]/10 bg-white p-1"
                        style="width: 4rem; height: 4rem; flex: 0 0 4rem;"
                    >
                    <div class="min-w-0">
                        <p class="text-xs leading-5 text-slate-600">QR Code Profil Anggota Mabigus dan LPK</p>
                        <button
                            type="button"
                            data-copy-mabigus-profile-url="{{ $profileUrl }}"
                            aria-describedby="mabigus-profile-link-copy-status"
                            class="mt-2 inline-flex min-h-8 items-center rounded-lg bg-[#5D4037] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#3E271A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#5D4037]"
                        >
                            Salin Link Profil
                        </button>
                        <span id="mabigus-profile-link-copy-status" role="status" aria-live="polite" class="mt-2 block text-xs text-slate-600"></span>
                    </div>
                </div>
            @endif
        </div>
    </article>
</section>

<script>
    const mabigusProfileLinkCopyButton = document.querySelector('[data-copy-mabigus-profile-url]');
    const mabigusProfileLinkCopyStatus = document.getElementById('mabigus-profile-link-copy-status');

    if (mabigusProfileLinkCopyButton && mabigusProfileLinkCopyStatus) {
        const copyMabigusProfileLinkWithFallback = (text) => {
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

        mabigusProfileLinkCopyButton.addEventListener('click', async () => {
            const profileUrl = mabigusProfileLinkCopyButton.dataset.copyMabigusProfileUrl;

            try {
                if (navigator.clipboard && window.isSecureContext) {
                    try {
                        await navigator.clipboard.writeText(profileUrl);
                    } catch {
                        copyMabigusProfileLinkWithFallback(profileUrl);
                    }
                } else {
                    copyMabigusProfileLinkWithFallback(profileUrl);
                }

                mabigusProfileLinkCopyStatus.textContent = 'Link profil berhasil disalin.';
            } catch (error) {
                mabigusProfileLinkCopyStatus.textContent = 'Link profil tidak dapat disalin. Browser membatasi akses clipboard.';
                console.error('Unable to copy the Mabigus member profile link.', error);
            }
        });
    }
</script>
@endsection
