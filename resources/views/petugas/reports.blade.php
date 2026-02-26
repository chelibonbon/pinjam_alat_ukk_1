@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')
@section('page-description', 'Generate dan download laporan sistem')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Report Types -->
 <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 max-w-4xl mx-auto">
        
        <!-- Peminjaman Report -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-handshake text-white text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-white">Laporan Peminjaman</h3>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Laporan lengkap semua transaksi peminjaman dengan status dan biaya</p>
                <form method="POST" action="{{ route('petugas.reports.print') }}" target="_blank">
                    @csrf
                    <input type="hidden" name="type" value="peminjaman">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                            <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="all">Semua Waktu</option>
                                <option value="today">Hari Ini</option>
                                <option value="week">Minggu Ini</option>
                                <option value="month">Bulan Ini</option>
                                <option value="year">Tahun Ini</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div id="customDateRange" class="hidden space-y-2">
                            <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Dari">
                            <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Sampai">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Semua Status</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="borrowed">Borrowed</option>
                                <option value="returned">Returned</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>Generate PDF
                            </button>
                            <button type="button" onclick="exportExcel('peminjaman')" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Pengembalian Report -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-undo text-white text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-white">Laporan Pengembalian</h3>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Laporan semua pengembalian dengan denda keterlambatan</p>
                <form method="POST" action="{{ route('petugas.reports.print') }}" target="_blank">
                    @csrf
                    <input type="hidden" name="type" value="pengembalian">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                            <select name="date_range" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="all">Semua Waktu</option>
                                <option value="today">Hari Ini</option>
                                <option value="week">Minggu Ini</option>
                                <option value="month">Bulan Ini</option>
                                <option value="year">Tahun Ini</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div id="customDateRange2" class="hidden space-y-2">
                            <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="Dari">
                            <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" placeholder="Sampai">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="">Semua Status</option>
                                <option value="processed">Sudah Diproses</option>
                                <option value="pending">Menunggu Proses</option>
                            </select>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>Generate PDF
                            </button>
                            <button type="button" onclick="exportExcel('pengembalian')" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Financial Report -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
            <div class="bg-gradient-to-r from-teal-500 to-teal-600 px-6 py-4">
                <div class="flex items-center">
                    <i class="fas fa-chart-line text-white text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-white">Laporan Keuangan</h3>
                </div>
            </div>
            <div class="p-6">
                <p class="text-gray-600 mb-4">Ringkasan pendapatan dan statistik keuangan</p>
                <form method="POST" action="{{ route('petugas.reports.print') }}" target="_blank">
                    @csrf
                    <input type="hidden" name="type" value="financial">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Period</label>
                            <select name="period" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500">
                                <option value="month">Bulan Ini</option>
                                <option value="quarter">Quarter Ini</option>
                                <option value="year">Tahun Ini</option>
                                <option value="custom">Custom Period</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-pdf mr-2"></i>Generate PDF
                            </button>
                            <button type="button" onclick="exportExcel('financial')" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-file-excel mr-2"></i>Export Excel
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    <!-- Quick Stats -->
   
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle custom date range visibility
    const dateRangeSelects = document.querySelectorAll('select[name="date_range"]');
    const customDateRanges = [
        document.getElementById('customDateRange'),
        document.getElementById('customDateRange2')
    ];
    
    dateRangeSelects.forEach((select, index) => {
        select.addEventListener('change', function() {
            if (this.value === 'custom' && customDateRanges[index]) {
                customDateRanges[index].classList.remove('hidden');
            } else if (customDateRanges[index]) {
                customDateRanges[index].classList.add('hidden');
            }
        });
    });
});

function exportExcel(type) {
    // Find the parent form based on the type
    const forms = document.querySelectorAll('form');
    let targetForm = null;
    
    forms.forEach(form => {
        const hiddenInput = form.querySelector('input[type="hidden"][name="type"]');
        if (hiddenInput && hiddenInput.value === type) {
            targetForm = form;
        }
    });
    
    if (!targetForm) {
        alert('Form not found for type: ' + type);
        return;
    }
    
    // Create a new form for export
    const exportForm = document.createElement('form');
    exportForm.method = 'POST';
    exportForm.action = '{{ route("petugas.reports.export") }}';
    
    // Add CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken.getAttribute('content');
        exportForm.appendChild(csrfInput);
    }
    
    // Copy all form data
    const formData = new FormData(targetForm);
    for (let [key, value] of formData.entries()) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        exportForm.appendChild(input);
    }
    
    // Submit the form
    document.body.appendChild(exportForm);
    exportForm.submit();
    document.body.removeChild(exportForm);
}
</script>
@endsection
