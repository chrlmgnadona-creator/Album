<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shot Types & Camera Movement — Dual-Photo Album</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2367e8f9' stroke-width='1.8'%3E%3Crect width='24' height='24' rx='6' fill='%23090c10' stroke='none'/%3E%3Ccircle cx='12' cy='12' r='8.5'/%3E%3Cpath d='M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83M16.62 12l-5.74 9.94'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                },
            },
        };
    </script>
    <style>
        :root {
            --paper: #090C10;
            --ink: #F1F5F9;
            --amber-glow: rgba(217, 119, 6, 0.24);
            --cyan-optics: rgba(6, 182, 212, 0.28);
            --storm-rim: 0.14;
        }

        /* Subtle Analog Film Grain Overlay */
        .film-grain {
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.055'/%3E%3C/svg%3E");
        }

        /* Film Burn / Light Leak Corner Vignettes */
        .light-leaks {
            background-image:
                radial-gradient(circle at 0% 0%, rgba(245, 158, 11, 0.085), transparent 36%),
                radial-gradient(circle at 100% 100%, rgba(34, 211, 238, 0.085), transparent 38%);
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;
        }

        /* Dark Architectural Drafting Grid with Optical Cyan & Amber Ambient Glow */
        .drafting-grid {
            background-color: #090C10;
            background-size: 36px 36px;
            background-image:
                radial-gradient(circle at 85% 12%, rgba(6, 182, 212, 0.11), transparent 45%),
                radial-gradient(circle at 12% 78%, rgba(217, 119, 6, 0.085), transparent 48%),
                linear-gradient(to right, rgba(148, 163, 184, 0.045) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.045) 1px, transparent 1px);
        }

        /* Rain & Lightning Canvas Layer */
        #rain-canvas {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 2;
            opacity: 0.82;
            transition: opacity 0.35s ease;
        }

        /* Subtle Sky Flash Overlay Synced with Lightning Strikes */
        #lightning-flash {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 1;
            opacity: 0;
            background: radial-gradient(circle at 70% 10%, rgba(165, 243, 252, 0.18), rgba(6, 182, 212, 0.06) 45%, transparent 78%);
            transition: opacity 75ms ease-out;
        }

        /* 35mm Sprocket Perforations with Dual-Spectrum Accent */
        .sprocket-strip {
            background-image: repeating-linear-gradient(
                to right,
                transparent 0px,
                transparent 10px,
                rgba(103, 232, 249, 0.25) 10px,
                rgba(103, 232, 249, 0.25) 18px,
                transparent 18px,
                transparent 28px
            );
        }

        /* Viewfinder Corner Brackets (Optical Cyan Precision) */
        .reticle-tl, .reticle-tr, .reticle-bl, .reticle-br {
            position: absolute;
            width: 11px;
            height: 11px;
            border-color: rgba(103, 232, 249, 0.92);
            box-shadow: 0 0 8px rgba(6, 182, 212, 0.45);
            pointer-events: none;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            opacity: 0;
        }
        .group:hover .reticle-tl,
        .group:hover .reticle-tr,
        .group:hover .reticle-bl,
        .group:hover .reticle-br {
            opacity: 1;
        }
        .reticle-tl { top: 8px; left: 8px; border-top-width: 1.5px; border-left-width: 1.5px; }
        .reticle-tr { top: 8px; right: 8px; border-top-width: 1.5px; border-right-width: 1.5px; }
        .reticle-bl { bottom: 8px; left: 8px; border-bottom-width: 1.5px; border-left-width: 1.5px; }
        .reticle-br { bottom: 8px; right: 8px; border-bottom-width: 1.5px; border-right-width: 1.5px; }
        .group:hover .reticle-tl { transform: translate(2px, 2px); }
        .group:hover .reticle-tr { transform: translate(-2px, 2px); }
        .group:hover .reticle-bl { transform: translate(2px, -2px); }
        .group:hover .reticle-br { transform: translate(-2px, -2px); }

        /* Dual-Spectrum Anamorphic Lens Flare Sweep (Amber + Cyan) */
        .anamorphic-flare {
            background: linear-gradient(
                90deg,
                transparent 0%,
                rgba(6, 182, 212, 0.0) 15%,
                rgba(34, 211, 238, 0.8) 42%,
                rgba(251, 191, 36, 0.8) 58%,
                rgba(251, 191, 36, 0.0) 85%,
                transparent 100%
            );
            transform: translateX(-110%);
            transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .group:hover .anamorphic-flare {
            transform: translateX(110%);
        }

        /* Dual-Plate Optical Bridge */
        .optical-bridge {
            box-shadow:
                0 0 0 1px rgba(6, 182, 212, 0.45),
                0 8px 20px -4px rgba(0, 0, 0, 0.65);
        }

        /* Dark Editorial Card Elevation with Storm Lightning Rim Reflection */
        .contact-sheet-card {
            box-shadow:
                0 0 0 1px rgba(34, 211, 238, calc(0.06 + var(--storm-rim) * 0.65)),
                0 0 28px -8px rgba(34, 211, 238, calc(var(--storm-rim) * 0.45)),
                0 22px 44px -26px rgba(0, 0, 0, 0.75);
        }
        .contact-sheet-card:hover {
            box-shadow:
                0 0 0 1px rgba(34, 211, 238, 0.38),
                0 0 32px -6px rgba(251, 191, 36, 0.14),
                0 28px 56px -22px rgba(8, 51, 68, 0.55);
        }

        /* Rule-of-Thirds & Framing Grid Overlay */
        .framing-grid-overlay {
            background-image:
                linear-gradient(to right, rgba(103, 232, 249, 0.35) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(103, 232, 249, 0.35) 1px, transparent 1px);
            background-size: 33.3333% 33.3333%;
        }

        /* Recording & Telemetry Pulse */
        @keyframes recPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.35; transform: scale(0.85); }
        }
        .rec-dot {
            animation: recPulse 2.2s ease-in-out infinite;
        }
    </style>
</head>
<body class="drafting-grid text-slate-100 font-sans antialiased min-h-screen flex flex-col selection:bg-cyan-500 selection:text-slate-950 relative">

    <!-- Background Lightning Flash, Rain & Film Burn Light Leak Layers -->
    <div id="lightning-flash" aria-hidden="true"></div>
    <canvas id="rain-canvas" aria-hidden="true"></canvas>
    <div id="light-leaks" aria-hidden="true" class="fixed inset-0 pointer-events-none z-[3] light-leaks"></div>

    <!-- Subtle Analog Film Grain Layer -->
    <div aria-hidden="true" class="fixed inset-0 pointer-events-none z-40 film-grain"></div>

    <!-- Top Cinema Timecode & Aperture Header -->
    <header class="bg-[#090C10]/85 backdrop-blur-md border-b border-white/10 sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('album.index') }}" class="group flex items-center gap-3.5 font-semibold text-white tracking-tight">
                <!-- Custom SVG Aperture Iris Mark with Optical Cyan Accent -->
                <span class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-900 text-cyan-300 ring-1 ring-inset ring-cyan-400/35 shadow-sm overflow-hidden group-hover:bg-cyan-950 group-hover:text-amber-200 transition-colors">
                    <svg class="w-5 h-5 transition-transform duration-700 ease-out group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9.5" />
                        <path d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83M16.62 12l-5.74 9.94" />
                    </svg>
                </span>
                <div class="flex flex-col">
                    <span class="text-sm sm:text-[15px] font-semibold tracking-tight leading-none">Media Production Album</span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.22em] text-cyan-400/80 mt-1 hidden sm:inline">35MM OPTICAL REFERENCE ARCHIVE</span>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                <button
                    type="button"
                    id="storm-toggle-btn"
                    onclick="toggleStorm()"
                    class="inline-flex items-center gap-1.5 font-mono text-[11px] tracking-wider text-cyan-200 bg-cyan-950/50 hover:bg-cyan-900/60 border border-cyan-400/30 rounded-md px-2.5 py-1 transition-colors"
                    title="Toggle background rain and lightning"
                >
                    <span id="storm-indicator" class="h-1.5 w-1.5 rounded-full bg-cyan-400 rec-dot"></span>
                    <span id="storm-label">STORM: ON</span>
                </button>
                <button
                    type="button"
                    onclick="manualLightningStrike()"
                    class="hidden sm:inline-flex items-center gap-1 font-mono text-[11px] tracking-wider text-amber-200 bg-amber-500/10 hover:bg-amber-500/20 border border-amber-400/30 rounded-md px-2.5 py-1 transition-colors"
                    title="Trigger lightning strike"
                >
                    <span>&#9889; STRIKE</span>
                </button>
                <span class="hidden lg:inline-flex items-center gap-2 font-mono text-[11px] tracking-wider text-slate-300 bg-cyan-950/40 border border-cyan-500/25 rounded-md px-2.5 py-1">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 rec-dot shadow-[0_0_8px_rgba(34,211,238,0.85)]"></span>
                    24.00 FPS &bull; DUAL-PLATE
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-900/90 border border-white/12 px-3 sm:px-3.5 py-1.5 text-xs font-medium text-slate-200 shadow-2xs tabular-nums">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                    {{ $shots->count() }} {{ \Illuminate\Support\Str::plural('shot type', $shots->count()) }}
                    ({{ $shots->count() * 2 }} photos)
                </span>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8 sm:py-12 space-y-10 relative z-10">

        <!-- Album Cover Banner: Cinema Viewfinder Edition -->
        <section class="bg-[#0F131A] rounded-3xl border border-white/12 contact-sheet-card overflow-hidden relative">
            <!-- Top Clapper / Film Strip Rule -->
            <div class="h-2 w-full bg-black sprocket-strip border-b border-cyan-400/20"></div>

            <div class="grid md:grid-cols-12">
                <div class="md:col-span-5 h-64 md:h-auto min-h-[300px] bg-black relative overflow-hidden group">
                    <img
                        src="https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1000&q=80"
                        alt="Film production camera album cover"
                        class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700 ease-out"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-[#090C10]/90 via-cyan-950/20 to-[#090C10]/35"></div>

                    <!-- Optical Viewfinder HUD Overlay -->
                    <div aria-hidden="true" class="absolute inset-4 border border-cyan-300/25 rounded-xl pointer-events-none flex flex-col justify-between p-3">
                        <div class="flex items-center justify-between font-mono text-[10px] tracking-widest text-cyan-200/85">
                            <span>REC &bull; 00:00:24:00</span>
                            <span>1.85:1 FLAT</span>
                        </div>
                        <!-- Center Crosshair -->
                        <div class="self-center relative w-8 h-8 flex items-center justify-center opacity-75">
                            <span class="absolute w-full h-[1px] bg-cyan-300/85"></span>
                            <span class="absolute h-full w-[1px] bg-cyan-300/85"></span>
                            <span class="w-3 h-3 rounded-full border border-amber-300/90"></span>
                        </div>
                        <div class="h-5"></div>
                    </div>

                    <span class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-full bg-slate-950/85 backdrop-blur-md border border-cyan-400/25 text-slate-100 text-[11px] font-medium tracking-wide px-3.5 py-1.5 shadow-lg">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 shadow-[0_0_6px_rgba(34,211,238,0.85)]"></span>
                        Creative Media Production
                    </span>
                </div>

                <div class="md:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center bg-gradient-to-br from-[#121721] via-[#0F141D] to-[#0B1218] relative overflow-hidden">
                    <!-- Decorative Architectural Framing Ratio Marks -->
                    <svg aria-hidden="true" class="hidden lg:block absolute -right-10 -bottom-10 w-64 h-64 text-cyan-400/[0.06] pointer-events-none" viewBox="0 0 200 200" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="10" y="30" width="180" height="140" />
                        <line x1="70" y1="30" x2="70" y2="170" />
                        <line x1="130" y1="30" x2="130" y2="170" />
                        <line x1="10" y1="76" x2="190" y2="76" />
                        <line x1="10" y1="124" x2="190" y2="124" />
                        <circle cx="100" cy="100" r="46" />
                    </svg>

                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="inline-block h-[1px] w-6 bg-gradient-to-r from-cyan-400 to-amber-400"></span>
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.2em] text-cyan-300">
                            Visual Reference Collection &bull; 2 Examples Per Shot
                        </p>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-5xl text-white tracking-tight leading-[1.05]">
                        An Introduction to Shot Types &amp; Camera Movement
                    </h1>

                    <p class="mt-4 text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
                        Every shot type and camera technique from the lecture deck is paired with two visual plates. Click any card to inspect both photos and full production notes.
                    </p>

                    <div class="mt-7 pt-5 border-t border-white/10 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-slate-400 tabular-nums">
                        <span class="inline-flex items-center gap-2 text-slate-100 font-semibold">
                            <span class="font-mono text-[10px] px-1.5 py-0.5 rounded bg-cyan-950 text-cyan-300 ring-1 ring-cyan-400/35">DECK</span>
                            {{ $totalCount }} shot categories
                        </span>
                        <span class="text-slate-600">&bull;</span>
                        <span>{{ $totalCount * 2 }} total photos</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Category Filter Tabs -->
        <nav aria-label="Album categories" class="flex flex-wrap items-center gap-2">
            @foreach ($categories as $key => $label)
                @php
                    $isActive = $activeCategory === $key;
                    $url = $key === 'all' ? route('album.index') : route('album.index', ['category' => $key]);
                @endphp
                <a
                    href="{{ $url }}"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-medium tracking-tight transition-all duration-200 {{ $isActive
                        ? 'bg-cyan-500/15 text-cyan-200 shadow-sm ring-1 ring-cyan-400/50'
                        : 'bg-[#10151E]/90 text-slate-300 border border-white/10 hover:border-cyan-400/35 hover:bg-[#151C28] hover:text-white' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <!-- Dual-Photo Contact Sheet Grid -->
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-7">
            @foreach ($shots as $shot)
                <article
                    data-shot-index="{{ $loop->index }}"
                    onclick='openLightbox(@json($shot), {{ $loop->index }})'
                    class="group cursor-pointer bg-[#0F131A] rounded-2xl border border-white/12 p-4 sm:p-5 contact-sheet-card hover:-translate-y-1 hover:border-cyan-400/35 transition-all duration-300 flex flex-col relative overflow-hidden"
                >
                    <!-- Dual-Spectrum Anamorphic Flare Sweep on Hover -->
                    <div aria-hidden="true" class="anamorphic-flare absolute top-0 left-0 right-0 h-[2px] pointer-events-none z-20"></div>

                    <!-- Contact Sheet Header Strip -->
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-white/10 font-mono text-[10px] tracking-widest text-slate-400 uppercase">
                        <span class="flex items-center gap-2">
                            <span class="text-slate-200 font-semibold">PLATE {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-cyan-400">//</span>
                            <span>DUAL COMPARISON</span>
                        </span>
                        <span class="group-hover:text-cyan-300 transition-colors">A / B FRAME</span>
                    </div>

                    <!-- Two-Photo Side-by-Side Optical Frame -->
                    <div class="grid grid-cols-2 gap-3 relative">
                        @foreach ($shot['images'] as $index => $imgUrl)
                            <div class="aspect-[4/3] w-full overflow-hidden rounded-xl bg-black ring-1 ring-inset ring-white/12 relative">
                                <img
                                    src="{{ $imgUrl }}"
                                    alt="{{ $shot['title'] }} - Example {{ $index + 1 }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-[1.05] transition-transform duration-500 ease-out"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-transparent to-cyan-950/20 opacity-80 group-hover:opacity-95 transition-opacity"></div>

                                <!-- Viewfinder Focus Reticles -->
                                <span aria-hidden="true" class="reticle-tl"></span>
                                <span aria-hidden="true" class="reticle-tr"></span>
                                <span aria-hidden="true" class="reticle-bl"></span>
                                <span aria-hidden="true" class="reticle-br"></span>

                                <span class="absolute bottom-2.5 right-2.5 rounded-md bg-slate-950/85 backdrop-blur-sm border border-cyan-400/25 px-2 py-0.5 font-mono text-[10px] font-medium tracking-wider uppercase text-cyan-100 tabular-nums">
                                    Pic {{ $index + 1 }}
                                </span>
                            </div>
                        @endforeach

                        <!-- Center Optical Link Badge Between Both Plates -->
                        <div aria-hidden="true" class="hidden sm:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-10 h-7 w-7 rounded-full bg-slate-900/95 backdrop-blur-md optical-bridge items-center justify-center text-cyan-300 group-hover:scale-110 group-hover:bg-cyan-400 group-hover:text-slate-950 transition-all duration-300">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3" />
                            </svg>
                        </div>

                        <span class="absolute top-2.5 left-2.5 rounded-full bg-slate-950/90 backdrop-blur-md border border-white/15 px-3 py-1 text-[11px] font-semibold tracking-wide text-white shadow-sm">
                            {{ $shot['tag'] }}
                        </span>
                    </div>

                    <div class="pt-4 pb-1 px-0.5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-baseline justify-between gap-3">
                                <h2 class="text-lg sm:text-[19px] font-semibold text-white tracking-tight group-hover:text-cyan-300 transition-colors">
                                    {{ $shot['title'] }}
                                </h2>
                                <span class="font-mono text-[11px] font-medium text-amber-300 bg-amber-500/10 border border-amber-400/25 px-2.5 py-0.5 rounded-full shrink-0 tabular-nums">
                                    {{ $shot['date_label'] }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-slate-300 leading-relaxed line-clamp-2">
                                {{ $shot['caption'] }}
                            </p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs font-medium text-slate-400 group-hover:text-white transition-colors">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-600 group-hover:bg-cyan-400 transition-colors"></span>
                                Inspect dual plates &amp; notes
                            </span>
                            <span aria-hidden="true" class="font-mono text-xs text-cyan-400 translate-x-0 group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

    </main>

    <!-- Dual-Photo Lightbox Screening Modal -->
    <div
        id="lightbox"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 backdrop-blur-md p-4 sm:p-6"
        onclick="if (event.target === this) closeLightbox()"
    >
        <div class="bg-[#0F131A] rounded-3xl max-w-5xl w-full overflow-hidden border border-cyan-400/25 shadow-2xl">
            <!-- Cinema Film Sprocket Top Bar -->
            <div class="bg-black px-5 py-2.5 border-b border-cyan-400/15 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 font-mono text-[11px] tracking-widest text-cyan-200/80 uppercase">
                    <span class="h-2 w-2 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.85)]"></span>
                    <span>SCREENING ROOM &bull; DUAL-PLATE COMPARISON</span>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <button
                        type="button"
                        id="framing-grid-btn"
                        onclick="toggleFramingGrid()"
                        class="font-mono text-[10px] tracking-wider uppercase px-2.5 py-1 rounded-md bg-white/5 hover:bg-cyan-500/20 text-slate-300 hover:text-cyan-200 border border-white/10 transition-colors"
                        title="Toggle rule-of-thirds framing grid"
                    >
                        3x3 Grid
                    </button>
                    <button
                        type="button"
                        onclick="cycleLightboxShot(-1)"
                        class="h-8 px-2.5 rounded-md bg-white/10 border border-white/15 text-slate-200 hover:bg-cyan-400 hover:text-slate-950 font-mono text-xs transition-colors"
                        title="Previous shot (Left Arrow)"
                    >
                        &larr;
                    </button>
                    <button
                        type="button"
                        onclick="cycleLightboxShot(1)"
                        class="h-8 px-2.5 rounded-md bg-white/10 border border-white/15 text-slate-200 hover:bg-cyan-400 hover:text-slate-950 font-mono text-xs transition-colors"
                        title="Next shot (Right Arrow)"
                    >
                        &rarr;
                    </button>
                    <button
                        type="button"
                        onclick="closeLightbox()"
                        aria-label="Close modal"
                        class="h-8 w-8 rounded-full bg-white/10 border border-cyan-400/25 text-slate-200 hover:bg-cyan-400 hover:text-slate-950 transition-colors flex items-center justify-center text-lg leading-none"
                    >
                        &times;
                    </button>
                </div>
            </div>

            <div class="relative bg-black p-3.5 sm:p-5">
                <div id="lb-plates-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                    <div id="lb-plate-1" onclick="toggleFocusPlate(1)" class="cursor-pointer aspect-[4/3] overflow-hidden rounded-xl bg-slate-900 ring-1 ring-cyan-400/20 relative group/p1">
                        <img id="lb-image-1" src="" alt="" class="w-full h-full object-cover transition-transform duration-300 group-hover/p1:scale-[1.02]">
                        <div aria-hidden="true" class="lb-framing-grid hidden absolute inset-0 framing-grid-overlay pointer-events-none"></div>
                        <span class="absolute bottom-3 left-3 rounded-full bg-slate-950/85 backdrop-blur-sm border border-cyan-400/25 px-3 py-1 font-mono text-[11px] font-medium tracking-wide text-cyan-100">Photo 1</span>
                        <span class="absolute bottom-3 right-3 rounded-md bg-slate-950/75 px-2 py-0.5 font-mono text-[10px] text-slate-300 opacity-80">Click to focus</span>
                    </div>
                    <div id="lb-plate-2" onclick="toggleFocusPlate(2)" class="cursor-pointer aspect-[4/3] overflow-hidden rounded-xl bg-slate-900 ring-1 ring-cyan-400/20 relative group/p2">
                        <img id="lb-image-2" src="" alt="" class="w-full h-full object-cover transition-transform duration-300 group-hover/p2:scale-[1.02]">
                        <div aria-hidden="true" class="lb-framing-grid hidden absolute inset-0 framing-grid-overlay pointer-events-none"></div>
                        <span class="absolute bottom-3 left-3 rounded-full bg-slate-950/85 backdrop-blur-sm border border-cyan-400/25 px-3 py-1 font-mono text-[11px] font-medium tracking-wide text-cyan-100">Photo 2</span>
                        <span class="absolute bottom-3 right-3 rounded-md bg-slate-950/75 px-2 py-0.5 font-mono text-[10px] text-slate-300 opacity-80">Click to focus</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-gradient-to-b from-[#121721] via-[#0F141D] to-[#0B1218]">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-white/10">
                    <h3 id="lb-title" class="font-serif text-2xl sm:text-3xl text-white tracking-tight"></h3>
                    <div class="flex items-center gap-2">
                        <span id="lb-meta" class="font-mono text-xs font-semibold tracking-wide px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-400/25 text-cyan-200"></span>
                        <button
                            type="button"
                            id="copy-notes-btn"
                            onclick="copyShotNotes()"
                            class="font-mono text-[11px] px-3 py-1 rounded-full bg-amber-500/10 hover:bg-amber-500/20 border border-amber-400/25 text-amber-200 transition-colors"
                        >
                            Copy Notes
                        </button>
                    </div>
                </div>
                <p id="lb-caption" class="mt-4 text-slate-200 text-sm sm:text-base leading-relaxed"></p>
                <p id="lb-notes" class="mt-3 text-slate-300 text-xs sm:text-sm leading-relaxed bg-white/[0.03] border border-white/10 rounded-xl p-4"></p>
            </div>
        </div>
    </div>

    <script>
        let stormEnabled = true;
        let triggerManualLightning = null;
        let activeShotData = null;
        let activeShotIndex = -1;
        let focusedPlate = 0;
        let framingGridActive = false;

        function setStormRimIntensity(val) {
            document.documentElement.style.setProperty('--storm-rim', String(val));
        }

        function toggleStorm() {
            stormEnabled = !stormEnabled;
            const canvas = document.getElementById('rain-canvas');
            const flashEl = document.getElementById('lightning-flash');
            const label = document.getElementById('storm-label');
            const dot = document.getElementById('storm-indicator');

            if (canvas) {
                canvas.style.opacity = stormEnabled ? '0.82' : '0';
            }
            if (!stormEnabled && flashEl) {
                flashEl.style.opacity = '0';
                setStormRimIntensity(0.05);
            }
            if (label) {
                label.textContent = stormEnabled ? 'STORM: ON' : 'STORM: OFF';
            }
            if (dot) {
                dot.className = stormEnabled
                    ? 'h-1.5 w-1.5 rounded-full bg-cyan-400 rec-dot'
                    : 'h-1.5 w-1.5 rounded-full bg-slate-500';
            }
        }

        function manualLightningStrike() {
            if (typeof triggerManualLightning === 'function') {
                triggerManualLightning(performance.now());
            }
        }

        (function initBackgroundRainAndLightning() {
            const canvas = document.getElementById('rain-canvas');
            const flashEl = document.getElementById('lightning-flash');
            const leaksEl = document.getElementById('light-leaks');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let width = 0;
            let height = 0;
            let drops = [];
            let bolts = [];
            let nextStrikeAt = performance.now() + 2600 + Math.random() * 4200;

            function resize() {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = width * dpr;
                canvas.height = height * dpr;
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                const count = Math.min(Math.floor((width * height) / 14000), 140);
                drops = Array.from({ length: count }, () => createDrop(true));
            }

            function createDrop(randomY = false) {
                const depth = Math.random();
                const isAmberAccent = Math.random() < 0.14;
                return {
                    x: Math.random() * (width + 120) - 60,
                    y: randomY ? Math.random() * height : -30 - Math.random() * 120,
                    len: 10 + depth * 18,
                    speedY: 7 + depth * 11,
                    speedX: -1.1 - depth * 1.1,
                    width: 0.7 + depth * 0.8,
                    alpha: 0.12 + depth * 0.28,
                    color: isAmberAccent ? '251, 191, 36' : '103, 232, 249',
                };
            }

            function createBolt() {
                const startX = width * (0.18 + Math.random() * 0.64);
                let x = startX;
                let y = 0;
                const segments = [{ x, y }];
                const steps = 9 + Math.floor(Math.random() * 6);
                const targetY = height * (0.36 + Math.random() * 0.34);
                const stepY = targetY / steps;

                for (let i = 1; i <= steps; i++) {
                    x += (Math.random() - 0.52) * 58;
                    y = i * stepY;
                    segments.push({ x, y });
                }

                const branches = [];
                for (let i = 2; i < segments.length - 2; i++) {
                    if (Math.random() < 0.42) {
                        const origin = segments[i];
                        let bx = origin.x;
                        let by = origin.y;
                        const branchPts = [{ x: bx, y: by }];
                        const bSteps = 3 + Math.floor(Math.random() * 3);
                        const dir = Math.random() < 0.5 ? -1 : 1;
                        for (let b = 1; b <= bSteps; b++) {
                            bx += dir * (12 + Math.random() * 18);
                            by += 14 + Math.random() * 18;
                            branchPts.push({ x: bx, y: by });
                        }
                        branches.push(branchPts);
                    }
                }

                return {
                    segments,
                    branches,
                    life: 1,
                    decay: 0.055 + Math.random() * 0.03,
                };
            }

            function triggerLightning(now, forced = false) {
                if (!stormEnabled && !forced) return;
                bolts.push(createBolt());
                setStormRimIntensity(0.95);
                setTimeout(() => setStormRimIntensity(0.22), 260);

                if (flashEl) {
                    flashEl.style.opacity = String(0.55 + Math.random() * 0.35);
                    setTimeout(() => {
                        flashEl.style.opacity = '0.18';
                    }, 70);
                    setTimeout(() => {
                        flashEl.style.opacity = '0.75';
                    }, 135);
                    setTimeout(() => {
                        flashEl.style.opacity = '0';
                    }, 240);
                }
                nextStrikeAt = now + 3800 + Math.random() * 5800;
            }

            triggerManualLightning = (now) => triggerLightning(now, true);

            window.addEventListener('scroll', () => {
                if (!leaksEl) return;
                const shiftY = Math.min(window.scrollY * 0.04, 28);
                leaksEl.style.transform = `translate3d(0, ${-shiftY * 0.35}px, 0)`;
            }, { passive: true });

            function drawPolyline(pts, strokeStyle, lineWidth) {
                if (pts.length < 2) return;
                ctx.beginPath();
                ctx.moveTo(pts[0].x, pts[0].y);
                for (let i = 1; i < pts.length; i++) {
                    ctx.lineTo(pts[i].x, pts[i].y);
                }
                ctx.strokeStyle = strokeStyle;
                ctx.lineWidth = lineWidth;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.stroke();
            }

            function render(now) {
                ctx.clearRect(0, 0, width, height);

                if (stormEnabled && now >= nextStrikeAt) {
                    triggerLightning(now, false);
                }

                for (let b = bolts.length - 1; b >= 0; b--) {
                    const bolt = bolts[b];
                    const alpha = Math.max(0, bolt.life);

                    ctx.save();
                    ctx.globalCompositeOperation = 'lighter';
                    drawPolyline(bolt.segments, `rgba(34, 211, 238, ${alpha * 0.28})`, 8);
                    drawPolyline(bolt.segments, `rgba(165, 243, 252, ${alpha * 0.72})`, 2.4);
                    drawPolyline(bolt.segments, `rgba(255, 255, 255, ${alpha * 0.92})`, 1);

                    for (let k = 0; k < bolt.branches.length; k++) {
                        drawPolyline(bolt.branches[k], `rgba(34, 211, 238, ${alpha * 0.2})`, 4.5);
                        drawPolyline(bolt.branches[k], `rgba(165, 243, 252, ${alpha * 0.55})`, 1.2);
                    }
                    ctx.restore();

                    bolt.life -= bolt.decay;
                    if (bolt.life <= 0) {
                        bolts.splice(b, 1);
                    }
                }

                if (stormEnabled) {
                    for (let i = 0; i < drops.length; i++) {
                        const d = drops[i];
                        ctx.beginPath();
                        ctx.moveTo(d.x, d.y);
                        ctx.lineTo(d.x + d.speedX * 1.4, d.y + d.len);
                        ctx.strokeStyle = `rgba(${d.color}, ${d.alpha})`;
                        ctx.lineWidth = d.width;
                        ctx.lineCap = 'round';
                        ctx.stroke();

                        d.x += d.speedX;
                        d.y += d.speedY;

                        if (d.y > height + 40 || d.x < -80 || d.x > width + 80) {
                            drops[i] = createDrop(false);
                        }
                    }
                }
                requestAnimationFrame(render);
            }

            window.addEventListener('resize', resize);
            resize();
            requestAnimationFrame(render);
        })();

        function applyPlateFocusState() {
            const grid = document.getElementById('lb-plates-grid');
            const p1 = document.getElementById('lb-plate-1');
            const p2 = document.getElementById('lb-plate-2');
            if (!grid || !p1 || !p2) return;

            if (focusedPlate === 1) {
                grid.classList.remove('sm:grid-cols-2');
                grid.classList.add('grid-cols-1');
                p1.classList.remove('hidden');
                p2.classList.add('hidden');
            } else if (focusedPlate === 2) {
                grid.classList.remove('sm:grid-cols-2');
                grid.classList.add('grid-cols-1');
                p2.classList.remove('hidden');
                p1.classList.add('hidden');
            } else {
                grid.classList.add('sm:grid-cols-2');
                grid.classList.remove('grid-cols-1');
                p1.classList.remove('hidden');
                p2.classList.remove('hidden');
            }
        }

        function toggleFocusPlate(plateNum) {
            focusedPlate = focusedPlate === plateNum ? 0 : plateNum;
            applyPlateFocusState();
        }

        function toggleFramingGrid() {
            framingGridActive = !framingGridActive;
            const overlays = document.querySelectorAll('.lb-framing-grid');
            const btn = document.getElementById('framing-grid-btn');
            overlays.forEach((el) => {
                el.classList.toggle('hidden', !framingGridActive);
            });
            if (btn) {
                btn.classList.toggle('bg-cyan-500/25', framingGridActive);
                btn.classList.toggle('text-cyan-200', framingGridActive);
                btn.classList.toggle('border-cyan-400/40', framingGridActive);
            }
        }

        function copyShotNotes() {
            if (!activeShotData) return;
            const text = `${activeShotData.title} (${activeShotData.tag} • ${activeShotData.date_label})\n${activeShotData.caption}\nNotes: ${activeShotData.notes}`;
            const btn = document.getElementById('copy-notes-btn');
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    if (btn) {
                        const prev = btn.textContent;
                        btn.textContent = 'Copied!';
                        setTimeout(() => { btn.textContent = prev; }, 1400);
                    }
                });
            }
        }

        function openLightbox(shot, index = -1) {
            activeShotData = shot;
            activeShotIndex = index;
            focusedPlate = 0;
            applyPlateFocusState();

            document.getElementById('lb-image-1').src = shot.images[0];
            document.getElementById('lb-image-1').alt = `${shot.title} - Photo 1`;
            document.getElementById('lb-image-2').src = shot.images[1];
            document.getElementById('lb-image-2').alt = `${shot.title} - Photo 2`;
            document.getElementById('lb-title').textContent = shot.title;
            document.getElementById('lb-meta').textContent = `${shot.tag} • ${shot.date_label}`;
            document.getElementById('lb-caption').textContent = shot.caption;
            document.getElementById('lb-notes').textContent = shot.notes;

            const modal = document.getElementById('lightbox');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function cycleLightboxShot(delta) {
            const cards = Array.from(document.querySelectorAll('article[data-shot-index]'));
            if (!cards.length) return;
            const nextIdx = activeShotIndex < 0
                ? 0
                : (activeShotIndex + delta + cards.length) % cards.length;
            const targetCard = cards[nextIdx];
            if (targetCard) {
                targetCard.click();
            }
        }

        function closeLightbox() {
            const modal = document.getElementById('lightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            focusedPlate = 0;
            applyPlateFocusState();
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('lightbox');
            const isOpen = modal && !modal.classList.contains('hidden');
            if (e.key === 'Escape') closeLightbox();
            if (isOpen && e.key === 'ArrowLeft') cycleLightboxShot(-1);
            if (isOpen && e.key === 'ArrowRight') cycleLightboxShot(1);
        });
    </script>

</body>
</html>