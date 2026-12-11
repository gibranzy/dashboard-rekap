<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f8fafc">
        <title>{{ config('app.name', 'Kumpulin.com') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-teal-700 text-lg font-bold text-white">K</span>
                    <span>
                        <span class="block text-sm font-semibold text-slate-950">Kumpulin.com</span>
                        <span class="block text-xs text-slate-500">Dashboard surat dan jadwal kegiatan</span>
                    </span>
                </a>
                <span class="hidden rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-medium text-teal-800 sm:inline-flex">
                    Peninjauan manusia aktif
                </span>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900">
                    <p class="font-semibold">Terjadi kesalahan pada input:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-teal-700">Ringkasan</p>
                    <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Dashboard Kegiatan</h1>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Rekap surat, jadwal kegiatan, dan status perlakuan surat.</p>
                </div>
                @if ($counts['tomorrow'] > 0)
                    <button id="enable-notifications" type="button" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">
                        Notifikasi: {{ $counts['tomorrow'] }} kegiatan besok
                    </button>
                @endif
            </div>

            @if ($counts['tomorrow'] > 0)
                <section class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <h2 class="font-semibold text-amber-950">Pengingat jadwal besok</h2>
                    <div class="mt-2 space-y-1 text-sm text-amber-900">
                        @foreach ($tomorrowItems as $item)
                            <p>{{ $item->nama_kegiatan }} - {{ $item->tempat }} - {{ $item->perihal }}</p>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kemarin</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $counts['yesterday'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Surat/kegiatan</p>
                </div>
                <div class="rounded-2xl border border-teal-200 bg-teal-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-teal-700">Hari ini</p>
                    <p class="mt-2 text-3xl font-bold text-teal-950">{{ $counts['today'] }}</p>
                    <p class="mt-1 text-xs text-teal-700">Surat/kegiatan</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
                    <p class="text-sm font-medium text-amber-700">Besok</p>
                    <p class="mt-2 text-3xl font-bold text-amber-950">{{ $counts['tomorrow'] }}</p>
                    <p class="mt-1 text-xs text-amber-700">Surat/kegiatan</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Menunggu tinjauan</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950">{{ $counts['waiting'] }}</p>
                    <p class="mt-1 text-xs text-slate-500">Perlu keputusan manusia</p>
                </div>
            </section>

            <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <form method="GET" action="{{ route('dashboard') }}" class="grid gap-3 lg:grid-cols-[1fr_220px_auto]">
                    <label class="block">
                        <span class="sr-only">Cari</span>
                        <input name="q" value="{{ $search }}" placeholder="Cari nomor, kegiatan, perihal, tujuan, atau asal surat"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    </label>
                    <label class="block">
                        <span class="sr-only">Filter jadwal</span>
                        <select name="filter" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-teal-600">
                            <option value="semua" @selected($filter === 'semua')>Semua jadwal</option>
                            <option value="hari_ini" @selected($filter === 'hari_ini')>Hari ini</option>
                            <option value="besok" @selected($filter === 'besok')>Besok</option>
                            <option value="minggu_ini" @selected($filter === 'minggu_ini')>Minggu ini</option>
                            <option value="mendatang" @selected($filter === 'mendatang')>Jadwal mendatang</option>
                        </select>
                    </label>
                    <button type="submit" class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Terapkan</button>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-5 sm:px-6">
                    <h2 class="text-base font-semibold text-slate-950">Daftar surat dan jadwal</h2>
                    <p class="mt-1 text-sm text-slate-500">Informasi utama ditampilkan langsung. Buka detail untuk perlakuan dan lampiran asli.</p>
                </div>

                @if ($rekaps->isEmpty())
                    <div class="px-6 py-16 text-center">
                        <h3 class="text-sm font-semibold text-slate-900">Belum ada data pada filter ini</h3>
                        <p class="mt-1 text-sm text-slate-500">Coba ubah kata pencarian atau filter jadwal.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($rekaps as $rekap)
                            <details class="group">
                                <summary class="cursor-pointer list-none px-5 py-5 transition-colors hover:bg-slate-50 sm:px-6">
                                    <span class="sr-only">Buka detail</span>
                                    <div class="grid gap-3 lg:grid-cols-[180px_1fr_180px_150px] lg:items-center">
                                        <div>
                                            <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                {{ $rekap->tanggal_kegiatan?->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                            </span>
                                            <p class="mt-1 font-semibold text-slate-950">{{ $rekap->tempat }}</p>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-950">{{ $rekap->nama_kegiatan }}</p>
                                            <p class="mt-1 text-sm text-slate-600">{{ $rekap->perihal }}</p>
                                        </div>
                                        <div>
                                            @if (($rekap->kategori ?? 'lainnya') === 'undangan')
                                                <span class="rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">Undangan</span>
                                            @elseif (($rekap->kategori ?? 'lainnya') === 'surat_dinas')
                                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">Surat dinas</span>
                                            @else
                                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Lainnya</span>
                                            @endif
                                            <p class="mt-2 truncate text-xs text-slate-500">No. {{ $rekap->no_surat }}</p>
                                        </div>
                                        <div class="flex items-center justify-between lg:justify-end">
                                            @if ($rekap->status_review === 'diterima')
                                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Diterima</span>
                                            @elseif ($rekap->status_review === 'ditolak')
                                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">Ditolak</span>
                                            @else
                                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Menunggu</span>
                                            @endif
                                            <span class="ml-3 text-slate-400 group-open:rotate-180">⌄</span>
                                        </div>
                                    </div>
                                </summary>

                                <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-5 sm:px-6">
                                    <div class="grid gap-5 lg:grid-cols-2">
                                        <dl class="grid grid-cols-[140px_1fr] gap-x-4 gap-y-2 text-sm">
                                            <dt class="text-slate-500">Asal surat</dt><dd class="font-medium">{{ $rekap->asal_surat }}</dd>
                                            <dt class="text-slate-500">Tanggal surat</dt><dd>{{ $rekap->tanggal_surat?->locale('id')->isoFormat('D MMMM Y') }}</dd>
                                            <dt class="text-slate-500">No. surat</dt><dd class="font-medium">{{ $rekap->no_surat }}</dd>
                                            <dt class="text-slate-500">Tujuan</dt><dd>{{ $rekap->tujuan ?: '-' }}</dd>
                                            <dt class="text-slate-500">Tempat</dt><dd>{{ $rekap->tempat }}</dd>
                                            <dt class="text-slate-500">Perihal</dt><dd>{{ $rekap->perihal }}</dd>
                                        </dl>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">File Rekap &amp; Surat Asli</p>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @if ($rekap->file_surat_path)
                                                    <a href="{{ route('surat.original', $rekap) }}" target="_blank" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:border-teal-600 hover:text-teal-800">
                                                        Unduh surat asli: {{ $rekap->file_surat_name }}
                                                    </a>
                                                @endif
                                                @if ($rekap->file_excel_path)
                                                    <a href="{{ route('surat.excel', $rekap) }}" class="rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-800 hover:border-teal-600">
                                                        Unduh rekap Excel: {{ $rekap->file_excel_name }}
                                                    </a>
                                                @endif
                                            </div>
                                            @if ($rekap->ocr_text)
                                                <details class="mt-3 rounded-xl border border-slate-200 bg-white p-3">
                                                    <summary class="cursor-pointer text-sm font-semibold text-slate-700">Teks hasil OCR</summary>
                                                    <pre class="mt-3 max-h-64 overflow-auto whitespace-pre-wrap text-xs leading-5 text-slate-600">{{ $rekap->ocr_text }}</pre>
                                                </details>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div>
                                                <p class="text-sm font-semibold text-slate-800">Dokumen Penting &amp; Arsip Tambahan</p>
                                                <p class="text-xs text-slate-500">Simpan lampiran, notulensi, disposisi, atau dokumen lanjutan setelah rekap AI.</p>
                                            </div>
                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">
                                                {{ $rekap->dokumens->count() }} dokumen
                                            </span>
                                        </div>

                                        @if ($rekap->dokumens->isNotEmpty())
                                            <ul class="mt-3 divide-y divide-slate-100 rounded-lg border border-slate-100">
                                                @foreach ($rekap->dokumens as $dokumen)
                                                    <li class="flex flex-col gap-2 px-3 py-2.5 sm:flex-row sm:items-center sm:justify-between">
                                                        <div class="min-w-0">
                                                            <div class="flex flex-wrap items-center gap-2">
                                                                <span class="font-medium text-sm text-slate-900">{{ $dokumen->judul }}</span>
                                                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                                                    {{ $jenisOptions[$dokumen->jenis] ?? $dokumen->jenis }}
                                                                </span>
                                                                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $dokumen->sumber === 'ai' ? 'bg-violet-50 text-violet-700' : 'bg-teal-50 text-teal-700' }}">
                                                                    {{ $dokumen->sumber === 'ai' ? 'AI' : 'Manusia' }}
                                                                </span>
                                                            </div>
                                                            <p class="mt-0.5 truncate text-xs text-slate-500">
                                                                {{ $dokumen->file_name }} · {{ $dokumen->formattedSize() }}
                                                                @if ($dokumen->catatan)
                                                                    · {{ $dokumen->catatan }}
                                                                @endif
                                                            </p>
                                                        </div>
                                                        <div class="flex shrink-0 items-center gap-2">
                                                            <a href="{{ route('dokumen.download', $dokumen) }}" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:border-teal-600">
                                                                Unduh
                                                            </a>
                                                            <form method="POST" action="{{ route('dokumen.destroy', $dokumen) }}" onsubmit="return confirm('Hapus dokumen arsip ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">
                                                                    Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif

                                        <form method="POST" action="{{ route('surat.dokumen.store', $rekap) }}" enctype="multipart/form-data" class="mt-3 grid gap-2.5 border-t border-slate-100 pt-3 lg:grid-cols-[1fr_160px_1fr_1fr_auto]">
                                            @csrf
                                            <input name="judul" required placeholder="Judul dokumen (mis. Notulensi)" class="rounded-xl border border-slate-300 px-3 py-2 text-xs outline-none focus:border-teal-600">
                                            <select name="jenis" class="rounded-xl border border-slate-300 px-3 py-2 text-xs outline-none focus:border-teal-600">
                                                @foreach ($jenisOptions as $key => $label)
                                                    <option value="{{ $key }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <input name="catatan" placeholder="Catatan singkat (opsional)" class="rounded-xl border border-slate-300 px-3 py-2 text-xs outline-none focus:border-teal-600">
                                            <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.jpg,.jpeg,.png" class="rounded-xl border border-slate-300 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-teal-700 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-white">
                                            <button type="submit" class="rounded-xl bg-teal-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-teal-800">
                                                Simpan dokumen
                                            </button>
                                        </form>
                                    </div>

                                    @if ($rekap->reviewed_at)
                                        <p class="mt-4 text-xs text-slate-500">
                                            Terakhir ditinjau: {{ $rekap->reviewed_at->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
                                        </p>
                                    @endif

                                    <form method="POST" action="{{ route('surat.review', $rekap) }}" class="mt-4 grid gap-3 border-t border-slate-200 pt-5 lg:grid-cols-[180px_1fr_auto]">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status_review" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                                            <option value="menunggu" @selected($rekap->status_review === 'menunggu')>Menunggu</option>
                                            <option value="diterima" @selected($rekap->status_review === 'diterima')>Diterima</option>
                                            <option value="ditolak" @selected($rekap->status_review === 'ditolak')>Ditolak</option>
                                        </select>
                                        <input name="perlakuan" value="{{ $rekap->perlakuan }}" placeholder="Perlakuan surat: catat tindak lanjut atau instruksi manusia"
                                            class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                                        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Simpan peninjauan</button>
                                    </form>
                                </div>
                            </details>
                        @endforeach
                    </div>
                    @if ($rekaps->hasPages())
                        <div class="border-t border-slate-200 px-5 py-4 sm:px-6">{{ $rekaps->links() }}</div>
                    @endif
                @endif
            </section>

            <p class="mt-5 text-center text-xs leading-5 text-slate-500">
                AI hanya mengolah data terstruktur dan tidak mengeksekusi tindakan di luar alur rekap yang ditetapkan.
            </p>
        </main>

        <script>
            const button = document.querySelector('#enable-notifications');
            if (button && 'Notification' in window) {
                button.addEventListener('click', async () => {
                    const permission = await Notification.requestPermission();
                    if (permission === 'granted') {
                        new Notification('Kumpulin.com', {
                            body: 'Pengingat jadwal besok telah aktif.'
                        });
                    }
                });
            }
        </script>
    </body>
</html>
