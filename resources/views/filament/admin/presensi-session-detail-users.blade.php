<style>
    .presensi-roster-card {
        overflow: hidden;
        border: 1px solid #e7e3df;
        border-radius: 1.25rem;
        background: #fff;
        box-shadow: 0 8px 24px rgba(62, 39, 26, .06);
    }

    .presensi-roster-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        border-bottom: 1px solid #eee8e3;
        padding: 1.15rem 1.35rem;
    }

    .presensi-roster-heading h2 {
        margin: 0;
        color: #3e271a;
        font-size: 1rem;
        font-weight: 750;
    }

    .presensi-roster-heading p {
        margin: .25rem 0 0;
        color: #7a6a60;
        font-size: .8rem;
    }

    .presensi-roster-count {
        flex: 0 0 auto;
        border: 1px solid #eadfd6;
        border-radius: 999px;
        background: #fbf7f3;
        color: #5d4037;
        padding: .45rem .75rem;
        font-size: .75rem;
        font-weight: 700;
    }

    .presensi-roster-scroll {
        max-width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        -webkit-overflow-scrolling: touch;
    }

    .presensi-roster-table {
        width: 100%;
        min-width: 64rem;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        text-align: left;
    }

    .presensi-roster-table th {
        position: sticky;
        z-index: 1;
        top: 0;
        border-bottom: 1px solid #e9e3dd;
        background: #f8f5f1;
        color: #75665c;
        padding: .85rem 1rem;
        font-size: .68rem;
        font-weight: 750;
        letter-spacing: .075em;
        text-transform: uppercase;
    }

    .presensi-roster-table td {
        border-bottom: 1px solid #f0ece8;
        color: #334155;
        padding: .8rem 1rem;
        font-size: .83rem;
        line-height: 1.45;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .presensi-roster-table tbody tr:last-child td { border-bottom: 0; }
    .presensi-roster-table tbody tr:hover { background: #fcfaf8; }
    .presensi-roster-table .presensi-roster-kind { white-space: nowrap; }

    .presensi-status-dropdown { position: relative; min-width: 8.5rem; }
    .attendance-status-select {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        border: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
        clip-path: inset(50%) !important;
        overflow: hidden !important;
    }
    .presensi-status-dropdown__trigger {
        display: inline-flex;
        width: 100%;
        min-height: 2.75rem;
        align-items: center;
        justify-content: space-between;
        gap: .65rem;
        border: 1px solid #e7dcd3;
        border-radius: .8rem;
        background: #fff;
        padding: .55rem .75rem;
        color: #3e271a;
        font-size: .82rem;
        font-weight: 650;
        box-shadow: 0 2px 6px rgba(62, 39, 26, .05);
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .presensi-status-dropdown__trigger:hover,
    .presensi-status-dropdown__trigger[aria-expanded="true"] {
        border-color: #b89a82;
        background: #fffdfb;
        box-shadow: 0 0 0 3px rgba(169, 120, 82, .1);
    }
    .presensi-status-dropdown__trigger:disabled { cursor: wait; opacity: .6; }
    .presensi-status-dropdown__chevron { width: 1rem; height: 1rem; flex: none; transition: transform .15s ease; }
    .presensi-status-dropdown__trigger[aria-expanded="true"] .presensi-status-dropdown__chevron { transform: rotate(180deg); }
    .presensi-status-dropdown__menu {
        position: absolute;
        z-index: 30;
        top: calc(100% + .4rem);
        left: 0;
        width: 100%;
        min-width: 10rem;
        padding: .35rem;
        border: 1px solid #eee4dc;
        border-radius: .85rem;
        background: #fff;
        box-shadow: 0 12px 28px rgba(38, 26, 18, .16);
    }
    .presensi-status-dropdown__menu[hidden] { display: none !important; }
    .presensi-status-dropdown__option {
        display: flex;
        width: 100%;
        min-height: 2.5rem;
        align-items: center;
        justify-content: space-between;
        border: 0;
        border-radius: .55rem;
        background: transparent;
        padding: .55rem .65rem;
        color: #594638;
        font-size: .82rem;
        text-align: left;
        cursor: pointer;
    }
    .presensi-status-dropdown__option:hover,
    .presensi-status-dropdown__option[aria-selected="true"] { background: #f7f1eb; color: #3e271a; }
    .presensi-status-dropdown__option[aria-selected="true"] { font-weight: 700; }
    .presensi-status-dropdown__check { visibility: hidden; width: 1rem; height: 1rem; }
    .presensi-status-dropdown__option[aria-selected="true"] .presensi-status-dropdown__check { visibility: visible; }
    .presensi-time-editor { display: grid; min-width: 12rem; gap: .4rem; }
    .presensi-time-mode-dropdown { min-width: 0; }
    .presensi-time-mode {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        border: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
        clip-path: inset(50%) !important;
        overflow: hidden !important;
    }
    .presensi-time-mode:focus,
    .presensi-manual-time:focus,
    .presensi-manual-date:focus { border-color: #a97852; outline: 3px solid rgba(169, 120, 82, .12); }
    .presensi-manual-time {
        width: 100%;
        min-height: 2.25rem;
        border: 1px solid #e7dcd3;
        border-radius: .65rem;
        background: #fff;
        padding: .4rem .6rem;
        color: #3e271a;
        font-size: .75rem;
    }
    .presensi-manual-inputs { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, .8fr); gap: .4rem; }
    .presensi-manual-date {
        width: 100%;
        min-width: 0;
        min-height: 2.25rem;
        border: 1px solid #e7dcd3;
        border-radius: .65rem;
        background: #fff;
        padding: .4rem .5rem;
        color: #3e271a;
        font-size: .75rem;
    }
    .presensi-manual-inputs[hidden] { display: none !important; }
    @media (max-width: 640px) {
        .presensi-manual-inputs { grid-template-columns: minmax(0, 1fr); }
    }
    .presensi-save-time {
        width: fit-content;
        border: 0;
        border-radius: .6rem;
        background: #f3e9dd;
        padding: .38rem .65rem;
        color: #573923;
        font-size: .72rem;
        font-weight: 700;
        cursor: pointer;
    }
    .presensi-save-time:hover { background: #e9dacb; }
    .presensi-save-time:disabled { cursor: not-allowed; opacity: .5; }

    .presensi-roster-empty {
        margin: 1.25rem;
        border: 1px dashed #d9cec5;
        border-radius: 1rem;
        background: #fcfaf8;
        padding: 1.25rem;
        color: #75665c;
        font-size: .875rem;
        text-align: center;
    }

    @media (max-width: 640px) {
        .presensi-roster-heading { align-items: flex-start; padding: 1rem; }
        .presensi-roster-table { min-width: 60rem; }
        .presensi-roster-table th,
        .presensi-roster-table td { padding-right: .75rem; padding-left: .75rem; }
    }
</style>

<section class="presensi-roster-card" aria-labelledby="presensi-roster-title">
    <header class="presensi-roster-heading">
        <div>
            <h2 id="presensi-roster-title">Daftar Peserta Presensi</h2>
            <p>Sasaran kegiatan: {{ $session->targetTypeLabel() }}</p>
        </div>
        <span class="presensi-roster-count">{{ method_exists($users, 'total') ? $users->total() : $users->count() }} anggota</span>
    </header>

    @if ($users->isNotEmpty())
        <div class="presensi-roster-scroll">
            <table class="presensi-roster-table">
                <colgroup>
                    <col style="width: 22%">
                    <col style="width: 12%">
                    <col style="width: 25%">
                    <col style="width: 15%">
                    <col style="width: 22%">
                    <col style="width: 10%">
                </colgroup>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Satuan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Jam Presensi</th>
                        <th scope="col">Metode</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @php
                            $record = $user->presensiRecords->first();
                            $isPresent = $record?->status === 'hadir';
                        @endphp
                        <tr data-presensi-user-row>
                            <td>{{ $user->name }}</td>
                            <td class="presensi-roster-kind">{{ $user->jenis_user_label }}</td>
                            <td>{{ $user->satuan ?: '-' }}</td>
                            <td>
                                <div class="presensi-status-dropdown" data-presensi-status-dropdown>
                                    <select aria-label="Status presensi {{ $user->name }}" class="attendance-status-select" data-user-id="{{ $user->id }}" data-session-id="{{ $session->id }}">
                                        <option value="hadir" @selected($isPresent)>Hadir</option>
                                        <option value="tidak" @selected(! $isPresent)>Tidak Hadir</option>
                                    </select>
                                    <button type="button" class="presensi-status-dropdown__trigger" data-presensi-status-trigger aria-haspopup="listbox" aria-expanded="false" aria-label="Ubah status presensi {{ $user->name }}">
                                        <span data-presensi-status-label>{{ $isPresent ? 'Hadir' : 'Tidak Hadir' }}</span>
                                        <svg class="presensi-status-dropdown__chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                    </button>
                                    <div class="presensi-status-dropdown__menu" data-presensi-status-menu role="listbox" aria-label="Pilihan status presensi" hidden>
                                        <button type="button" class="presensi-status-dropdown__option" data-presensi-status-option="hadir" role="option" aria-selected="{{ $isPresent ? 'true' : 'false' }}">
                                            Hadir
                                            <svg class="presensi-status-dropdown__check" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10 3.5 3.5 7.5-7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </button>
                                        <button type="button" class="presensi-status-dropdown__option" data-presensi-status-option="tidak" role="option" aria-selected="{{ ! $isPresent ? 'true' : 'false' }}">
                                            Tidak Hadir
                                            <svg class="presensi-status-dropdown__check" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10 3.5 3.5 7.5-7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @php($timeMode = $record?->method === 'admin_manual' ? 'manual' : 'automatic')
                                <div class="presensi-time-editor" data-presensi-time-editor>
                                    <span data-presensi-scanned-at>{{ $record?->scanned_at?->format('d M Y H:i') ?? '-' }}</span>
                                    <div class="presensi-status-dropdown presensi-time-mode-dropdown" data-presensi-time-dropdown>
                                        <select class="presensi-time-mode" data-presensi-time-mode aria-label="Mode waktu presensi {{ $user->name }}">
                                            <option value="automatic" @selected($timeMode === 'automatic')>Otomatis</option>
                                            <option value="manual" @selected($timeMode === 'manual')>Input manual</option>
                                        </select>
                                        <button type="button" class="presensi-status-dropdown__trigger" data-presensi-time-trigger aria-haspopup="listbox" aria-expanded="false" aria-label="Pilih mode waktu presensi {{ $user->name }}">
                                            <span data-presensi-time-label>{{ $timeMode === 'manual' ? 'Input manual' : 'Otomatis' }}</span>
                                            <svg class="presensi-status-dropdown__chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                        </button>
                                        <div class="presensi-status-dropdown__menu" data-presensi-time-menu role="listbox" aria-label="Pilihan mode waktu" hidden>
                                            <button type="button" class="presensi-status-dropdown__option" data-presensi-time-option="automatic" role="option" aria-selected="{{ $timeMode === 'automatic' ? 'true' : 'false' }}">
                                                Otomatis
                                                <svg class="presensi-status-dropdown__check" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10 3.5 3.5 7.5-7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                            </button>
                                            <button type="button" class="presensi-status-dropdown__option" data-presensi-time-option="manual" role="option" aria-selected="{{ $timeMode === 'manual' ? 'true' : 'false' }}">
                                                Input manual
                                                <svg class="presensi-status-dropdown__check" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4.5 10 3.5 3.5 7.5-7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="presensi-manual-inputs" data-presensi-manual-inputs @if ($timeMode !== 'manual') hidden @endif>
                                        <input class="presensi-manual-date" data-presensi-manual-date type="date" value="{{ $record?->scanned_at?->format('Y-m-d') ?? $session->starts_at?->format('Y-m-d') }}" aria-label="Tanggal presensi manual {{ $user->name }}">
                                        <input class="presensi-manual-time" data-presensi-manual-time type="time" step="60" value="{{ $record?->scanned_at?->format('H:i') }}" aria-label="Jam presensi manual {{ $user->name }}">
                                    </div>
                                    <button type="button" class="presensi-save-time" data-presensi-save-time @disabled(! $isPresent)>Simpan jam</button>
                                </div>
                            </td>
                            <td data-presensi-method>{{ match ($record?->method) {
                                'admin_auto' => 'Admin (Otomatis)',
                                'admin_manual' => 'Admin (Manual)',
                                default => $record?->method ? ucfirst($record->method) : '-',
                            } }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-[#eee8e3] px-4 py-3">
            {{ $users->links() }}
        </div>
    @else
        <div class="presensi-roster-empty">Belum ada anggota aktif dalam sasaran presensi ini.</div>
    @endif
</section>

<script>
    if (!document.documentElement.dataset.presensiStatusHandlerBound) {
        document.documentElement.dataset.presensiStatusHandlerBound = 'true';

        const syncPresensiStatusDropdown = (select) => {
            const dropdown = select.closest('[data-presensi-status-dropdown]');
            if (!dropdown) return;

            const label = dropdown.querySelector('[data-presensi-status-label]');
            const trigger = dropdown.querySelector('[data-presensi-status-trigger]');
            if (label) label.textContent = select.selectedOptions[0]?.textContent.trim() || 'Pilih status';
            if (trigger) trigger.disabled = select.disabled;
            if (select.dataset.savedValue === undefined) select.dataset.savedValue = select.value;
            dropdown.querySelectorAll('[data-presensi-status-option]').forEach((option) => {
                option.setAttribute('aria-selected', String(option.dataset.presensiStatusOption === select.value));
            });
        };

        const syncPresensiTimeEditor = (editor) => {
            const statusSelect = editor.closest('[data-presensi-user-row]')?.querySelector('select.attendance-status-select');
            const mode = editor.querySelector('[data-presensi-time-mode]');
            const manualInputs = editor.querySelector('[data-presensi-manual-inputs]');
            const dateInput = editor.querySelector('[data-presensi-manual-date]');
            const timeInput = editor.querySelector('[data-presensi-manual-time]');
            const saveButton = editor.querySelector('[data-presensi-save-time]');
            const modeLabel = editor.querySelector('[data-presensi-time-label]');
            const modeTrigger = editor.querySelector('[data-presensi-time-trigger]');
            if (modeLabel && mode) modeLabel.textContent = mode.selectedOptions[0]?.textContent.trim() || 'Pilih mode';
            if (modeTrigger) modeTrigger.disabled = !mode;
            editor.querySelectorAll('[data-presensi-time-option]').forEach((option) => {
                option.setAttribute('aria-selected', String(option.dataset.presensiTimeOption === mode?.value));
            });
            if (manualInputs && mode) manualInputs.hidden = mode.value !== 'manual';
            if (saveButton) {
                saveButton.disabled = !statusSelect || statusSelect.disabled || statusSelect.value !== 'hadir'
                    || (mode?.value === 'manual' && (!dateInput?.value || !timeInput?.value));
            }
        };

        document.addEventListener('change', (event) => {
            if (event.target.matches('[data-presensi-time-mode], [data-presensi-manual-date], [data-presensi-manual-time]')) {
                const editor = event.target.closest('[data-presensi-time-editor]');
                if (editor) syncPresensiTimeEditor(editor);
            }
        });

        document.addEventListener('click', (event) => {
            const saveButton = event.target.closest('[data-presensi-save-time]');
            if (!saveButton || saveButton.disabled) return;

            const row = saveButton.closest('[data-presensi-user-row]');
            const editor = saveButton.closest('[data-presensi-time-editor]');
            const statusSelect = row?.querySelector('select.attendance-status-select');
            const mode = editor?.querySelector('[data-presensi-time-mode]');
            const dateInput = editor?.querySelector('[data-presensi-manual-date]');
            const timeInput = editor?.querySelector('[data-presensi-manual-time]');
            if (mode?.value === 'manual' && (!dateInput?.value || !timeInput?.value)) {
                window.alert('Isi tanggal dan jam presensi manual terlebih dahulu.');
                return;
            }
            statusSelect?.dispatchEvent(new Event('change', { bubbles: true }));
        });

        document.addEventListener('click', (event) => {
            const timeTrigger = event.target.closest('[data-presensi-time-trigger]');
            const timeOption = event.target.closest('[data-presensi-time-option]');

            if (timeOption) {
                const dropdown = timeOption.closest('[data-presensi-time-dropdown]');
                const mode = dropdown?.querySelector('[data-presensi-time-mode]');
                if (!mode) return;

                mode.value = timeOption.dataset.presensiTimeOption;
                const editor = dropdown.closest('[data-presensi-time-editor]');
                if (editor) syncPresensiTimeEditor(editor);
                const menu = dropdown.querySelector('[data-presensi-time-menu]');
                const trigger = dropdown.querySelector('[data-presensi-time-trigger]');
                if (menu) menu.hidden = true;
                if (trigger) trigger.setAttribute('aria-expanded', 'false');
                mode.dispatchEvent(new Event('change', { bubbles: true }));
                return;
            }

            document.querySelectorAll('[data-presensi-time-dropdown]').forEach((dropdown) => {
                const menu = dropdown.querySelector('[data-presensi-time-menu]');
                const trigger = dropdown.querySelector('[data-presensi-time-trigger]');
                const isOpen = dropdown === timeTrigger?.closest('[data-presensi-time-dropdown]')
                    && trigger?.getAttribute('aria-expanded') !== 'true';
                if (menu) menu.hidden = !isOpen;
                if (trigger) trigger.setAttribute('aria-expanded', String(isOpen));
            });

            const trigger = event.target.closest('[data-presensi-status-trigger]');
            const option = event.target.closest('[data-presensi-status-option]');

            if (option) {
                const dropdown = option.closest('[data-presensi-status-dropdown]');
                const select = dropdown?.querySelector('select.attendance-status-select');
                if (!select || select.disabled) return;

                select.value = option.dataset.presensiStatusOption;
                syncPresensiStatusDropdown(select);
                const menu = dropdown.querySelector('[data-presensi-status-menu]');
                const dropdownTrigger = dropdown.querySelector('[data-presensi-status-trigger]');
                if (menu) menu.hidden = true;
                if (dropdownTrigger) dropdownTrigger.setAttribute('aria-expanded', 'false');
                select.dispatchEvent(new Event('change', { bubbles: true }));
                return;
            }

            document.querySelectorAll('[data-presensi-status-dropdown]').forEach((dropdown) => {
                const menu = dropdown.querySelector('[data-presensi-status-menu]');
                const dropdownTrigger = dropdown.querySelector('[data-presensi-status-trigger]');
                const isOpen = dropdown === trigger?.closest('[data-presensi-status-dropdown]')
                    && dropdownTrigger?.getAttribute('aria-expanded') !== 'true';
                if (menu) menu.hidden = !isOpen;
                if (dropdownTrigger) dropdownTrigger.setAttribute('aria-expanded', String(isOpen));
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            document.querySelectorAll('[data-presensi-status-menu]').forEach((menu) => { menu.hidden = true; });
            document.querySelectorAll('[data-presensi-status-trigger]').forEach((button) => button.setAttribute('aria-expanded', 'false'));
            document.querySelectorAll('[data-presensi-time-menu]').forEach((menu) => { menu.hidden = true; });
            document.querySelectorAll('[data-presensi-time-trigger]').forEach((button) => button.setAttribute('aria-expanded', 'false'));
        });

        document.addEventListener('change', async (event) => {
            const select = event.target.closest('select.attendance-status-select');
            if (!select) return;
            syncPresensiStatusDropdown(select);

            const row = select.closest('[data-presensi-user-row]');
            const previousValue = select.dataset.savedValue ?? (select.value === 'hadir' ? 'tidak' : 'hadir');
            const timeEditor = row?.querySelector('[data-presensi-time-editor]');
            const timeMode = timeEditor?.querySelector('[data-presensi-time-mode]')?.value ?? 'automatic';
            const manualDate = timeEditor?.querySelector('[data-presensi-manual-date]')?.value ?? '';
            const manualTime = timeEditor?.querySelector('[data-presensi-manual-time]')?.value ?? '';
            if (select.value === 'hadir' && timeMode === 'manual' && (!manualDate || !manualTime)) {
                select.value = previousValue;
                syncPresensiStatusDropdown(select);
                if (timeEditor) syncPresensiTimeEditor(timeEditor);
                window.alert('Isi tanggal dan jam presensi manual terlebih dahulu.');
                return;
            }
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!token) {
                select.value = previousValue;
                syncPresensiStatusDropdown(select);
                if (timeEditor) syncPresensiTimeEditor(timeEditor);
                window.alert('Token keamanan tidak tersedia. Muat ulang halaman lalu coba lagi.');
                return;
            }

            select.disabled = true;
            syncPresensiStatusDropdown(select);
            if (timeEditor) syncPresensiTimeEditor(timeEditor);

            try {
                const response = await fetch('{{ route('admin.presensi.update-status', $session) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: new URLSearchParams({
                        user_id: select.dataset.userId,
                        status: select.value,
                        time_mode: timeMode,
                        scanned_at: timeMode === 'manual' ? `${manualDate}T${manualTime}` : '',
                    }),
                });
                const payload = await response.json();

                if (!response.ok || !payload.success) {
                    throw new Error(payload.message || 'Status presensi gagal disimpan.');
                }

                select.dataset.savedValue = select.value;
                row.querySelector('[data-presensi-scanned-at]').textContent = payload.scannedAt || '-';
                row.querySelector('[data-presensi-method]').textContent = payload.method || '-';
                if (timeEditor) {
                    const dateInput = timeEditor.querySelector('[data-presensi-manual-date]');
                    const timeInput = timeEditor.querySelector('[data-presensi-manual-time]');
                    if (payload.scannedAtInput) {
                        const [savedDate, savedTime] = payload.scannedAtInput.split('T');
                        if (dateInput) dateInput.value = savedDate || '';
                        if (timeInput) timeInput.value = savedTime || '';
                    }
                    syncPresensiTimeEditor(timeEditor);
                }
            } catch (error) {
                select.value = previousValue;
                syncPresensiStatusDropdown(select);
                if (timeEditor) syncPresensiTimeEditor(timeEditor);
                window.alert(error instanceof Error ? error.message : 'Status presensi gagal disimpan. Coba lagi.');
            } finally {
                select.disabled = false;
                syncPresensiStatusDropdown(select);
                if (timeEditor) syncPresensiTimeEditor(timeEditor);
            }
        });

        document.querySelectorAll('select.attendance-status-select').forEach((select) => {
            syncPresensiStatusDropdown(select);
            const editor = select.closest('[data-presensi-user-row]')?.querySelector('[data-presensi-time-editor]');
            if (editor) syncPresensiTimeEditor(editor);
        });
    }
</script>
