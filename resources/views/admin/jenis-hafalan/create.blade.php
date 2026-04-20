<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800">Tambah Jenis Hafalan</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <form method="POST" action="{{ route('jenis-hafalan.store') }}" class="space-y-6">
                    @csrf
                    @include('admin.jenis-hafalan.form')
                    <div class="flex items-center gap-3">
                        <x-primary-button>Simpan Jenis</x-primary-button>
                        <a href="{{ route('jenis-hafalan.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
