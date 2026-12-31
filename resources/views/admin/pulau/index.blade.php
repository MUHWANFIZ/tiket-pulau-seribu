@extends('layouts.app')

@section('title', 'Data Pulau')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-xl font-bold uppercase tracking-wide text-brand-yellow">Master Data Pulau</h1>
        <a href="{{ route('admin.pulau.create') }}" class="bg-brand-yellow text-navy font-bold uppercase text-xs px-4 py-2.5 rounded-xl hover:bg-brand-hover transition">+ Tambah Pulau</a>
    </div>

    <div class="bg-navy-elevated border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-[11px] uppercase bg-navy text-text-muted">
                    <tr>
                        <th class="px-4 py-3">Nama Pulau</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Dermaga Asal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($pulauList as $pulau)
                        <tr>
                            <td class="px-4 py-3 font-bold text-white">{{ $pulau->nama_pulau }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-text-muted">{{ $pulau->slug }}</td>
                            <td class="px-4 py-3 text-brand-yellow font-semibold">{{ $pulau->dermaga_asal }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.pulau.edit', $pulau) }}" class="text-xs font-bold text-brand-yellow hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.pulau.destroy', $pulau) }}" class="inline" onsubmit="return confirm('Hapus data pulau ini?')">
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

    <div class="mt-5">{{ $pulauList->links() }}</div>
</div>
@endsection
