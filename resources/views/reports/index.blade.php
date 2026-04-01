@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Laporan Tugas</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ringkasan progres tugas dan export data ke Excel atau PDF.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">Total Tugas</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">Selesai</p>
            <p class="mt-2 text-3xl font-bold text-green-600">{{ $stats['completed'] }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-sm text-gray-500 dark:text-gray-400">Terlambat</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['overdue'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Export Excel</h2>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Cocok untuk pengolahan data lanjutan, filter manual, atau dibagikan sebagai spreadsheet.
            </p>
            <a href="{{ route('reports.export.excel') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700">
                Download Excel
            </a>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="font-semibold text-gray-900 dark:text-white">Export PDF</h2>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                Cocok untuk arsip, lampiran, atau laporan siap cetak dengan format yang lebih rapi.
            </p>
            <a href="{{ route('reports.export.pdf') }}"
               class="mt-5 inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-rose-700">
                Download PDF
            </a>
        </div>
    </div>

</div>
@endsection
