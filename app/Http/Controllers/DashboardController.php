<?php

namespace App\Http\Controllers;

use App\Models\SuratDokumen;
use App\Models\SuratRekap;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the activity and document recap dashboard.
     */
    public function index(Request $request): View
    {
        $query = SuratRekap::query()->with('dokumens');

        $filter = (string) $request->query('filter', 'semua');
        $search = trim((string) $request->query('q'));

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('no_surat', 'like', "%{$search}%")
                    ->orWhere('perihal', 'like', "%{$search}%")
                    ->orWhere('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('asal_surat', 'like', "%{$search}%")
                    ->orWhere('tujuan', 'like', "%{$search}%");
            });
        }

        if ($filter === 'hari_ini') {
            $query->whereDate('tanggal_kegiatan', today());
        } elseif ($filter === 'besok') {
            $query->whereDate('tanggal_kegiatan', today()->addDay());
        } elseif ($filter === 'minggu_ini') {
            $query->whereBetween('tanggal_kegiatan', [today()->startOfWeek(), today()->endOfWeek()]);
        } elseif ($filter === 'mendatang') {
            $query->whereDate('tanggal_kegiatan', '>=', today());
        }

        return view('dashboard', [
            'rekaps' => $query->orderBy('tanggal_kegiatan')->latest('id')->paginate(10)->withQueryString(),
            'filter' => $filter,
            'search' => $search,
            'jenisOptions' => SuratDokumen::JENIS_OPTIONS,
            'counts' => [
                'yesterday' => SuratRekap::query()->whereDate('tanggal_kegiatan', today()->subDay())->count(),
                'today' => SuratRekap::query()->whereDate('tanggal_kegiatan', today())->count(),
                'tomorrow' => SuratRekap::query()->whereDate('tanggal_kegiatan', today()->addDay())->count(),
                'waiting' => SuratRekap::query()->where('status_review', 'menunggu')->count(),
            ],
            'tomorrowItems' => SuratRekap::query()->whereDate('tanggal_kegiatan', today()->addDay())->get(),
        ]);
    }
}
