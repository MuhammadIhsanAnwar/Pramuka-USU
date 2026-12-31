@extends('layouts.public')

@section('content')
<section class="mx-auto max-w-6xl px-4 py-20 sm:px-6 lg:px-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
        <span class="inline-flex rounded-full bg-[#F5F5DC] px-3 py-1 text-sm font-semibold text-[#5D4037]">Surat Masuk</span>
        <h1 class="mt-4 text-3xl font-bold text-slate-900">Surat Masuk Pramuka USU</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-slate-600">Informasi surat masuk organisasi. File surat hanya dapat diunduh oleh pengguna yang sudah masuk.</p>

        @if ($letters->isEmpty())
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center">
                <p class="text-base font-medium text-slate-700">Belum ada data surat masuk.</p>
            </div>
        @else
            <div class="mt-8 overflow-x-auto rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3">No.</th>
                            <th class="whitespace-nowrap px-4 py-3">Tanggal Surat</th>
                            <th class="whitespace-nowrap px-4 py-3">Tanggal Diterima</th>
                            <th class="whitespace-nowrap px-4 py-3">Asal Surat</th>
                            <th class="whitespace-nowrap px-4 py-3">Nomor</th>
                            <th class="whitespace-nowrap px-4 py-3">Klasifikasi</th>
                            <th class="whitespace-nowrap px-4 py-3">Lampiran</th>
                            <th class="whitespace-nowrap px-4 py-3">Perihal</th>
                            <th class="min-w-64 px-4 py-3">Tindak Lanjut/Keterangan</th>
                            <th class="whitespace-nowrap px-4 py-3">File Surat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($letters as $letter)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3">{{ $letters->firstItem() + $loop->index }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $letter->letter_date?->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $letter->received_date?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $letter->sender }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $letter->letter_number }}</td>
                                <td class="px-4 py-3">{{ $letter->classification }}</td>
                                <td class="px-4 py-3">{{ $letter->attachment }}</td>
                                <td class="px-4 py-3">{{ $letter->subject }}</td>
                                <td class="px-4 py-3">{{ $letter->follow_up ?: '—' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @if ($letter->file_path)
                                        <a href="{{ route('surat-masuk.file', $letter) }}" class="font-semibold text-[#5D4037] underline underline-offset-2">Unduh</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $letters->links() }}</div>
        @endif
    </div>
</section>
@endsection
