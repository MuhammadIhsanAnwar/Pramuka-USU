@php
    $completedCount = $users->filter(fn ($user) => $user->heregistrationSubmissions->isNotEmpty())->count();
    $pendingCount = $users->count() - $completedCount;
@endphp

<div class="heregistration-progress">
    <div class="heregistration-progress__intro">
        <div>
            <h3 class="heregistration-progress__title">{{ $campaign->name }}</h3>
            <p class="heregistration-progress__subtitle">Daftar {{ $campaign->targetTypeLabel() }} yang menjadi sasaran jadwal ini.</p>
        </div>
        <span class="heregistration-progress__target-count">{{ $users->count() }} akun sasaran</span>
    </div>

    <div class="heregistration-progress__summary" aria-label="Ringkasan status heregistrasi">
        <div class="heregistration-progress__metric">
            <span class="heregistration-progress__metric-label">Total Sasaran</span>
            <strong class="heregistration-progress__metric-value">{{ $users->count() }}</strong>
        </div>
        <div class="heregistration-progress__metric heregistration-progress__metric--complete">
            <span class="heregistration-progress__metric-label">Sudah Heregistrasi</span>
            <strong class="heregistration-progress__metric-value">{{ $completedCount }}</strong>
        </div>
        <div class="heregistration-progress__metric heregistration-progress__metric--pending">
            <span class="heregistration-progress__metric-label">Belum Heregistrasi</span>
            <strong class="heregistration-progress__metric-value">{{ $pendingCount }}</strong>
        </div>
    </div>

    @if ($users->isEmpty())
        <div class="heregistration-progress__empty">
            <strong>Belum ada peserta sasaran</strong>
            <span>Ubah sasaran jadwal heregistrasi untuk menampilkan daftar peserta.</span>
        </div>
    @else
        <div class="heregistration-progress__table-wrap">
            <table class="heregistration-progress__table">
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Status Heregistrasi</th>
                        <th scope="col">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @php($completed = $user->heregistrationSubmissions->isNotEmpty())
                        <tr>
                            <td class="heregistration-progress__name">{{ $user->name }}</td>
                            <td class="heregistration-progress__email">{{ $user->email }}</td>
                            <td>
                                <span @class([
                                    'heregistration-progress__badge',
                                    'heregistration-progress__badge--complete' => $completed,
                                    'heregistration-progress__badge--pending' => ! $completed,
                                ])>
                                    <span class="heregistration-progress__badge-dot" aria-hidden="true"></span>
                                    {{ $completed ? 'Sudah Heregistrasi' : 'Belum Heregistrasi' }}
                                </span>
                            </td>
                            <td>
                                <span @class([
                                    'heregistration-progress__account',
                                    'heregistration-progress__account--active' => $user->is_active,
                                    'heregistration-progress__account--inactive' => ! $user->is_active,
                                ])>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="heregistration-progress__cards">
            @foreach ($users as $user)
                @php($completed = $user->heregistrationSubmissions->isNotEmpty())
                <article class="heregistration-progress__card">
                    <div class="heregistration-progress__card-heading">
                        <div class="heregistration-progress__identity">
                            <span class="heregistration-progress__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                            <div class="heregistration-progress__person">
                                <h4>{{ $user->name }}</h4>
                                <p>{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="heregistration-progress__card-footer">
                        <div class="heregistration-progress__card-status-row">
                            <span>Status Heregistrasi</span>
                            <span @class([
                                'heregistration-progress__badge',
                                'heregistration-progress__badge--complete' => $completed,
                                'heregistration-progress__badge--pending' => ! $completed,
                            ])>
                                <span class="heregistration-progress__badge-dot" aria-hidden="true"></span>
                                {{ $completed ? 'Sudah Heregistrasi' : 'Belum Heregistrasi' }}
                            </span>
                        </div>
                        <div class="heregistration-progress__card-status-row">
                            <span>Status Akun</span>
                            <span @class([
                                'heregistration-progress__account',
                                'heregistration-progress__account--active' => $user->is_active,
                                'heregistration-progress__account--inactive' => ! $user->is_active,
                            ])>{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
