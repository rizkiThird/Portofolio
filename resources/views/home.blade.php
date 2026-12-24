<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Rizki Aditya</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cabin: '#11241E',
                        cabinDark: '#0B1814',
                        cabinSoft: '#163028',
                        paper: '#F5F0E6',
                        seat: '#D96B38',
                        brass: '#C9A96E',
                    },
                    fontFamily: {
                        sans: ['"Space Grotesk"', 'sans-serif'],
                        mono: ['"Space Mono"', 'monospace'],
                    }
                }
            }
        }
    </script>

    <style>
        @keyframes trainScroll {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .animate-train-bg {
            animation: trainScroll 45s linear infinite;
            display: flex;
            width: max-content;
            will-change: transform;
            backface-visibility: hidden;
        }
        .animate-filmstrip {
            animation: trainScroll 36s linear infinite;
            display: flex;
            width: max-content;
            will-change: transform;
            backface-visibility: hidden;
        }
        .gpu-layer {
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
        }
        .glow-seat {
            background: radial-gradient(circle, rgba(217, 107, 56, 0.35) 0%, rgba(217, 107, 56, 0) 70%);
        }
        .glow-seat-soft {
            background: radial-gradient(circle, rgba(217, 107, 56, 0.16) 0%, rgba(217, 107, 56, 0) 70%);
        }
        .glow-brass {
            background: radial-gradient(circle, rgba(201, 169, 110, 0.25) 0%, rgba(201, 169, 110, 0) 70%);
        }
        .glow-brass-soft {
            background: radial-gradient(circle, rgba(201, 169, 110, 0.14) 0%, rgba(201, 169, 110, 0) 70%);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-cabinDark text-paper font-sans antialiased overflow-x-hidden selection:bg-seat selection:text-white"
      x-data="{
          tab: 'web',
          activeModal: null,
          activeImageIndex: 0,
          s3Base: '{{ rtrim(config('filesystems.disks.s3.url'), '/') }}/',
          mobileMenu: false,
          copied: false,
          openModal(project) {
              this.activeModal = project;
              this.activeImageIndex = 0;
          },
          get modalImages() {
              if (!this.activeModal) return [];
              const imgs = [];
              if (this.activeModal.thumbnail) imgs.push(this.activeModal.thumbnail);
              if (Array.isArray(this.activeModal.gallery)) {
                  imgs.push(...this.activeModal.gallery.filter(Boolean));
              }
              return imgs;
          },
          prevImage() {
              const total = this.modalImages.length;
              if (total > 1) this.activeImageIndex = (this.activeImageIndex - 1 + total) % total;
          },
          nextImage() {
              const total = this.modalImages.length;
              if (total > 1) this.activeImageIndex = (this.activeImageIndex + 1) % total;
          },
          copyEmail(email) {
              navigator.clipboard.writeText(email);
              this.copied = true;
              setTimeout(() => this.copied = false, 2000);
          }
      }">

    <!-- ===================================== -->
    <!-- 1. HERO: THE MOVING TRAIN WINDOW      -->
    <!-- ===================================== -->
    <section class="relative h-[100svh] min-h-[600px] sm:min-h-[680px] w-full overflow-hidden bg-cabinDark">
        <div class="absolute inset-0 z-0 flex items-center opacity-90 overflow-hidden">
            @php
                $slides = $journeyPhotos->count() > 0
                    ? $journeyPhotos->map(fn ($item) => Storage::disk('s3')->url($item->image))
                    : collect([
                        'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                        'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
                    ]);
                $repeatCount = max(1, (int) ceil(4 / $slides->count()));
                $fullSlides = collect();
                for ($i = 0; $i < $repeatCount; $i++) {
                    $fullSlides = $fullSlides->merge($slides);
                }
            @endphp

            <div class="animate-train-bg h-full flex w-max">
                @for($track = 0; $track < 2; $track++)
                    <div class="flex h-full flex-shrink-0">
                        @foreach($fullSlides as $photo)
                            <div class="h-[100svh] min-h-[600px] sm:min-h-[680px] w-[85vw] sm:w-[65vw] md:w-[45vw] flex-shrink-0 overflow-hidden relative">
                                <div class="absolute inset-0 z-[5] bg-cabinDark/30 pointer-events-none"></div>
                                <div class="absolute inset-0 z-[5] bg-gradient-to-b from-cabinDark/55 via-transparent to-cabinDark pointer-events-none"></div>
                                <img src="{{ $photo }}"
                                     alt="Journey snapshot"
                                     decoding="async"
                                     class="h-full w-full object-cover brightness-[0.65] saturate-[0.85]">
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <div class="absolute inset-0 z-[5] bg-gradient-to-b from-cabinDark/45 via-transparent to-cabinDark pointer-events-none"></div>

        <img src="{{ asset('images/train-window.png') }}"
     alt="Train window frame"
     decoding="async"
     fetchpriority="high"
     class="absolute inset-0 z-10 h-full w-full object-fill md:object-cover pointer-events-none select-none opacity-100 md:scale-105 brightness-75 saturate-50 gpu-layer">

        <header class="relative z-30 flex items-center justify-between px-4 sm:px-6 md:px-12 pt-4 sm:pt-6">
            <a href="#" class="font-mono text-[11px] sm:text-xs md:text-sm font-bold tracking-widest uppercase text-paper bg-cabinDark/70 backdrop-blur-sm px-3.5 sm:px-4 py-2 rounded-full border border-paper/20">
                ● Route 01
            </a>

            <nav class="hidden md:flex items-center gap-1 md:absolute md:left-1/2 md:-translate-x-1/2 bg-white/15 backdrop-blur-sm border border-white/30 px-2 py-1.5 rounded-full text-sm text-white shadow-lg">
                <a href="#passenger" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Profil</a>
                <a href="#works" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Selected Stations</a>
                <a href="#contact" class="px-4 py-1.5 rounded-full hover:bg-white/20 transition">Kontak</a>
            </nav>

            <button @click="mobileMenu = !mobileMenu"
                    aria-label="Menu"
                    class="md:hidden font-mono text-[11px] uppercase tracking-widest text-paper bg-cabinDark/70 backdrop-blur-sm px-3.5 py-2 rounded-full border border-paper/20">
                <span x-text="mobileMenu ? 'Tutup ✕' : 'Menu ☰'"></span>
            </button>
        </header>

        <div x-show="mobileMenu" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="mobileMenu = false"
             class="md:hidden absolute top-16 right-4 left-4 z-40 bg-cabinDark/95 backdrop-blur-md border border-brass/30 rounded-2xl p-3 flex flex-col gap-1 text-sm text-paper shadow-2xl">
            <a @click="mobileMenu = false" href="#passenger" class="px-4 py-2.5 rounded-xl hover:bg-white/10 transition">Profil</a>
            <a @click="mobileMenu = false" href="#works" class="px-4 py-2.5 rounded-xl hover:bg-white/10 transition">Selected Stations</a>
            <a @click="mobileMenu = false" href="#contact" class="px-4 py-2.5 rounded-xl hover:bg-white/10 transition">Kontak</a>
        </div>

        <div class="relative z-20 flex flex-col items-center justify-center text-center h-[calc(100%-80px)] sm:h-[calc(100%-100px)] px-4 sm:px-6">
            <span class="hero-anim font-mono text-[10px] sm:text-[11px] uppercase tracking-[0.2em] sm:tracking-[0.25em] text-paper/95 bg-cabinDark/65 backdrop-blur-sm px-3.5 sm:px-4 py-1.5 rounded-full border border-paper/20 mb-4 sm:mb-5">
                Digital Business • Creator
            </span>

            <h1 class="hero-anim font-sans font-bold tracking-tight text-4xl sm:text-5xl md:text-7xl lg:text-8xl leading-[1.02] sm:leading-[0.95] text-white drop-shadow-[0_4px_24px_rgba(0,0,0,0.45)] max-w-4xl">
                Setiap Gagasan Punya <span class="italic text-[#F6D3B3]">Stasiunnya</span> Sendiri
            </h1>

            <p class="hero-anim mt-4 sm:mt-5 max-w-xl text-xs sm:text-sm md:text-base text-white/90 bg-cabinDark/50 backdrop-blur-sm px-4 sm:px-5 py-2.5 rounded-2xl border border-white/15 leading-relaxed">
                Menyatukan strategi bisnis, desain visual, dan kode interaktif.<br class="hidden sm:inline">
                Setiap proyek adalah stasiun baru yang saya bangun dari rasa penasaran.
            </p>

            <div class="hero-anim mt-6 sm:mt-7 flex flex-wrap items-center justify-center gap-2 sm:gap-3 bg-white/15 backdrop-blur-sm p-1.5 rounded-full border border-white/30 shadow-2xl">
                <a href="#works" class="px-5 sm:px-6 py-2 sm:py-2.5 rounded-full bg-paper text-cabinDark text-xs sm:text-sm font-semibold hover:bg-seat hover:text-white transition">
                    Lihat Karya
                </a>
                <a href="#passenger" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-white text-xs sm:text-sm font-medium hover:bg-white/15 transition">
                    Kenalan Dulu ↓
                </a>
            </div>
        </div>
    </section>

    <!-- ===================================== -->
    <!-- 2. FOTO PROFIL: MEET THE PASSENGER    -->
    <!-- ===================================== -->
    <section id="passenger" class="relative bg-cabinDark py-16 sm:py-20 md:py-24 px-5 sm:px-6 md:px-10 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none"
             style="background-image: repeating-linear-gradient(
                 90deg,
                 rgba(201, 169, 110, 0.06) 0px,
                 rgba(201, 169, 110, 0.06) 2px,
                 transparent 2px,
                 transparent 80px,
                 rgba(0, 0, 0, 0.22) 80px,
                 rgba(0, 0, 0, 0.22) 84px
             );">
        </div>

        <div class="absolute inset-x-0 top-6 sm:top-8 h-[2px] bg-gradient-to-r from-transparent via-brass/60 to-transparent pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-6 sm:bottom-8 h-[2px] bg-gradient-to-r from-transparent via-brass/60 to-transparent pointer-events-none"></div>

        <div class="absolute top-1/2 left-1/2 md:left-[24%] -translate-x-1/2 -translate-y-1/2 w-[360px] sm:w-[540px] h-[360px] sm:h-[540px] glow-seat rounded-full pointer-events-none"></div>
        <div class="absolute -top-16 left-1/2 md:left-[24%] -translate-x-1/2 w-[300px] sm:w-[420px] h-[240px] sm:h-[320px] glow-brass rounded-full pointer-events-none"></div>

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_50%,#0B1814_100%)] pointer-events-none opacity-60"></div>
        <div class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-cabinDark to-transparent pointer-events-none"></div>
        <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-cabinDark to-transparent pointer-events-none"></div>

        <div class="max-w-6xl mx-auto relative z-10 grid grid-cols-1 md:grid-cols-12 gap-10 md:gap-12 items-center">
            <div class="md:col-span-5 flex justify-center md:justify-end">
                <div class="relative group w-full max-w-[280px] sm:max-w-[320px] md:max-w-[340px]">
                    <div class="absolute inset-0 bg-seat/30 rounded-3xl rotate-3 group-hover:rotate-6 transition-transform duration-500"></div>

                    <div class="relative bg-cabinSoft border border-brass/30 p-2.5 sm:p-3 rounded-3xl shadow-2xl -rotate-2 group-hover:rotate-0 transition-transform duration-500">
                        <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-cabin">
                            <img src="{{ $profile?->photo ? Storage::disk('s3')->url($profile->photo) : asset('images/me.jpg') }}"
                              onerror="this.src='https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80'"
                              alt="Foto Profil"
                              loading="lazy"
                              decoding="async"
                              class="w-full h-full object-cover object-top">
                        </div>
                        <div class="pt-3 sm:pt-3.5 pb-1 px-2 flex items-center justify-between font-mono text-[10px] sm:text-[11px] text-brass">
                            <span>● 01</span>
                            <span class="text-paper/60">ID / 2026</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-7 text-center md:text-left">
                <p class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.25em] text-seat mb-3">Di Balik Jendela</p>
                <h2 class="font-sans font-bold tracking-tight text-3xl sm:text-4xl md:text-5xl lg:text-6xl leading-tight text-paper mb-4 sm:mb-5">
                    Mahasiswa Bisnis Digital yang suka <span class="italic text-[#F6D3B3]">merancang, membangun, & bereksperimen.</span>
                </h2>
                <p class="text-sm md:text-base text-paper/75 leading-relaxed max-w-2xl mx-auto md:mx-0 mb-6 sm:mb-7">
                    Saya Rizki Aditya, menempuh studi di Universitas Pendidikan Indonesia (UPI) Kampus Tasikmalaya. Bagi saya, desain dan website yang baik bukan cuma soal estetik, tapi bagaimana sebuah ide benar-benar menyelesaikan masalah nyata pengguna
                </p>

                <div class="flex flex-wrap justify-center md:justify-start gap-2">
                    @foreach(['Figma', 'Canva', 'Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL'] as $skill)
                        <span class="font-mono text-[10px] sm:text-[11px] px-3 py-1.5 rounded-full bg-cabinSoft border border-paper/15 text-paper/90">
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================== -->
    <!-- 3. GALERI BERGERAK (NON-KLIK)         -->
    <!-- ===================================== -->
    <section class="relative bg-cabinDark py-8 sm:py-10 border-y border-brass/20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 md:px-10 mb-4 sm:mb-5 flex items-center justify-between font-mono text-[10px] sm:text-[11px] uppercase tracking-[0.18em] sm:tracking-[0.2em] text-brass/80">
            <span>● Passing Views — Preview Karya</span>
            <span class="hidden sm:inline text-paper/45">Website • UI/UX • Design</span>
        </div>

        <div class="pointer-events-none select-none overflow-hidden relative">
            <div class="absolute inset-y-0 left-0 w-10 sm:w-16 md:w-28 bg-gradient-to-r from-cabinDark to-transparent z-10"></div>
            <div class="absolute inset-y-0 right-0 w-10 sm:w-16 md:w-28 bg-gradient-to-l from-cabinDark to-transparent z-10"></div>

            @php
                $baseItems = $allProjects->count() > 0 ? $allProjects : collect([
                    (object)['title' => 'SYNE Platform', 'type' => 'website_uiux', 'thumbnail' => null],
                    (object)['title' => 'Poster Series', 'type' => 'design', 'thumbnail' => null],
                    (object)['title' => 'YukSidang App', 'type' => 'website_uiux', 'thumbnail' => null],
                    (object)['title' => 'Packaging Design', 'type' => 'design', 'thumbnail' => null],
                ]);
                $times = max(1, (int) ceil(8 / $baseItems->count()));
                $stripItems = collect();
                for ($t = 0; $t < $times; $t++) {
                    $stripItems = $stripItems->merge($baseItems);
                }
            @endphp

            <div class="animate-filmstrip flex w-max">
                @for($track = 0; $track < 2; $track++)
                    <div class="flex gap-4 sm:gap-5 pr-4 sm:pr-5 flex-shrink-0">
                        @foreach($stripItems as $item)
                            <div class="w-[220px] sm:w-[260px] md:w-[320px] flex-shrink-0 bg-cabinSoft/70 border border-paper/10 rounded-2xl p-2 sm:p-2.5">
                                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-cabin">
                                    @if($item->thumbnail)
                                        <img src="{{ Storage::disk('s3')->url($item->thumbnail) }}"
                                             alt="{{ $item->title }}"
                                             loading="lazy"
                                             decoding="async"
                                             class="w-full h-full object-cover opacity-90">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1558655146-9f40138edfeb?auto=format&fit=crop&w=800&q=80"
                                             alt="{{ $item->title }}"
                                             loading="lazy"
                                             decoding="async"
                                             class="w-full h-full object-cover opacity-80">
                                    @endif
                                </div>
                                <div class="mt-2 sm:mt-2.5 px-1 flex items-center justify-between gap-2 font-mono text-[10px]">
                                    <span class="text-paper/85 truncate">{{ $item->title }}</span>
                                    <span class="px-2 py-0.5 rounded-full {{ $item->type === 'design' ? 'bg-seat/20 text-seat' : 'bg-brass/20 text-brass' }} flex-shrink-0">
                                        {{ $item->type === 'design' ? 'DESIGN' : 'WEB / UI' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <!-- ===================================== -->
    <!-- 4. SELECTED STATIONS: JALUR REL & PERON -->
    <!-- ===================================== -->
    <section id="works" class="relative py-20 sm:py-24 md:py-28 overflow-hidden bg-cabinDark">
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('images/train-bg.jpg') }}"
                 onerror="this.src='https://images.unsplash.com/photo-1474487548417-781cb71495f3?auto=format&fit=crop&w=1800&q=80'"
                 alt="Train atmosphere background"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover opacity-100 scale-105 brightness-75 saturate-50 gpu-layer">
            <div class="absolute inset-0 bg-gradient-to-b from-cabinDark via-cabinDark/70 to-cabinDark"></div>
            <div class="absolute top-1/3 left-1/4 w-[380px] sm:w-[560px] h-[380px] sm:h-[560px] glow-seat-soft rounded-full"></div>
            <div class="absolute bottom-1/4 right-1/4 w-[320px] sm:w-[480px] h-[320px] sm:h-[480px] glow-brass-soft rounded-full"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-5 sm:px-6 md:px-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 sm:pb-10 border-b border-paper/15">
                <div>
                    <p class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.25em] text-seat mb-2">Log Perjalanan / 02</p>
                    <h2 class="font-sans font-bold tracking-tight text-4xl sm:text-5xl md:text-6xl text-paper">
                        Selected <span class="italic text-[#F6D3B3]">Stations</span>
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-paper/65 max-w-lg">
                        Setiap proyek adalah perhentian penting. Pilih jalur rel di sebelah kanan untuk menjelajahi arsip Website & UI/UX atau galeri Design & Branding.
                    </p>
                </div>

                <div class="inline-flex flex-wrap sm:flex-nowrap bg-cabinDark/85 backdrop-blur-sm p-1.5 rounded-2xl sm:rounded-full border border-brass/25 self-start lg:self-auto shadow-xl gap-1 w-full sm:w-auto">
                    <button @click="tab = 'web'"
                            :class="tab === 'web' ? 'bg-paper text-cabinDark shadow' : 'text-paper/70 hover:text-paper'"
                            class="flex-1 sm:flex-none px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl sm:rounded-full text-xs md:text-sm font-semibold transition-all duration-300 whitespace-nowrap">
                        Track A — Web & UI/UX ({{ $totalWeb }})
                    </button>
                    <button @click="tab = 'design'"
                            :class="tab === 'design' ? 'bg-seat text-white shadow' : 'text-paper/70 hover:text-paper'"
                            class="flex-1 sm:flex-none px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl sm:rounded-full text-xs md:text-sm font-semibold transition-all duration-300 whitespace-nowrap">
                        Track B — Design ({{ $totalDesign }})
                    </button>
                </div>
            </div>

            <div x-show="tab === 'web'"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="relative mt-10 sm:mt-14">

                <div class="hidden md:block absolute left-7 top-4 bottom-4 w-[2px] bg-gradient-to-b from-brass via-brass/40 to-transparent"></div>

                <div class="space-y-8 sm:space-y-10">
                    @forelse($webProjects as $project)
                        <div class="relative md:pl-20 group">
                            <div class="hidden md:flex absolute left-0 top-8 w-14 h-14 rounded-full bg-cabinDark border-2 border-brass/60 group-hover:border-seat group-hover:bg-seat/15 transition-all duration-300 items-center justify-center flex-col shadow-lg">
                                <span class="font-mono text-[8px] tracking-widest text-brass/80 leading-none">ST.</span>
                                <span class="font-mono text-sm font-bold text-paper leading-tight">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <article @click="openModal({{ Js::from($project) }})"
                                     class="cursor-pointer bg-cabinDark/75 backdrop-blur-sm rounded-2xl sm:rounded-3xl border border-paper/15 overflow-hidden hover:border-brass/60 transition-all duration-300 shadow-2xl grid grid-cols-1 lg:grid-cols-12">
                                <div class="lg:col-span-6 relative aspect-[16/10] lg:aspect-auto lg:min-h-[300px] overflow-hidden bg-cabin">
                                    <img src="{{ Storage::disk('s3')->url($project->thumbnail) }}"
                                         alt="{{ $project->title }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                    <span class="absolute top-3 left-3 sm:top-4 sm:left-4 bg-cabinDark/85 text-brass border border-brass/30 font-mono text-[10px] uppercase tracking-widest px-3 py-1 sm:py-1.5 rounded-full">
                                        {{ $project->category ?? 'Web / UI/UX' }}
                                    </span>
                                    <span class="md:hidden absolute bottom-3 left-3 bg-seat text-white font-mono text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        ST. {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                <div class="lg:col-span-6 p-5 sm:p-6 md:p-8 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between gap-2 font-mono text-[10px] uppercase tracking-[0.18em] sm:tracking-[0.2em] text-brass/80 mb-3">
                                            <span>● Platform {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <span class="{{ $project->live_url ? 'text-emerald-400' : 'text-paper/50' }}">
                                                {{ $project->live_url ? 'Status: Live' : 'Status: Concept' }}
                                            </span>
                                        </div>

                                        <h3 class="font-sans font-bold tracking-tight text-2xl sm:text-3xl md:text-4xl text-paper group-hover:text-[#F6D3B3] transition leading-tight">
                                            {{ $project->title }}
                                        </h3>

                                        <p class="mt-3 text-xs sm:text-sm text-paper/75 leading-relaxed">
                                            {{ $project->summary }}
                                        </p>

                                        @if($project->tools)
                                            <div class="mt-4 sm:mt-5 flex flex-wrap gap-1.5">
                                                @foreach($project->tools as $tool)
                                                    <span class="font-mono text-[10px] px-2.5 py-1 rounded-md bg-cabinSoft text-paper/85 border border-paper/10">
                                                        {{ $tool }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-6 sm:mt-7 pt-4 sm:pt-5 border-t border-dashed border-paper/15 flex flex-wrap items-center justify-between gap-3">
                                        <button @click="openModal({{ Js::from($project) }})"
                                                class="text-[11px] sm:text-xs font-mono uppercase tracking-wider font-bold text-brass hover:text-seat transition">
                                            [ Buka Case Study ]
                                        </button>

                                        <div class="flex items-center gap-2">
                                            @if($project->repo_url)
                                                <a href="{{ $project->repo_url }}" target="_blank" @click.stop
                                                   class="px-3.5 py-2 rounded-full border border-paper/20 text-paper text-xs font-semibold hover:border-brass transition">
                                                    Repo ↗
                                                </a>
                                            @endif
                                            @if($project->live_url)
                                                <a href="{{ $project->live_url }}" target="_blank" @click.stop
                                                   class="inline-flex items-center gap-1.5 bg-paper text-cabinDark text-xs font-semibold px-4 py-2 rounded-full hover:bg-seat hover:text-white transition">
                                                    Live Demo ↗
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="md:ml-20 py-14 sm:py-16 px-6 text-center bg-cabinDark/65 rounded-3xl border border-dashed border-brass/30">
                            <p class="font-mono text-xs uppercase tracking-[0.25em] text-seat mb-2">Track A — Standby</p>
                            <h3 class="font-sans font-bold tracking-tight text-2xl sm:text-3xl text-paper">Next Train Arriving Soon</h3>
                            <p class="mt-2 font-mono text-xs text-paper/55">Belum ada karya Website/UI/UX. Tambahkan lewat panel <code>/admin</code>.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div x-show="tab === 'design'" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="relative mt-10 sm:mt-14">

                <div class="hidden md:block absolute left-7 top-4 bottom-4 w-[2px] bg-gradient-to-b from-seat via-seat/40 to-transparent"></div>

                <div class="space-y-6 sm:space-y-8">
                    @forelse($designProjects as $project)
                        <div class="relative md:pl-20 group">
                            <div class="hidden md:flex absolute left-0 top-8 w-14 h-14 rounded-full bg-cabinDark border-2 border-seat/60 group-hover:bg-seat/20 transition-all duration-300 items-center justify-center flex-col shadow-lg">
                                <span class="font-mono text-[8px] tracking-widest text-seat leading-none">DS.</span>
                                <span class="font-mono text-sm font-bold text-paper leading-tight">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>

                            <article @click="openModal({{ Js::from($project) }})"
                                     class="cursor-pointer bg-cabinDark/75 backdrop-blur-sm rounded-2xl sm:rounded-3xl border border-paper/15 overflow-hidden hover:border-seat/60 transition-all duration-300 shadow-2xl grid grid-cols-1 md:grid-cols-12">
                                <div class="md:col-span-5 aspect-square md:aspect-[4/3] overflow-hidden bg-cabin">
                                    <img src="{{ Storage::disk('s3')->url($project->thumbnail) }}"
                                         alt="{{ $project->title }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                </div>
                                <div class="md:col-span-7 p-5 sm:p-6 md:p-8 flex flex-col justify-between">
                                    <div>
                                        <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-seat">
                                            {{ $project->category ?? 'Graphic Design' }}
                                        </span>
                                        <h3 class="mt-2 font-sans font-bold tracking-tight text-2xl sm:text-3xl text-paper group-hover:text-[#F6D3B3] transition">
                                            {{ $project->title }}
                                        </h3>
                                        <p class="mt-3 text-xs sm:text-sm text-paper/75 leading-relaxed line-clamp-3">
                                            {{ $project->summary }}
                                        </p>
                                    </div>

                                    <div class="mt-5 sm:mt-6 pt-4 border-t border-dashed border-paper/15 flex items-center justify-between">
                                        <span class="font-mono text-[11px] sm:text-xs uppercase tracking-wider text-paper/80 group-hover:text-seat transition">
                                            [ Lihat Detail Visual ]
                                        </span>
                                        <span class="text-seat text-lg group-hover:translate-x-1 transition-transform">→</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="md:ml-20 py-14 sm:py-16 px-6 text-center bg-cabinDark/65 rounded-3xl border border-dashed border-seat/40">
                            <p class="font-mono text-xs uppercase tracking-[0.25em] text-seat mb-2">Track B — Standby</p>
                            <h3 class="font-sans font-bold tracking-tight text-2xl sm:text-3xl text-paper">Next Train Arriving Soon</h3>
                            <p class="mt-2 font-mono text-xs text-paper/55">Karya Design & Branding sedang disiapkan. Tambahkan lewat panel <code>/admin</code>.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="mt-12 sm:mt-14 pt-6 sm:pt-8 border-t border-paper/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-mono text-xs text-paper/55"></p>
                <a href="{{ route('projects.index') }}"
                   class="w-full sm:w-auto text-center inline-flex items-center justify-center gap-2 bg-cabinSoft hover:bg-seat text-paper border border-brass/35 hover:border-seat px-6 py-3 rounded-full text-xs md:text-sm font-semibold transition-all duration-300 shadow-lg">
                    Lihat Semua Arsip Karya →
                </a>
            </div>
        </div>
    </section>

    <!-- ===================================== -->
    <!-- 5. CONTACT & FOOTER (RETURN TICKET)   -->
    <!-- ===================================== -->
    <footer id="contact" class="relative bg-cabinDark border-t border-brass/25 pt-16 sm:pt-20 pb-10 sm:pb-12 px-5 sm:px-6 md:px-10 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none opacity-25"
             style="background-image: radial-gradient(#C9A96E 1px, transparent 1px); background-size: 26px 26px;">
        </div>

        <div class="absolute inset-0 flex items-center justify-center overflow-hidden pointer-events-none select-none">
            <span class="font-sans font-bold tracking-tight italic text-[90px] sm:text-[180px] md:text-[260px] text-paper/[0.03] whitespace-nowrap leading-none">
                Route 01
            </span>
        </div>

        <div class="absolute inset-x-0 top-0 h-[2px] bg-gradient-to-r from-transparent via-brass/60 to-transparent pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/2 -translate-x-1/2 w-[380px] sm:w-[680px] h-[240px] sm:h-[340px] glow-seat-soft rounded-full pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto">
            <div class="relative bg-cabinSoft/70 backdrop-blur-sm border border-brass/30 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl">
                <div class="p-6 sm:p-10 md:p-14 text-center relative">
                    <a href="/admin"
                       class="inline-block font-mono text-[11px] sm:text-xs uppercase tracking-[0.25em] text-seat mb-3 sm:mb-4 cursor-default select-none">
                        Next Destination
                    </a>

                    <h2 class="font-sans font-bold tracking-tight text-3xl sm:text-5xl md:text-6xl text-paper max-w-3xl mx-auto leading-[1.1] sm:leading-[1.08]">
                        Perjalanan masih panjang, <span class="italic text-[#F6D3B3]">stasiun berikutnya menanti.</span>
                    </h2>

                    <p class="mt-3 sm:mt-4 text-xs sm:text-sm text-paper/65 max-w-md mx-auto">
                        Terhubung lewat beberapa kanal di bawah untuk sekadar menyapa atau melihat aktivitas terbaru saya.
                    </p>

                    <div class="mt-6 sm:mt-8 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
                        <button @click="copyEmail('rizkiaditya202330@gmail.com')"
                                class="w-full sm:w-auto bg-paper text-cabinDark hover:bg-seat hover:text-white transition px-6 sm:px-7 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-semibold shadow-lg">
                            <span x-text="copied ? 'Email Disalin! ✓' : 'Salin Email'"></span>
                        </button>
                        <a href="https://github.com/rizkiThird" target="_blank"
                           class="flex-1 sm:flex-none text-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full border border-paper/20 text-paper text-xs sm:text-sm font-semibold hover:border-brass hover:text-brass transition">
                            GitHub ↗
                        </a>
                        <a href="https://www.linkedin.com/in/rizkiaditya99i/" target="_blank"
                           class="flex-1 sm:flex-none text-center px-5 sm:px-6 py-2.5 sm:py-3 rounded-full border border-paper/20 text-paper text-xs sm:text-sm font-semibold hover:border-brass hover:text-brass transition">
                            LinkedIn ↗
                        </a>
                    </div>
                </div>

                <div class="relative flex items-center">
                    <div class="w-4 h-8 sm:w-5 sm:h-10 bg-cabinDark rounded-r-full border-y border-r border-brass/30 -ml-px"></div>
                    <div class="flex-1 border-t-2 border-dashed border-brass/30 mx-2"></div>
                    <div class="w-4 h-8 sm:w-5 sm:h-10 bg-cabinDark rounded-l-full border-y border-l border-brass/30 -mr-px"></div>
                </div>

                <div class="px-6 sm:px-12 py-5 sm:py-6 bg-cabinDark/45 flex flex-col sm:flex-row items-center justify-between gap-4 sm:gap-6 font-mono text-[10px] sm:text-[11px]">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4 sm:gap-6 text-paper/70">
                        <span>Digital Business</span>
                        <span>{{ date('Y') }}</span>
                    </div>

                    <div class="flex items-center gap-3 sm:gap-4">
                        <div class="h-7 sm:h-8 w-28 sm:w-36 bg-[repeating-linear-gradient(90deg,#C9A96E,#C9A96E_2px,transparent_2px,transparent_5px,#C9A96E_5px,#C9A96E_6px,transparent_6px,transparent_10px)] opacity-50 rounded-sm"></div>
                        <span class="text-paper/45 tracking-widest text-[10px]">NO. 01</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row items-center justify-between gap-2 font-mono text-[10px] sm:text-[11px] text-paper/40 px-2">
                <span>© {{ date('Y') }} Portofolio</span>
                <span class="tracking-widest uppercase">End of Line</span>
            </div>
        </div>
    </footer>

    <!-- ===================================== -->
    <!-- MODAL DETAIL / LIGHTBOX               -->
    <!-- ===================================== -->
    <div x-show="activeModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-sm"
         @keydown.escape.window="activeModal = null"
         @keydown.arrow-left.window="if (activeModal) prevImage()"
         @keydown.arrow-right.window="if (activeModal) nextImage()">
        <div @click.outside="activeModal = null"
             class="bg-cabinSoft w-full max-w-3xl max-h-[90svh] overflow-y-auto rounded-2xl sm:rounded-3xl border border-paper/20 shadow-2xl text-paper">
            <div class="relative bg-cabinDark">
                <img :src="modalImages.length ? s3Base + modalImages[activeImageIndex] : ''"
                     :alt="activeModal?.title || 'Preview'"
                     decoding="async"
                     class="w-full max-h-[320px] sm:max-h-[420px] object-contain mx-auto">
                <button @click="activeModal = null"
                        aria-label="Tutup"
                        class="absolute top-3 right-3 sm:top-4 sm:right-4 h-9 w-9 sm:h-10 sm:w-10 rounded-full bg-cabinDark/85 text-paper hover:bg-seat transition flex items-center justify-center text-base sm:text-lg border border-paper/20">
                    ✕
                </button>

                <template x-if="modalImages.length > 1">
                    <div>
                        <button @click.stop="prevImage()"
                                aria-label="Gambar sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 h-9 w-9 sm:h-10 sm:w-10 rounded-full bg-cabinDark/85 text-paper hover:bg-seat transition flex items-center justify-center border border-paper/20 text-lg">
                            ‹
                        </button>
                        <button @click.stop="nextImage()"
                                aria-label="Gambar berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 h-9 w-9 sm:h-10 sm:w-10 rounded-full bg-cabinDark/85 text-paper hover:bg-seat transition flex items-center justify-center border border-paper/20 text-lg">
                            ›
                        </button>
                        <span class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-cabinDark/85 border border-paper/20 font-mono text-[10px] px-3 py-1 rounded-full text-paper/90"
                              x-text="(activeImageIndex + 1) + ' / ' + modalImages.length"></span>
                    </div>
                </template>
            </div>

            <template x-if="modalImages.length > 1">
                <div class="bg-cabinDark/70 border-b border-paper/10 px-4 py-3 flex gap-2 overflow-x-auto">
                    <template x-for="(img, idx) in modalImages" :key="idx">
                        <button @click="activeImageIndex = idx"
                                :class="activeImageIndex === idx ? 'border-seat ring-1 ring-seat opacity-100' : 'border-paper/15 opacity-60 hover:opacity-100'"
                                class="relative h-14 w-20 sm:h-16 sm:w-24 flex-shrink-0 rounded-lg overflow-hidden border transition">
                            <img :src="s3Base + img" class="w-full h-full object-cover" loading="lazy" decoding="async">
                        </button>
                    </template>
                </div>
            </template>

            <div class="p-5 sm:p-6 md:p-8" x-show="activeModal">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <span class="font-mono text-[10px] sm:text-[11px] uppercase tracking-widest text-seat" x-text="activeModal?.category || (activeModal?.type === 'design' ? 'Graphic Design' : 'Website / UI/UX')"></span>
                    <div class="flex gap-2">
                        <template x-if="activeModal?.live_url">
                            <a :href="activeModal.live_url" target="_blank" class="bg-paper text-cabinDark text-xs font-semibold px-4 py-1.5 rounded-full hover:bg-seat hover:text-white transition">
                                Live Demo ↗
                            </a>
                        </template>
                        <template x-if="activeModal?.repo_url">
                            <a :href="activeModal.repo_url" target="_blank" class="border border-paper/25 text-paper text-xs font-semibold px-4 py-1.5 rounded-full hover:border-seat transition">
                                Repo ↗
                            </a>
                        </template>
                    </div>
                </div>

                <h3 class="font-sans font-bold tracking-tight text-2xl sm:text-3xl md:text-4xl text-paper" x-text="activeModal?.title"></h3>
                <p class="mt-3 text-xs sm:text-sm text-paper/80 leading-relaxed" x-text="activeModal?.summary"></p>

                <template x-if="activeModal?.case_study">
                    <div class="mt-5 sm:mt-6 pt-5 border-t border-paper/15 text-xs sm:text-sm text-paper/80 leading-relaxed space-y-2" x-html="activeModal.case_study"></div>
                </template>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof gsap !== 'undefined') {
                gsap.from('.hero-anim', {
                    y: 24,
                    opacity: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power3.out',
                    clearProps: 'all'
                });
            }
        });
    </script>
</body>
</html>