@extends('layouts.main')
@section('title', 'Merchandise - OnlyCars')

@section('content')
<section class="min-h-screen bg-black text-white py-16">
  <div class="container mx-auto px-6">
    <div class="flex items-center justify-between mb-8">
      <h1 class="text-3xl lg:text-4xl font-semibold">Merchandise</h1>
      <a href="{{ route('merchandises.create') }}"
         class="px-4 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-white/20 transition">
        + Tambah Merchandise
      </a>
    </div>

    @if(session('success'))
      <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
        {{ session('success') }}
      </div>
    @endif

    @if ($merchandises->count())
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($merchandises as $merch)
          <div class="bg-zinc-900 rounded-2xl overflow-hidden border border-white/10 hover:border-white/20 transition" data-aos="fade-up">
            <img src="{{ $merch->image_merch ? asset('storage/'.$merch->image_merch) : asset('img/placeholder.jpg') }}"
                 alt="{{ $merch->name }}" class="w-full h-44 object-cover">

            <div class="p-5 space-y-2">
              <h3 class="text-lg font-medium">{{ $merch->name }}</h3>
              <p class="text-sm text-gray-300">{{ $merch->description ?? 'Tidak ada deskripsi' }}</p>
              <p class="text-emerald-400 font-semibold">Rp {{ number_format($merch->price, 0, ',', '.') }}</p>

              <div class="flex items-center gap-3 pt-3">
                <a href="{{ route('merchandises.edit', $merch) }}"
                   class="px-3 py-1.5 text-sm rounded-md border border-white/20 bg-white/5 hover:bg-white/10">
                  Edit
                </a>
                <form action="{{ route('merchandises.destroy', $merch) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus merchandise ini?');" class="inline">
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
        {{ $merchandises->links() }}
      </div>
    @else
      <p class="text-gray-400">Belum ada merchandise.</p>
    @endif
  </div>
</section>
@endsection
