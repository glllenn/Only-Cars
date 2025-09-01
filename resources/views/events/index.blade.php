@extends('layouts.main')
@section('title', 'Events - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl lg:text-4xl font-semibold">Events</h1>
      <a href="{{ route('events.create') }}"
         class="px-4 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20 transition">
        + Tambah Event
      </a>
    </div>

    @if(session('success'))
      <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    @if ($events->count())
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($events as $event)
          <div class="bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 hover:border-white/20 transition" data-aos="fade-up">
            <a href="{{ route('events.show', $event) }}">
              <img src="{{ $event->cover_image ? asset('storage/'.$event->cover_image) : asset('img/placeholder.jpg') }}"
                   alt="{{ $event->title }}" class="w-full h-44 object-cover">
            </a>
            <div class="p-5 space-y-2">
              <a href="{{ route('events.show', $event) }}" class="block">
                <h3 class="text-lg font-medium hover:underline">{{ $event->title }}</h3>
              </a>
              <p class="text-sm text-gray-300">
                {{ $event->date->format('d M Y') }} • {{ $event->location }}
              </p>
              <div class="flex items-center gap-3 pt-3">
                <a href="{{ route('events.edit', $event) }}"
                   class="px-3 py-1.5 text-sm rounded-md border border-white/20 bg-white/5 hover:bg-white/10">
                  Edit
                </a>
                <form action="{{ route('events.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus event ini?');" class="inline">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="px-3 py-1.5 text-sm rounded-md border border-red-500/30 text-red-300 bg-red-500/10 hover:bg-red-500/20">
                    Hapus
                  </button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-8">
        {{ $events->links() }}
      </div>
    @else
      <p class="text-gray-400">Belum ada event.</p>
    @endif
  </div>
</section>
@endsection
