@extends('layouts.main')
@section('title', $merchandise->name.' - Merchandise')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6 max-w-5xl">
    @if(session('success'))
      <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-8 items-start">
      {{-- Foto merchandise --}}
      <div class="rounded-2xl overflow-hidden border border-white/10" data-aos="zoom-in">
        <img src="{{ $merchandise->image_merch ? asset('storage/'.$merchandise->image_merch) : asset('img/placeholder.jpg') }}"
             alt="{{ $merchandise->name }}" class="w-full h-[420px] object-cover">
      </div>

      {{-- Detail merchandise --}}
      <div class="space-y-4" data-aos="fade-left">
        <h1 class="text-3xl lg:text-4xl font-semibold">{{ $merchandise->name }}</h1>

        {{-- Price --}}
        <p class="text-xl text-emerald-400 font-medium">
          Rp {{ number_format($merchandise->price, 0, ',', '.') }}
        </p>

        {{-- Created date --}}
        @if ($merchandise->created_at)
          <p class="text-gray-300">
            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 mr-2">
              Dibuat: {{ $merchandise->created_at->format('d M Y') }}
            </span>
          </p>
        @endif

        {{-- Description --}}
        <p class="text-gray-200 leading-relaxed">{{ $merchandise->description }}</p>

        {{-- Action buttons --}}
        <div class="flex items-center gap-3 pt-4">
          <a href="{{ route('merchandise.edit', $merchandise) }}"
             class="px-4 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20">
            Edit
          </a>

          <form action="{{ route('merchandise.destroy', $merchandise) }}" method="POST"
                onsubmit="return confirm('Yakin hapus merchandise ini?');">
            @csrf @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-500/30 text-red-300 bg-red-500/10 hover:bg-red-500/20">
              Hapus
            </button>
          </form>

          <a href="{{ route('merchandise.index') }}"
             class="ml-auto px-4 py-2 rounded-lg border border-white/15 hover:bg-white/10">
            Kembali
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
