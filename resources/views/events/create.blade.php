@extends('layouts.main')
@section('title', 'Tambah Event - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6 max-w-3xl">
    <h1 class="text-3xl font-semibold mb-8">Tambah Event</h1>

    @if ($errors->any())
      <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 text-red-200 px-4 py-3">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-zinc-900/80 border border-white/10 rounded-2xl p-6 space-y-5" data-aos="fade-up">
      @csrf

      <div>
        <label class="block text-sm mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title') }}"
               class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm mb-1">Date</label>
          <input type="date" name="date" value="{{ old('date') }}"
                 class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">
        </div>
        <div>
          <label class="block text-sm mb-1">Location</label>
          <input type="text" name="location" value="{{ old('location') }}"
                 class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">
        </div>
      </div>

      <div>
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="6"
                  class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">{{ old('description') }}</textarea>
      </div>

      <div>
        <label class="block text-sm mb-1">Cover Image</label>
        <input type="file" name="cover_image"
               class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-white/10 file:text-white hover:file:bg-white/20">
        <p class="text-xs text-gray-400 mt-1">jpg, jpeg, png, webp • max 2MB</p>
      </div>

      <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="px-5 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20 transition">
          Simpan
        </button>
        <a href="{{ route('events.index') }}" class="px-5 py-2 rounded-lg border border-white/15 hover:bg-white/10">
          Batal
        </a>
      </div>
    </form>
  </div>
</section>
@endsection
