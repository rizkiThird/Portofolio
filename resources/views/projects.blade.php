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
        .glow-seat-soft {
            background: radial-gradient(circle, rgba(217, 107, 56, 0.16) 0%, rgba(217, 107, 56, 0) 70%);
        }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-cabinDark text-paper font-sans antialiased overflow-x-hidden selection:bg-seat selection:text-white min-h-screen flex flex-col"
      x-data="{
          tab: 'all',
          activeModal: null,
          activeImageIndex: 0,
          s3Base: '{{ rtrim(config('filesystems.disks.s3.url'), '/') }}/',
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
          }
      }">

    <header class="sticky top-0 z-30 bg-cabinDark/85 backdrop-blur-sm border-b border-paper/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 h-14 sm:h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-mono text-[11px] sm:text-xs uppercase tracking-widest text-brass hover:text-paper transition whitespace-nowrap">
                ← Kembali ke Beranda
            </a>

            <span class="font-mono text-[10px] sm:text-[11px] uppercase tracking-[0.2em] text-paper/50 hidden sm:inline">
                Archive / All Stations
            </span>
        </div>
    </header>

    <main class="relative flex-grow py-12 sm:py-16 md:py-20 overflow-hidden">
        <div class="absolute inset-0 pointer-events-none opacity-60"
             style="background-image: repeating-linear-gradient(90deg, rgba(201,169,110,0.04) 0px, rgba(201,169,110,0.04) 1px, transparent 1px, transparent 80px);">
        </div>
        <div class="absolute top-16 right-1/4 w-[320px] sm:w-[460px] h-[320px] sm:h-[460px] glow-seat-soft rounded-full pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 md:px-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-8 sm:pb-10 border-b border-paper/15">
                <div>
                    <p class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.25em] text-seat mb-2">Arsip Lengkap Perjalanan</p>
                    <h1 class="font-sans font-bold tracking-tight text-4xl sm:text-5xl md:text-6xl text-paper">
                        All <span class="italic text-[#F6D3B3]">Stations</span>
                    </h1>
                    <p class="mt-2 text-xs sm:text-sm text-paper/65 max-w-lg leading-relaxed">
                        Seluruh dokumentasi proyek Website, UI/UX, dan Graphic Design yang pernah saya kerjakan.
                    </p>
                </div>

                <div class="inline-flex flex-wrap sm:flex-nowrap bg-cabinSoft/80 p-1.5 rounded-2xl sm:rounded-full border border-brass/25 self-start lg:self-auto gap-1 w-full sm:w-auto">
                    <button @click="tab = 'all'"
                            :class="tab === 'all' ? 'bg-brass text-cabinDark shadow' : 'text-paper/70 hover:text-paper'"
                            class="flex-1 sm:flex-none px-3.5 sm:px-4 py-2 rounded-xl sm:rounded-full text-[11px] sm:text-xs font-semibold transition whitespace-nowrap">
                        Semua ({{ $webProjects->count() + $designProjects->count() }})
                    </button>
                    <button @click="tab = 'web'"
                            :class="tab === 'web' ? 'bg-paper text-cabinDark shadow' : 'text-paper/70 hover:text-paper'"
                            class="flex-1 sm:flex-none px-3.5 sm:px-4 py-2 rounded-xl sm:rounded-full text-[11px] sm:text-xs font-semibold transition whitespace-nowrap">
                        Web & UI/UX ({{ $webProjects->count() }})
                    </button>
                    <button @click="tab = 'design'"
                            :class="tab === 'design' ? 'bg-seat text-white shadow' : 'text-paper/70 hover:text-paper'"
                            class="flex-1 sm:flex-none px-3.5 sm:px-4 py-2 rounded-xl sm:rounded-full text-[11px] sm:text-xs font-semibold transition whitespace-nowrap">
                        Design ({{ $designProjects->count() }})
                    </button>
                </div>
            </div>

            <div x-show="tab === 'all' || tab === 'web'" x-transition class="mt-10 sm:mt-12">
                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="h-2 w-2 rounded-full bg-brass"></span>
                    <h2 class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.2em] text-brass">Track A — Website & UI/UX</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @forelse($webProjects as $project)
                        <article @click="openModal({{ Js::from($project) }})"
                                 class="cursor-pointer group bg-cabinSoft/65 backdrop-blur-sm rounded-2xl border border-paper/15 overflow-hidden hover:border-brass/60 hover:-translate-y-1 transition-all duration-300 flex flex-col shadow-xl">
                            <div class="relative aspect-[16/10] overflow-hidden bg-cabin">
                                <img src="{{ Storage::disk('s3')->url($project->thumbnail) }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <span class="absolute top-3 left-3 bg-cabinDark/85 text-brass border border-brass/30 font-mono text-[10px] uppercase tracking-widest px-2.5 py-1 rounded-full">
                                    {{ $project->category ?? 'Web / UI/UX' }}
                                </span>
                            </div>

                            <div class="p-4 sm:p-5 flex flex-col flex-grow">
                                <h3 class="font-sans font-bold tracking-tight text-xl sm:text-2xl text-paper group-hover:text-[#F6D3B3] transition leading-snug">
                                    {{ $project->title }}
                                </h3>
                                <p class="mt-2 text-xs text-paper/70 leading-relaxed line-clamp-3">
                                    {{ $project->summary }}
                                </p>

                                @if($project->tools)
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach($project->tools as $tool)
                                            <span class="font-mono text-[9px] px-2 py-0.5 rounded bg-cabinDark text-paper/80 border border-paper/10">
                                                {{ $tool }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-auto pt-4">
                                    <div class="border-t border-dashed border-paper/15 pt-3.5 flex items-center justify-between gap-2">
                                        <button @click="openModal({{ Js::from($project) }})"
                                                class="text-[11px] font-mono uppercase tracking-wider font-bold text-brass hover:text-seat transition">
                                            [ Case Study ]
                                        </button>

                                        @if($project->live_url)
                                            <a href="{{ $project->live_url }}" target="_blank" @click.stop
                                               class="bg-paper text-cabinDark text-[11px] font-semibold px-3.5 py-1.5 rounded-full hover:bg-seat hover:text-white transition">
                                                Demo ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-12 text-center bg-cabinSoft/40 rounded-2xl border border-dashed border-paper/15">
                            <p class="font-mono text-xs text-paper/55">Belum ada proyek Website & UI/UX.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div x-show="tab === 'all' || tab === 'design'" x-transition class="mt-12 sm:mt-16">
                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="h-2 w-2 rounded-full bg-seat"></span>
                    <h2 class="font-mono text-[11px] sm:text-xs uppercase tracking-[0.2em] text-seat">Track B — Design & Branding</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @forelse($designProjects as $project)
                        <article @click="openModal({{ Js::from($project) }})"
                                 class="group cursor-pointer bg-cabinSoft/65 backdrop-blur-sm rounded-2xl border border-paper/15 p-2.5 sm:p-3 hover:border-seat/60 hover:-translate-y-1 transition-all duration-300 shadow-xl">
                            <div class="relative aspect-square rounded-xl overflow-hidden bg-cabin">
                                <img src="{{ Storage::disk('s3')->url($project->thumbnail) }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-cabinDark/0 group-hover:bg-cabinDark/45 transition flex items-center justify-center">
                                    <span class="opacity-0 group-hover:opacity-100 transition bg-paper text-cabinDark font-mono text-xs px-4 py-2 rounded-full">
                                        Lihat Detail
                                    </span>
                                </div>
                            </div>
                            <div class="pt-3 sm:pt-3.5 pb-1 px-1 flex items-center justify-between gap-2">
                                <h3 class="font-semibold text-sm text-paper truncate">{{ $project->title }}</h3>
                                <span class="font-mono text-[10px] uppercase text-seat flex-shrink-0">
                                    {{ $project->category ?? 'Design' }}
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full py-12 text-center bg-cabinSoft/40 rounded-2xl border border-dashed border-seat/30">
                            <p class="font-mono text-xs text-paper/55">Belum ada karya Design & Branding.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <footer class="border-t border-paper/10 py-5 sm:py-6 px-4 text-center font-mono text-[10px] sm:text-[11px] text-paper/45">
        © {{ date('Y') }} Portofolio
    </footer>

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
</body>
</html>