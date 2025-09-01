@extends('layouts.main')
@section('title', $event->title.' - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6 max-w-5xl">
    @if(session('success'))
      <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-8 items-start">
      <div class="rounded-2xl overflow-hidden border border-white/10" data-aos="zoom-in">
        <img src="{{ $event->cover_image ? asset('storage/'.$event->cover_image) : asset('img/placeholder.jpg') }}"
             alt="{{ $event->title }}" class="w-full h-[420px] object-cover">
      </div>

      <div class="space-y-4" data-aos="fade-left">
        <h1 class="text-3xl lg:text-4xl font-semibold">{{ $event->title }}</h1>
        <p class="text-gray-300">
          <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 mr-2">
            {{ $event->date->format('d M Y') }}
          </span>
          <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20">
            {{ $event->location }}
          </span>
        </p>
        <p class="text-gray-200 leading-relaxed">{{ $event->description }}</p>

        <div class="flex items-center gap-3 pt-4">
          <a href="{{ route('events.edit', $event) }}"
             class="px-4 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20">Edit</a>

          <form action="{{ route('events.destroy', $event) }}" method="POST"
                onsubmit="return confirm('Yakin hapus event ini?');">
            @csrf @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-500/30 text-red-300 bg-red-500/10 hover:bg-red-500/20">
              Hapus
            </button>
          </form>

          <a href="{{ route('events.index') }}" class="ml-auto px-4 py-2 rounded-lg border border-white/15 hover:bg-white/10">
            Kembali
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
