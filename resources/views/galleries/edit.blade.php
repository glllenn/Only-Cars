@extends('layouts.main')
@section('title', 'Edit Gallery - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6 max-w-3xl">
    <h1 class="text-3xl font-semibold mb-8">Edit Gallery</h1>

    {{-- Error message --}}
    @if ($errors->any())
      <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 text-red-200 px-4 py-3">
        <ul class="list-disc list-inside">
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form --}}
    <form action="{{ route('galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data"
          class="bg-zinc-900/80 border border-white/10 rounded-2xl p-6 space-y-5" data-aos="fade-up">
    @csrf 
    @method('PUT')


      {{-- Title --}}
      <div>
        <label class="block text-sm mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
               class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">
      </div>

      {{-- Description --}}
      <div>
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="6"
                  class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 focus:outline-none focus:border-white/40">{{ old('description', $gallery->description) }}</textarea>
      </div>

      {{-- Current Image --}}
      <div>
        <label class="block text-sm mb-1">Gambar Saat Ini</label>
        <img class="w-full max-h-64 object-cover rounded-lg border border-white/10 mb-3"
             src="{{ $gallery->image ? asset('storage/'.$gallery->image) : asset('img/placeholder.jpg') }}"
             alt="gallery">
        
        {{-- Upload new image --}}
        <label class="block text-sm mb-1">Ganti Image (opsional)</label>
        <input type="file" name="image"
               class="w-full bg-black/40 border border-white/15 rounded-lg px-3 py-2 
                      file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 
                      file:bg-white/10 file:text-white hover:file:bg-white/20">
      </div>

      {{-- Action buttons --}}
      <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="px-5 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20 transition">
          Update
        </button>
        <a href="{{ route('galleries.show', $gallery) }}" 
           class="px-5 py-2 rounded-lg border border-white/15 hover:bg-white/10">
          Batal
        </a>
      </div>
    </form>
  </div>
</section>
@endsection
