<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-slate-800">Kelola Santri</h2>
            <a href="{{ route('santri.create') }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Tambah Santri</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash-message />

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">NISN</th>
                            <th class="px-4 py-3">Kelas</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($santri as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-800">{{ $item->user->name }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->user->email }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->nisn }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->kelas }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('santri.edit', $item) }}" class="text-emerald-700 hover:text-emerald-800">Edit</a>
                                        <form method="POST" action="{{ route('santri.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-700" onclick="return confirm('Hapus data santri ini?')">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada data santri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $santri->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
