<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kategori</h2>
                <p class="text-sm text-gray-500">Kelola master kategori pemasukan & pengeluaran.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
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

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Tambah Kategori</h3>
                <form action="{{ route('categories.store') }}" method="POST" class="grid gap-4 md:grid-cols-3">
                    @csrf
                    <div class="md:col-span-2">
                        <label class="block text-xs text-gray-500 mb-1" for="name">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Contoh: Transport"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1" for="type">Tipe</label>
                        <select name="type" id="type"
                            class="w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-3 py-2 shadow-inner bg-white" required>
                            <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                            <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <x-primary-button>Tambah</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Daftar Kategori</h3>
                    <span class="text-sm text-gray-500">{{ $categories->total() }} data</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 text-sm text-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Nama</th>
                                <th class="px-4 py-3 text-left font-semibold">Tipe</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $category->name }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                            {{ $category->type === 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                            {{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-2">
                                        <form action="{{ route('categories.update', $category) }}" method="POST" class="inline-flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $category->name }}"
                                                class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-2 py-1 shadow-inner bg-white w-40">
                                            <select name="type"
                                                class="rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm px-2 py-1 shadow-inner bg-white">
                                                <option value="income" @selected($category->type === 'income')>Pemasukan</option>
                                                <option value="expense" @selected($category->type === 'expense')>Pengeluaran</option>
                                            </select>
                                            <x-primary-button class="px-3 py-1.5">Simpan</x-primary-button>
                                        </form>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus kategori ini?')"
                                                class="inline-flex items-center px-3 py-1.5 rounded-md border border-rose-200 text-rose-700 hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
