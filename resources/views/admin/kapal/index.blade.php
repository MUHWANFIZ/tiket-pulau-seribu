@extends('layouts.app')

@section('title', 'Data Kapal')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Master Data Kapal</h1>
        <a href="{{ route('admin.kapal.create') }}" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-4 py-2.5 rounded-xl hover:bg-brand-hover transition">+ Tambah Kapal</a>
    </div>

    <div class="bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] uppercase bg-navy text-text-muted">
                    <tr>
                        <th class="px-4 py-3">Nama Kapal</th>
                        <th class="px-4 py-3">Jenis Kapal</th>
                        <th class="px-4 py-3 text-center">Kapasitas Maks</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($kapalList as $kapal)
                        <tr>
                            <td class="px-4 py-3 font-bold text-white">{{ $kapal->nama_kapal }}</td>
                            <td class="px-4 py-3 text-text-muted">{{ $kapal->jenis_kapal }}</td>
                            <td class="px-4 py-3 text-center font-bold text-brand-yellow tabular-nums">{{ $kapal->kapasitas_maks }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.kapal.edit', $kapal) }}" class="text-xs font-bold text-brand-yellow hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.kapal.destroy', $kapal) }}" class="inline" onsubmit="return confirm('Hapus data kapal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-red-400 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $kapalList->links() }}</div>
</div>
@endsection
