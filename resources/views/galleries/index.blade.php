@extends('layouts.main')
@section('title', 'Galleries - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl lg:text-4xl font-semibold">Galleries</h1>
      <a href="{{ route('galleries.create') }}"
         class="px-4 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20 transition">
        + Tambah Gallery
      </a>
    </div>

    @if(session('success'))
      <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    @if ($galleries->count())
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($galleries as $gallery)
          <div class="bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 hover:border-white/20 transition" data-aos="fade-up">
            <a href="{{ route('galleries.show', $gallery) }}">
              <img src="{{ $gallery->image ? asset('storage/'.$gallery->image) : asset('img/placeholder.jpg') }}"
                   alt="{{ $gallery->title }}" class="w-full h-44 object-cover">
            </a>
            <div class="p-5 space-y-2">
              <a href="{{ route('galleries.show', $gallery) }}" class="block">
                <h3 class="text-lg font-medium hover:underline">{{ $gallery->title }}</h3>
              </a>
              <p class="text-sm text-gray-300">
                {{ $gallery->description ?? 'Tidak ada deskripsi' }}
              </p>
              <div class="flex items-center gap-3 pt-3">
                <a href="{{ route('galleries.edit', $gallery) }}"
                   class="px-3 py-1.5 text-sm rounded-md border border-white/20 bg-white/5 hover:bg-white/10">
                  Edit
                </a>
                <form action="{{ route('galleries.destroy', $gallery) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus gallery ini?');" class="inline">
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
        {{ $galleries->links() }}
      </div>
    @else
      <p class="text-gray-400">Belum ada gallery.</p>
    @endif
  </div>
</section>
@endsection
