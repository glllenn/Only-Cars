@extends('layouts.main')

@section('title', 'Welcome - OnlyCars')

@section('content')

{{-- <!-- Hero Section -->
<section class="relative w-full h-screen text-white">
  <div class="absolute inset-0">
    <video autoplay loop muted playsinline class="w-full h-full object-cover">
      <source src="{{ asset('video/beneraja.mp4') }}" type="video/mp4">
      Browser kamu tidak mendukung video.
    </video>
    <div class="absolute inset-0 bg-black/40"></div>
  </div> --}}

  <div class="relative z-10 h-full flex flex-col md:flex-row items-center md:items-start justify-center md:justify-between px-6 lg:px-20">
    <div class="max-w-xl space-y-4 md:mt-32" data-aos="fade-right">
      <h1 class="text-4xl lg:text-6xl font-semibold" data-aos="fade-up">Experience the future of Transportation </h1>
      <div class="flex space-x-3" data-aos="fade-up" data-aos-delay="200">
        <span class="px-4 py-1 rounded-full border border-white/50 bg-white/10 text-sm">From 1200 AED</span>
        <span class="px-4 py-1 rounded-full border border-white/50 bg-white/10 text-sm">SPORT CAR</span>
      </div>
      <p class="text-gray-200 text-sm leading-relaxed" data-aos="fade-up" data-aos-delay="400">
        Our fleet consist of high-performance vehicles designed to deliver an exhilarating driving experience. Whether you're looking for a sleek coupe or a powerful convertible, we have the perfect car to match your style and needs.
        We offer flexible rental options, including daily, weekly, and monthly rates, to suit your schedule. Our commitment to exceptional customer service ensures that your rental experience is seamless from start to finish.
      </p>
    </div>

    <div class="flex flex-col space-y-4 mt-10 md:mt-32">
      <div class="overflow-hidden rounded-xl" data-aos="zoom-in">
        <img src="img/anjay1.jpg" class="w-64 h-32 object-cover hover:scale-105 transition" alt="Interior">
    </div>
      <div class="overflow-hidden rounded-xl" data-aos="zoom-in" data-aos-delay="200">
        <img src="img/anjay2.jpg" class="w-64 h-32 object-cover hover:scale-105 transition" alt="On Road">
      </div>
      <div class="overflow-hidden rounded-xl" data-aos="zoom-in" data-aos-delay="400">
        <img src="img/anjay3.jpg" class="w-64 h-32 object-cover hover:scale-105 transition" alt="Night View">
      </div>

      <button 
        class="mt-2 px-5 py-2 flex items-center justify-center space-x-2 rounded-xl border border-white/50 bg-white/10 hover:bg-white/20 transition text-sm"
        data-aos="fade-up" data-aos-delay="600">
        <span>Book a Car</span>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-4 h-4">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
        </svg>
      </button>
    </div>
  </div>
</section>

<!-- Profil Komunitas -->
<section class="py-20 bg-black text-white">
  <div class="container mx-auto px-6 max-w-6xl">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      
      <!-- Teks Profil -->
      <div class="space-y-6" data-aos="fade-right">
        <h2 class="text-3xl font-bold mb-4">About Community</h2>
        <p class="text-gray-300 leading-relaxed text-justify">
         OnlyCars is a community of automotive enthusiasts founded in 2022. We promote a spirit of camaraderie through automotive hobbies, from sports cars and modifications to track day racing. Community members actively participate in national and local automotive events, creating a broad and strong network among vehicle enthusiasts.
        </p>
        <p class="text-gray-300 leading-relaxed text-justify">
        In addition, OnlyCars also focuses on social activities, such as charity rides, road safety education, and various community-based activities that support social awareness. With a spirit of collaboration, we combine automotive enjoyment with positive contributions to society. 
        </p>
      </div>

      <!-- Gambar atau Elemen Visual + Statistik -->
      <div class="relative flex justify-center md:justify-end" data-aos="fade-left">
        <div class="w-full max-w-md rounded-2xl overflow-hidden border border-white/10 shadow-lg relative">
          <img src="img/harusini.jpg" alt="Komunitas OnlyCars" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
          
          <!-- Statistik di kanan bawah gambar -->
          <div class="absolute bottom-0 right-0 bg-black/70 backdrop-blur px-6 py-4 rounded-tl-xl space-y-4 text-center md:text-right">
            <div class="flex justify-between md:justify-end gap-6">
              <div>
                <p class="text-2xl font-bold text-emerald-400">150+</p>
                <p class="text-gray-300 text-sm">Member</p>
              </div>
              <div>
                <p class="text-2xl font-bold text-emerald-400">30+</p>
                <p class="text-gray-300 text-sm">Event</p>
              </div>
              <div>
                <p class="text-2xl font-bold text-emerald-400">5+</p>
                <p class="text-gray-300 text-sm">Charity</p>
              </div>
              <div>
                <p class="text-2xl font-bold text-emerald-400">10+</p>
                <p class="text-gray-300 text-sm">Workshop</p>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Highlight Event -->
<section class="py-20 bg-zinc-900 text-white">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">Highlight Event</h2>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-black/40 border border-white/10 rounded-xl p-4" data-aos="fade-up" data-aos-delay="100">
        <img src="img/carmeet.png" class="rounded-lg mb-4" alt="Event 1">
        <h3 class="font-semibold mb-2">Car Meet Up 2025</h3>
        <p class="text-sm text-gray-300">Gather together hundreds of sports cars and modifications.</p>
      </div>
      <div class="bg-black/40 border border-white/10 rounded-xl p-4" data-aos="fade-up" data-aos-delay="200">
        <img src="img/trackday.png" class="rounded-lg mb-4" alt="Event 2">
        <h3 class="font-semibold mb-2">Track Day Experience</h3>
        <p class="text-sm text-gray-300">Opportunity to race on official circuits with the community.</p>
      </div>
      <div class="bg-black/40 border border-white/10 rounded-xl p-4" data-aos="fade-up" data-aos-delay="300">
        <img src="img/raisingfund.png" class="rounded-lg mb-4" alt="Event 3">
        <h3 class="font-semibold mb-2">Charity Ride</h3>
        <p class="text-sm text-gray-300">Raising funds through convoys with community members.</p>
      </div>
    </div>
  </div>
</section>

<!-- Galeri -->
<section class="py-20 bg-black text-white">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">Gallery</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @forelse($galleries ?? [] as $gallery)
        <div class="overflow-hidden rounded-xl border border-white/10 hover:border-white/20 transition" data-aos="zoom-in">
          <img src="{{ $gallery->image ? asset('storage/'.$gallery->image) : asset('img/placeholder.jpg') }}" class="w-full h-48 object-cover">
          <h3 class="mt-2 font-semibold text-center">{{ $gallery->title }}</h3>
        </div>
      @empty
        <p class="text-gray-400 text-center col-span-4">No gallery yet.</p>
      @endforelse
    </div>
  </div>
</section>

<!-- Merchandise -->
<section class="py-20 bg-zinc-900 text-white">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">Merchandise</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      @forelse($merchandises ?? [] as $merch)
        <div class="overflow-hidden rounded-xl border border-white/10 hover:border-white/20 transition p-4" data-aos="fade-up">
          <img src="{{ $merch->image_merch ? asset('storage/'.$merch->image_merch) : asset('img/placeholder.jpg') }}" class="w-full h-48 object-cover rounded-lg mb-3">
          <h3 class="font-semibold">{{ $merch->name }}</h3>
          <p class="text-sm text-emerald-400 mb-2">Rp {{ number_format($merch->price,0,',','.') }}</p>
          <p class="text-gray-300 text-xs mb-2">{{ $merch->description }}</p>
          <a href="{{ route('merchandises.show',$merch) }}" class="text-sm border border-white/20 rounded-lg px-3 py-1 hover:bg-white/10 transition inline-block">Lihat Detail</a>
        </div>
      @empty
        <p class="text-gray-400 text-center col-span-4">No merchandise yet.</p>
      @endforelse
    </div>
  </div>
</section>

@endsection
