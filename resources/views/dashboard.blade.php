<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f8fafc">
        <title>{{ config('app.name', 'Kumpulin.com') }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite('resources/css/app.css')
        @endif
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <div class="min-h-screen">
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="flex size-10 items-center justify-center rounded-xl bg-teal-700 text-lg font-bold text-white">K</span>
                        <span>
                            <span class="block text-sm font-semibold text-slate-950">Kumpulin.com</span>
                            <span class="block text-xs text-slate-500">Dashboard pengelolaan data</span>
                        </span>
                    </a>
                    <span class="hidden rounded-full border border-teal-200 bg-teal-50 px-3 py-1.5 text-xs font-medium text-teal-800 sm:inline-flex">
                        API terproteksi
                    </span>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-teal-700">Ringkasan</p>
                        <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Dashboard Kumpulin.com</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">
                            Data surat dan kegiatan yang diterima dari integrasi OpenBot.
                        </p>
                    </div>
                    <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm">
                        <span class="size-2 rounded-full bg-emerald-500"></span>
                        <span class="text-slate-600">Endpoint:</span>
                        <code class="font-semibold text-slate-900">POST /api/rekap</code>
                    </div>
                </div>

                <section class="mb-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Total rekap tersimpan</p>
                        <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ number_format($rekaps->total()) }}</p>
                        <p class="mt-1 text-sm text-slate-500">Data surat yang berhasil diterima</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">Format integrasi</p>
                        <p class="mt-3 text-lg font-semibold text-slate-950">Multipart form-data</p>
                        <p class="mt-1 text-sm text-slate-500">Token akses dikirim melalui Bearer Authorization</p>
                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex flex-col gap-1 border-b border-slate-200 px-5 py-5 sm:px-6">
                        <h2 class="text-base font-semibold text-slate-950">Daftar rekap</h2>
                        <p class="text-sm text-slate-500">Informasi surat, kegiatan, dan nama file yang diterima.</p>
                    </div>

                    @if ($rekaps->isEmpty())
                        <div class="px-6 py-16 text-center">
                            <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-8 4h4m-7 5h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H8L3 9v9a2 2 0 0 0 2 2Z" />
                                </svg>
                            </span>
                            <h3 class="mt-4 text-sm font-semibold text-slate-900">Belum ada data rekap</h3>
                            <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-slate-500">
                                Rekap akan muncul di sini setelah OpenBot mengirim data dan file ke endpoint API.
                            </p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[1100px] divide-y divide-slate-200 text-left text-sm">
                                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th scope="col" class="px-5 py-3.5">Tanggal surat</th>
                                        <th scope="col" class="px-5 py-3.5">No. surat</th>
                                        <th scope="col" class="px-5 py-3.5">Perihal</th>
                                        <th scope="col" class="px-5 py-3.5">Tempat</th>
                                        <th scope="col" class="px-5 py-3.5">Nama kegiatan</th>
                                        <th scope="col" class="px-5 py-3.5">Tanggal kegiatan</th>
                                        <th scope="col" class="px-5 py-3.5">Asal surat</th>
                                        <th scope="col" class="px-5 py-3.5">File</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($rekaps as $rekap)
                                        <tr class="align-top transition-colors hover:bg-slate-50/80">
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $rekap->tanggal_surat }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900">{{ $rekap->no_surat }}</td>
                                            <td class="max-w-xs px-5 py-4 text-slate-700">{{ $rekap->perihal }}</td>
                                            <td class="px-5 py-4 text-slate-600">{{ $rekap->tempat }}</td>
                                            <td class="px-5 py-4 text-slate-700">{{ $rekap->nama_kegiatan }}</td>
                                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $rekap->tanggal_kegiatan }}</td>
                                            <td class="px-5 py-4 text-slate-600">{{ $rekap->asal_surat }}</td>
                                            <td class="px-5 py-4">
                                                <span class="block max-w-48 truncate font-medium text-slate-700" title="{{ $rekap->file_excel_name }}">{{ $rekap->file_excel_name }}</span>
                                                @if ($rekap->file_surat_name)
                                                    <span class="mt-1 block max-w-48 truncate text-xs text-slate-500" title="{{ $rekap->file_surat_name }}">{{ $rekap->file_surat_name }}</span>
                                                @else
                                                    <span class="mt-1 block text-xs text-slate-400">Tanpa lampiran surat</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($rekaps->hasPages())
                            <div class="border-t border-slate-200 px-5 py-4 sm:px-6">
                                {{ $rekaps->links() }}
                            </div>
                        @endif
                    @endif
                </section>

                <p class="mt-5 text-center text-xs leading-5 text-slate-500">
                    File disimpan secara privat. Gunakan token API rahasia untuk mengirim rekap.
                </p>
            </main>
        </div>
    </body>
</html>
