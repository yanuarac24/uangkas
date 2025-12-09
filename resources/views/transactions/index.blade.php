<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Transaksi Kas
                </h2>
                <p class="text-sm text-gray-500">Pencatatan pemasukan & pengeluaran.</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <form action="{{ route('transactions.export') }}" method="GET" class="flex items-center gap-2 flex-wrap">
                    <input type="hidden" name="start_date" value="{{ $startDate->toDateString() }}">
                    <input type="hidden" name="end_date" value="{{ $endDate->toDateString() }}">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="category_id" value="{{ $categoryId }}">
                    <input type="hidden" name="person_id" value="{{ $personId }}">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <x-primary-button>Export Excel</x-primary-button>
                </form>
                <form action="{{ route('transactions.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 flex-wrap">
                    @csrf
                    <input type="file" name="file" accept=".xlsx,.csv,.ods"
                        class="text-sm text-gray-700 border border-gray-300 rounded-md px-2 py-1 shadow-sm bg-white focus:ring-indigo-500 focus:border-indigo-500 w-full sm:w-auto"
                        required>
                    <x-secondary-button>Import</x-secondary-button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-4 lg:px-8 space-y-6 w-full">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                    <div class="font-semibold mb-1">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200 w-full">
                <div class="border-b border-gray-200 px-6 py-4 flex flex-col gap-4">
                    <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                        <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-wrap items-end gap-3 flex-1">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="start_date">Mulai</label>
                                <input type="date" id="start_date" name="start_date" value="{{ $startDate->toDateString() }}"
                                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white"
                                    aria-describedby="startDateHelp">
                                <p id="startDateHelp" class="text-[11px] text-gray-500 mt-1">Tanggal awal filter.</p>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="end_date">Selesai</label>
                                <input type="date" id="end_date" name="end_date" value="{{ $endDate->toDateString() }}"
                                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white"
                                    aria-describedby="endDateHelp">
                                <p id="endDateHelp" class="text-[11px] text-gray-500 mt-1">Tanggal akhir filter.</p>
                            </div>
                            <div class="flex-1 min-w-[200px]">
                                <label class="block text-xs text-gray-500 mb-1" for="search">Cari</label>
                                <input type="text" id="search" name="search" value="{{ $search }}"
                                    placeholder="Cari nama atau deskripsi..."
                                    class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="category_id">Kategori</label>
                                <select id="category_id" name="category_id"
                                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white min-w-[160px]">
                                    <option value="">Semua</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected($categoryId == $category->id)>
                                            {{ ucfirst($category->type) }} - {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="type">Tipe</label>
                                <select id="type" name="type"
                                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white">
                                    <option value="">Semua</option>
                                    <option value="income" @selected($type === 'income')>Pemasukan</option>
                                    <option value="expense" @selected($type === 'expense')>Pengeluaran</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="person_id">Nama</label>
                                <select id="person_id" name="person_id"
                                    class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white min-w-[160px]">
                                    <option value="">Semua</option>
                                    @foreach ($people as $person)
                                        <option value="{{ $person->id }}" @selected($personId == $person->id)>{{ $person->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <x-primary-button class="h-[42px]">Terapkan</x-primary-button>
                        </form>
                    </div>
                    <div class="grid md:grid-cols-3 gap-4">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                            <div class="text-xs text-gray-500">Total Pemasukan</div>
                            <div class="text-2xl font-semibold text-emerald-700 mt-1">Rp {{ number_format($incomeTotal, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                            <div class="text-xs text-gray-500">Total Pengeluaran</div>
                            <div class="text-2xl font-semibold text-rose-700 mt-1">Rp {{ number_format($expenseTotal, 0, ',', '.') }}</div>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-4">
                            <div class="text-xs text-gray-500">Saldo</div>
                            <div class="text-2xl font-semibold text-gray-900 mt-1">Rp {{ number_format($balance, 0, ',', '.') }}</div>
                        </div>
                    </div>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-sm font-semibold text-gray-700 mb-2">Perbandingan Pemasukan vs Pengeluaran</div>
                            <canvas id="cashChart" height="160"></canvas>
                        </div>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-sm font-semibold text-gray-700 mb-2">Grafik Bulanan</div>
                            <canvas id="monthlyChart" height="160"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1 min-w-0">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 w-full">
                        <h3 class="text-lg font-semibold mb-4">Tambah Transaksi</h3>
                        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="start_date" value="{{ $startDate->toDateString() }}">
                            <input type="hidden" name="end_date" value="{{ $endDate->toDateString() }}">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="person_id">Nama</label>
                                <select id="person_id" name="person_id"
                                    class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                                    <option value="">Pilih nama</option>
                                    @foreach ($people as $person)
                                        <option value="{{ $person->id }}" @selected(old('person_id') == $person->id)>{{ $person->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1" for="date">Tanggal</label>
                                    <input type="date" id="date" name="date" value="{{ old('date', now()->toDateString()) }}"
                                        class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1" for="amount">Jumlah (Rp)</label>
                                    <input type="number" id="amount" name="amount" value="{{ old('amount') }}" min="0"
                                        placeholder="cth: 150000"
                                        class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="category_id">Kategori</label>
                                <select id="category_id" name="category_id"
                                    class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ ucfirst($category->type) }} - {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-gray-500 mt-1">Tipe otomatis mengikuti kategori.</p>
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1" for="description">Deskripsi</label>
                                <textarea id="description" name="description" rows="3"
                                    class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white"
                                    placeholder="Opsional: catatan singkat">{{ old('description') }}</textarea>
                            </div>
                            <x-primary-button class="w-full justify-center">Simpan</x-primary-button>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden w-full">
                        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-semibold">Daftar Transaksi</h3>
                                <p class="text-xs text-gray-500">Range: {{ $startDate->toDateString() }} s.d. {{ $endDate->toDateString() }}</p>
                            </div>
                            <span class="text-sm text-gray-500">{{ $transactions->total() }} data</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50 text-sm text-gray-600">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                                        <th class="px-4 py-3 text-left font-semibold">Jumlah</th>
                                        <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                                        <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-sm">
                                    @forelse ($transactions as $transaction)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium text-gray-900">{{ $transaction->name }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $transaction->date->toDateString() }}</td>
                                            <td class="px-4 py-3 text-gray-900">
                                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                                    {{ $transaction->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                    {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-gray-700">
                                                @if ($transaction->category)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 text-xs font-semibold">
                                                        {{ $transaction->category->name }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                {{ $transaction->description ?: '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-right space-x-2">
                                                <a href="{{ route('transactions.edit', ['transaction' => $transaction->id, 'start_date' => $startDate->toDateString(), 'end_date' => $endDate->toDateString(), 'search' => $search, 'category_id' => $categoryId, 'person_id' => $personId, 'type' => $type]) }}"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-100">
                                                    Edit
                                                </a>
                                                <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="start_date" value="{{ $startDate->toDateString() }}">
                                                    <input type="hidden" name="end_date" value="{{ $endDate->toDateString() }}">
                                                    <input type="hidden" name="search" value="{{ $search }}">
                                                    <input type="hidden" name="category_id" value="{{ $categoryId }}">
                                                    <input type="hidden" name="type" value="{{ $type }}">
                                                    <input type="hidden" name="person_id" value="{{ $personId }}">
                                                    <button type="submit" onclick="return confirm('Hapus transaksi ini?')"
                                                        class="inline-flex items-center px-3 py-1.5 rounded-md border border-rose-200 text-rose-700 hover:bg-rose-50">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada transaksi pada filter ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $transactions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Chart) {
                    console.error('Chart.js belum termuat');
                    return;
                }

                const ctx = document.getElementById('cashChart');
                const monthlyCtx = document.getElementById('monthlyChart');
                if (!ctx || !monthlyCtx) return;

                const income = {{ $incomeTotal }};
                const expense = {{ $expenseTotal }};

                const monthLabels = @json($chartMonths);
                const monthIncome = @json($chartIncome);
                const monthExpense = @json($chartExpense);

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pemasukan', 'Pengeluaran'],
                        datasets: [{
                            data: [income, expense],
                            backgroundColor: ['#22c55e', '#ef4444'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        plugins: {
                            legend: {
                                position: 'bottom',
                            },
                        },
                    }
                });

                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: monthLabels,
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: monthIncome,
                                backgroundColor: '#22c55e',
                                borderRadius: 6,
                            },
                            {
                                label: 'Pengeluaran',
                                data: monthExpense,
                                backgroundColor: '#ef4444',
                                borderRadius: 6,
                            }
                        ],
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (value) => 'Rp ' + new Intl.NumberFormat('id-ID').format(value)
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const label = ctx.dataset.label || '';
                                        return `${label}: Rp ${new Intl.NumberFormat('id-ID').format(ctx.raw)}`;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
