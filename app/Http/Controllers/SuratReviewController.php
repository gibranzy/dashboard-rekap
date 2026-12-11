<?php

namespace App\Http\Controllers;

use App\Models\SuratRekap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuratReviewController extends Controller
{
    /**
     * Update the human review status and follow-up instructions for a letter recap.
     */
    public function __invoke(Request $request, SuratRekap $rekap): RedirectResponse
    {
        $validated = $request->validate([
            'status_review' => ['required', 'in:menunggu,diterima,ditolak'],
            'perlakuan' => ['nullable', 'string', 'max:2000'],
        ]);

        $rekap->update([
            'status_review' => $validated['status_review'],
            'perlakuan' => $validated['perlakuan'] ?? null,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', "Peninjauan untuk surat {$rekap->no_surat} berhasil disimpan.");
    }
}
