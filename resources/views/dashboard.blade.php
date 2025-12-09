<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
            <p class="text-sm text-gray-500">Ringkasan kas bulan berjalan.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid md:grid-cols-3 gap-4">
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                    <div class="text-xs text-gray-500">Total Pemasukan</div>
                    <div class="text-2xl font-semibold text-emerald-700 mt-1">Rp {{ number_format($income, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                    <div class="text-xs text-gray-500">Total Pengeluaran</div>
                    <div class="text-2xl font-semibold text-rose-700 mt-1">Rp {{ number_format($expense, 0, ',', '.') }}</div>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                    <div class="text-xs text-gray-500">Saldo</div>
                    <div class="text-2xl font-semibold text-gray-900 mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Grafik Bulanan</div>
                    <canvas id="dashboardMonthly" height="180"></canvas>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
                    <div class="text-sm font-semibold text-gray-700 mb-2">Transaksi Terbaru</div>
                    <ul class="divide-y divide-gray-200">
                        @forelse ($latest as $item)
                            <li class="py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $item->person->name ?? $item->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->date->toDateString() }} • {{ $item->category->name ?? '-' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-semibold {{ $item->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $item->type === 'income' ? '+ ' : '- ' }}Rp {{ number_format($item->amount, 0, ',', '.') }}
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="py-4 text-center text-gray-500">Belum ada transaksi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) return;
                const ctx = document.getElementById('dashboardMonthly');
                const labels = @json($months);
                const income = @json($chartIncome);
                const expense = @json($chartExpense);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            { label: 'Pemasukan', data: income, backgroundColor: '#22c55e', borderRadius: 6 },
                            { label: 'Pengeluaran', data: expense, backgroundColor: '#ef4444', borderRadius: 6 },
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: { beginAtZero: true, ticks: { callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v) } }
                        },
                        plugins: { legend: { position: 'bottom' } }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
