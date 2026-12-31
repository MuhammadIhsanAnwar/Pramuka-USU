@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-5xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-4xl border border-slate-200 bg-white p-8 shadow-[0_30px_70px_rgba(15,23,42,0.08)] sm:p-10">
        <div class="grid gap-8 sm:grid-cols-[12rem_1fr] sm:items-start">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-[#F5F5DC]">
                <img
                    src="{{ asset('storage/'.$member->photo_path) }}"
                    alt="Foto {{ $member->name }}"
                    class="h-56 w-full object-cover object-top"
                    style="height: 14rem; width: 100%; object-fit: cover; object-position: top;"
                >
            </div>

            <div class="space-y-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#5D4037]">Majelis Pembimbing Gugus Depan dan LPK</p>
                    <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $member->name }}</h1>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Jabatan</dt>
                        <dd class="mt-2 font-semibold text-slate-900">{{ $member->jabatan }}</dd>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">NTA</dt>
                        <dd class="mt-2 font-semibold text-slate-900">{{ $member->nta }}</dd>
                    </div>
                </dl>

                @if (filled($member->qr_code_url))
                    @php($profileUrl = route('mabigus.show', ['uuid' => $member->uuid]))
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 p-4">
                        <img
                            src="{{ $member->qr_code_url }}"
                            alt="QR profil {{ $member->name }}"
                            class="h-24 w-24 rounded-xl bg-white p-1"
                            style="width: 6rem; height: 6rem;"
                        >
                        <div class="min-w-0">
                            <p class="text-sm text-slate-600">QR Code Profil Anggota Mabigus dan LPK</p>
                            <button
                                type="button"
                                data-copy-mabigus-profile-url="{{ $profileUrl }}"
                                aria-describedby="mabigus-profile-link-copy-status"
                                class="mt-3 inline-flex items-center justify-center rounded-xl bg-[#3E271A] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#2e1d15] focus:outline-none focus:ring-2 focus:ring-[#C9A227] focus:ring-offset-2"
                            >
                                Salin Link Profil
                            </button>
                            <span id="mabigus-profile-link-copy-status" role="status" aria-live="polite" class="mt-2 block text-sm text-slate-600"></span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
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
