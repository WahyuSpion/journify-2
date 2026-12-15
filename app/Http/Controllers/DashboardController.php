<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalJournals = 0;
        $monthlyJournals = 0;
        $recentJournals = collect();

        // Sesuaikan nama model jika model jurnal kamu bukan App\Models\Journal
        $journalModel = class_exists(\App\Models\Journal::class)
            ? \App\Models\Journal::class
            : null;

        if ($journalModel) {
            $instance = new $journalModel;
            $table = $instance->getTable();

            $totalJournals = $journalModel::count();

            // Hitung jurnal bulan ini jika ada kolom tanggal atau created_at
            if (Schema::hasColumn($table, 'tanggal')) {
                $monthlyJournals = $journalModel::whereYear('tanggal', now()->year)
                    ->whereMonth('tanggal', now()->month)
                    ->count();
            } elseif (Schema::hasColumn($table, 'created_at')) {
                $monthlyJournals = $journalModel::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->count();
            } else {
                $monthlyJournals = $totalJournals;
            }

            // Ambil 5 jurnal terbaru sesuai kolom pengurutan yang tersedia
            if (Schema::hasColumn($table, 'tanggal')) {
                $recentJournals = $journalModel::orderByDesc('tanggal')
                    ->latest('id')
                    ->take(5)
                    ->get();
            } else {
                $recentJournals = $journalModel::latest()
                    ->take(5)
                    ->get();
            }
        }

        // Hitung estimasi jam mengajar (misalnya 2 JTM per jurnal jika belum ada kolom khusus)
        $totalHours = ($totalJournals * 2) . ' JTM';

        return view('dashboard', [
            'totalJournals' => $totalJournals,
            'monthlyJournals' => $monthlyJournals,
            'totalHours' => $totalHours,
            'recentJournals' => $recentJournals,
        ]);
    }
}
