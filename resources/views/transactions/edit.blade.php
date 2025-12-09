<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Transaksi</h2>
                <p class="text-sm text-gray-500">Perbarui data transaksi kas.</p>
            </div>
            <a href="{{ route('transactions.index', ['start_date' => $startDate, 'end_date' => $endDate, 'person_id' => request()->input('person_id')]) }}"
                class="inline-flex items-center px-3 py-2 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-100 text-sm">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" value="{{ $endDate }}">

                    <div>
                        <label class="block text-xs text-gray-500 mb-1" for="person_id">Nama</label>
                        <select id="person_id" name="person_id"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                            <option value="">Pilih nama</option>
                            @foreach ($people as $person)
                                <option value="{{ $person->id }}" @selected(old('person_id', $transaction->person_id) == $person->id)>{{ $person->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1" for="date">Tanggal</label>
                            <input type="date" id="date" name="date" value="{{ old('date', $transaction->date->toDateString()) }}"
                                class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1" for="amount">Jumlah (Rp)</label>
                            <input type="number" id="amount" name="amount" value="{{ old('amount', $transaction->amount) }}" min="0"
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
                                <option value="{{ $category->id }}" @selected(old('category_id', $transaction->category_id) == $category->id)>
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
                            placeholder="Opsional: catatan singkat">{{ old('description', $transaction->description) }}</textarea>
                    </div>
                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('transactions.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                            class="px-4 py-2 rounded-md border border-gray-200 text-gray-700 hover:bg-gray-100 text-sm">
                            Batal
                        </a>
                        <x-primary-button>
                            Simpan Perubahan
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
