<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
$initialState = get_state_payload();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($initialState['app_title']) ?></title>
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('pc_theme') || 'light';
                if (saved === 'dark') {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Sora:wght@400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Sora"', 'system-ui', 'sans-serif'],
                        display: ['"Syne"', '"Sora"', 'system-ui', 'sans-serif'],
                        mono: ['"IBM Plex Mono"', 'monospace'],
                    }
                }
            }
        };
    </script>
    <style>
        [x-cloak] { display: none !important; }

        :root {
            --bg-canvas: #eef4fb;
            --bg-canvas-glow: radial-gradient(1100px circle at 10% -8%, rgba(56, 189, 248, 0.20), transparent 58%),
                              radial-gradient(950px circle at 92% -4%, rgba(168, 85, 247, 0.14), transparent 54%);
            --bg-header: rgba(238, 244, 251, 0.90);
            --bg-cluster: #f8fbff;
            --bg-control: #e1ecf8;
            --bg-control-hover: #d1e2f5;
            --bg-sleeve: #ffffff;
            --bg-dock: rgba(248, 251, 255, 0.95);
            --bg-modal: #f9fcff;
            --bg-backdrop: rgba(9, 16, 32, 0.58);
            --border-subtle: #c8dbf2;
            --border-strong: #9fc0e8;
            --text-primary: #0b1528;
            --text-secondary: #2c4263;
            --text-muted: #516b91;
            --shadow-panel: 0 12px 28px -6px rgba(14, 34, 68, 0.12), 0 3px 8px -2px rgba(14, 34, 68, 0.07);
            --shadow-cluster: 0 3px 10px -2px rgba(14, 34, 68, 0.06), 0 1px 3px 0 rgba(14, 34, 68, 0.04);
            --scrollbar-track: #e4eef9;
            --scrollbar-thumb: #acc7e8;
            --scrollbar-hover: #85addb;
        }

        html.dark {
            --bg-canvas: #060913;
            --bg-canvas-glow: radial-gradient(1100px circle at 12% -10%, rgba(56, 189, 248, 0.16), transparent 56%),
                              radial-gradient(950px circle at 88% -5%, rgba(168, 85, 247, 0.15), transparent 54%);
            --bg-header: rgba(6, 9, 19, 0.90);
            --bg-cluster: #0c1222;
            --bg-control: #121b30;
            --bg-control-hover: #1b2845;
            --bg-sleeve: #ffffff;
            --bg-dock: rgba(12, 18, 34, 0.95);
            --bg-modal: #0e1629;
            --bg-backdrop: rgba(3, 5, 12, 0.82);
            --border-subtle: #1e2d4d;
            --border-strong: #324b7a;
            --text-primary: #f0f7ff;
            --text-secondary: #b8ceeb;
            --text-muted: #7d99be;
            --shadow-panel: 0 16px 34px -8px rgba(2, 6, 16, 0.72), 0 4px 12px -3px rgba(2, 6, 16, 0.50);
            --shadow-cluster: 0 4px 14px -2px rgba(2, 6, 16, 0.42);
            --scrollbar-track: #060913;
            --scrollbar-thumb: #223357;
            --scrollbar-hover: #354f82;
        }

        body {
            font-family: 'Sora', system-ui, sans-serif;
            background-color: var(--bg-canvas);
            background-image: var(--bg-canvas-glow);
            background-attachment: fixed;
            color: var(--text-primary);
            caret-color: #0284c7;
            transition: background-color 180ms ease, color 180ms ease;
        }

        ::selection {
            background-color: #0284c7;
            color: #ffffff;
        }

        .tabular-nums { font-variant-numeric: tabular-nums; }
        .card-aspect { aspect-ratio: 210 / 339; }
        .card-item-cv {
            content-visibility: auto;
            contain-intrinsic-size: 180px 288px;
        }
        .card-img-clean {
            clip-path: inset(3px);
        }

        .winter-emblem {
            background: linear-gradient(135deg, #0284c7 0%, #6366f1 55%, #a855f7 100%);
            box-shadow: 0 4px 14px -2px rgba(14, 165, 233, 0.42);
        }

        .telegram-pill {
            background-color: rgba(14, 165, 233, 0.13);
            border: 1px solid rgba(14, 165, 233, 0.35);
            color: #0369a1;
        }
        .telegram-pill:hover {
            background-color: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        html.dark .telegram-pill {
            background-color: rgba(56, 189, 248, 0.14);
            border-color: rgba(56, 189, 248, 0.36);
            color: #7dd3fc;
        }
        html.dark .telegram-pill:hover {
            background-color: #0284c7;
            border-color: #38bdf8;
            color: #ffffff;
        }

        .surface-header {
            background-color: var(--bg-header);
            border-bottom: 1px solid var(--border-subtle);
        }
        .surface-cluster {
            background-color: var(--bg-cluster);
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-cluster);
        }
        .surface-sleeve {
            background-color: var(--bg-sleeve);
            border: 1px solid var(--border-subtle);
            transition: background-color 180ms ease, border-color 180ms ease, transform 180ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 180ms ease;
        }
        .surface-sleeve:hover {
            box-shadow: 0 10px 22px -6px rgba(14, 165, 233, 0.22);
        }
        .surface-control {
            background-color: var(--bg-control);
            border: 1px solid var(--border-subtle);
            color: var(--text-secondary);
        }
        .surface-control:hover {
            background-color: var(--bg-control-hover);
            color: var(--text-primary);
        }
        .surface-dock {
            background-color: var(--bg-dock);
            border-top: 1px solid var(--border-subtle);
        }
        .surface-modal {
            background-color: var(--bg-modal);
            border: 1px solid var(--border-strong);
            box-shadow: var(--shadow-panel);
        }
        .surface-backdrop {
            background-color: var(--bg-backdrop);
        }
        .surface-input {
            background-color: var(--bg-control);
            border: 1px solid var(--border-subtle);
            color: var(--text-primary);
        }
        .surface-input::placeholder {
            color: var(--text-muted);
        }
        .text-theme-primary { color: var(--text-primary); }
        .text-theme-secondary { color: var(--text-secondary); }
        .text-theme-muted { color: var(--text-muted); }
        .border-theme-subtle { border-color: var(--border-subtle); }

        .binder-grid {
            display: grid;
            gap: 0.625rem;
        }
        @media (min-width: 640px) {
            .binder-grid {
                gap: 0.75rem;
            }
        }
        .elevated-panel {
            box-shadow: var(--shadow-panel);
        }
        .card-dock-transition {
            transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1), opacity 180ms cubic-bezier(0.22, 1, 0.36, 1);
        }
        :focus-visible {
            outline: 2px solid #0284c7;
            outline-offset: 2px;
        }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: var(--scrollbar-track); }
        ::-webkit-scrollbar-thumb { background: var(--scrollbar-thumb); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--scrollbar-hover); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        html.modal-open, body.modal-open {
            overflow: hidden !important;
            touch-action: none;
            -webkit-overflow-scrolling: auto;
        }
    </style>
</head>
<body class="min-h-screen antialiased overflow-x-hidden flex flex-col"
      :class="{ 'overflow-hidden modal-open': isAnyModalOpen }"
      x-data="photocardApp(<?= htmlspecialchars(json_encode($initialState), ENT_QUOTES, 'UTF-8') ?>)"
      @resize.window="viewportWidth = window.innerWidth"
      @paste.window="handleGlobalPaste($event)"
      @keydown.escape.window="closeModals()">

    <!-- Top Compact 2-Tier Sticky Header -->
    <header class="sticky top-0 z-30 surface-header backdrop-blur-md">
        <div class="max-w-[1720px] mx-auto px-3 sm:px-5 py-2.5 space-y-2">
            <!-- Tier 1: Winter-Core Brand + Telegram @swrn_r + Primary Actions + Theme Toggle + System Menu -->
            <div class="flex items-center justify-between gap-2 min-w-0">
                <!-- Left: Winter Star Emblem + Title + Telegram Contact Pill -->
                <div class="flex items-center gap-2 sm:gap-2.5 min-w-0 flex-1">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl winter-emblem flex items-center justify-center text-white shrink-0"
                         title="Winter-Core Archive">
                        <!-- Custom Winter 6-Axis Crystal Snowflake SVG -->
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 2v20M17 4l-5 4-5-4M7 20l5-4 5 4M3.34 7l17.32 10M6.8 5.2l1.46 6.13-6.13 1.47M17.2 18.8l-1.46-6.13 6.13-1.47M3.34 17L20.66 7M2.13 11.2l6.13 1.47-1.46 6.13M21.87 12.8l-6.13-1.47 1.46-6.13"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1 flex flex-col sm:flex-row sm:items-center gap-0.5 sm:gap-2">
                        <h1 class="font-sans font-extrabold text-xs sm:text-base lg:text-lg tracking-tight text-theme-primary truncate"
                            x-text="appTitle"></h1>

                        <div class="flex items-center gap-1.5 min-w-0">
                            <a href="https://t.me/swrn_r"
                               target="_blank"
                               rel="noopener noreferrer"
                               title="Contact Hafiz on Telegram (@swrn_r)"
                               class="telegram-pill inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-mono font-bold transition shrink-0">
                                <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M21.944 2.506a1.5 1.5 0 0 0-1.613-.232L2.47 9.816a1.5 1.5 0 0 0 .105 2.808l4.755 1.585 1.838 5.515a1.5 1.5 0 0 0 2.536.535l2.742-2.992 4.588 3.365a1.5 1.5 0 0 0 2.353-.897l2.99-15.702a1.5 1.5 0 0 0-.433-1.527ZM9.252 13.52l8.532-5.332-5.414 6.497-.86 2.866-1.258-4.031Z"/>
                                </svg>
                                <span>@swrn_r</span>
                            </a>

                            <span x-show="isAdmin" x-cloak
                                  class="hidden sm:inline-flex text-[10px] font-semibold px-1.5 py-0.5 rounded-md bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30 shrink-0">
                                Admin
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Primary Actions + Outside Dark/Light Toggle + Unified System & View Popover -->
                <div class="flex items-center gap-1.5 shrink-0">
                    <template x-if="isAdmin">
                        <div class="flex items-center gap-1.5">
                            <button @click="openAddModal()"
                                    class="px-2.5 sm:px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs flex items-center gap-1 elevated-panel transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                <span class="sm:hidden">Add</span>
                                <span class="hidden sm:inline">Add Card</span>
                            </button>

                            <button @click="toggleBatchMode()"
                                    :class="batchMode ? 'bg-amber-400 text-amber-950 border-amber-400 font-bold' : 'surface-control font-medium'"
                                    class="px-2 sm:px-2.5 py-1.5 rounded-lg border text-xs flex items-center gap-1 transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span x-text="batchMode ? 'Batch (' + selectedIds.length + ')' : 'Batch'"></span>
                            </button>
                        </div>
                    </template>

                    <!-- External One-Tap Light/Dark Mode Toggle -->
                    <button @click="toggleTheme()"
                            class="p-1.5 sm:px-2.5 sm:py-1.5 rounded-lg surface-control text-xs font-semibold flex items-center gap-1.5 transition"
                            :title="theme === 'dark' ? 'Switch to Glacier Light Mode' : 'Switch to Kwangya Dark Mode'"
                            :aria-label="theme === 'dark' ? 'Switch to Light Mode' : 'Switch to Dark Mode'">
                        <svg x-show="theme === 'dark'" x-cloak class="w-4 h-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                        </svg>
                        <svg x-show="theme !== 'dark'" class="w-4 h-4 text-sky-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/>
                        </svg>
                        <span class="hidden md:inline" x-text="theme === 'dark' ? 'Light' : 'Dark'"></span>
                    </button>

                    <!-- System & View Menu Popover -->
                    <div class="relative" @click.outside="systemMenuOpen = false">
                        <button @click="systemMenuOpen = !systemMenuOpen; eraMenuOpen = false"
                                :class="systemMenuOpen ? 'bg-sky-600 text-white border-sky-600' : 'surface-control'"
                                class="px-2.5 py-1.5 rounded-lg border text-xs font-semibold flex items-center gap-1.5 transition whitespace-nowrap"
                                aria-label="Open View and System Menu"
                                :aria-expanded="systemMenuOpen">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/></svg>
                            <span class="hidden sm:inline">System &amp; View</span>
                            <svg class="w-3 h-3 shrink-0 transition-transform duration-150" :class="systemMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>

                        <!-- Popover Panel -->
                        <div x-show="systemMenuOpen" x-cloak
                             class="absolute right-0 mt-2 w-64 rounded-xl surface-modal p-3 z-50 space-y-3">
                            <!-- Appearance -->
                            <div>
                                <div class="text-[11px] font-semibold text-theme-secondary mb-1.5">Appearance</div>
                                <div class="grid grid-cols-2 gap-1 p-0.5 rounded-lg surface-control">
                                    <button @click="if (theme !== 'light') toggleTheme()"
                                            :class="theme === 'light' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'"
                                            class="py-1.5 px-2 rounded-md text-xs flex items-center justify-center gap-1.5 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                                        <span>Light</span>
                                    </button>
                                    <button @click="if (theme !== 'dark') toggleTheme()"
                                            :class="theme === 'dark' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'"
                                            class="py-1.5 px-2 rounded-md text-xs flex items-center justify-center gap-1.5 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                                        <span>Dark</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Sort Order -->
                            <div>
                                <div class="text-[11px] font-semibold text-theme-secondary mb-1.5">Sort Order</div>
                                <div class="grid grid-cols-2 gap-1 p-0.5 rounded-lg surface-control">
                                    <button @click="sortBy = 'era'"
                                            :class="sortBy === 'era' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'"
                                            class="py-1.5 px-2 rounded-md text-xs transition">
                                        By Era
                                    </button>
                                    <button @click="sortBy = 'newest'"
                                            :class="sortBy === 'newest' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'"
                                            class="py-1.5 px-2 rounded-md text-xs transition">
                                        Newest
                                    </button>
                                </div>
                            </div>

                            <!-- Card Density -->
                            <div>
                                <div class="text-[11px] font-semibold text-theme-secondary mb-1.5">Card Density</div>
                                <div class="grid grid-cols-3 gap-1 p-0.5 rounded-lg surface-control font-mono">
                                    <button @click="cardSize = 'sm'" :class="cardSize === 'sm' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'" class="py-1 rounded-md text-xs transition">S</button>
                                    <button @click="cardSize = 'md'" :class="cardSize === 'md' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'" class="py-1 rounded-md text-xs transition">M</button>
                                    <button @click="cardSize = 'lg'" :class="cardSize === 'lg' ? 'bg-violet-600 text-white font-bold' : 'text-theme-secondary'" class="py-1 rounded-md text-xs transition">L</button>
                                </div>
                            </div>

                            <!-- System Tools -->
                            <div class="pt-2 border-t border-theme-subtle space-y-1.5">
                                <button x-show="isAdmin"
                                        @click="syncModalOpen = true; systemMenuOpen = false"
                                        class="w-full px-2.5 py-2 rounded-lg surface-control text-xs font-semibold flex items-center justify-between transition">
                                    <span class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375"/></svg>
                                        <span>DB Sync &amp; Backup</span>
                                    </span>
                                    <span class="text-[10px] font-mono text-theme-muted" x-text="dbSizeKb + ' KB'"></span>
                                </button>

                                <button @click="handleLockButton(); systemMenuOpen = false"
                                        class="w-full px-2.5 py-2 rounded-lg surface-control text-xs font-semibold flex items-center justify-between transition">
                                    <span class="flex items-center gap-2">
                                        <template x-if="isAdmin">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 119 0v3.75M3.75 21.75h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H3.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                        </template>
                                        <template x-if="!isAdmin">
                                            <svg class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                        </template>
                                        <span x-text="isAdmin ? 'Switch to Public View' : 'Unlock Admin Mode'"></span>
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tier 2: Status Tabs + Search + Artist & Era Popover Pickers -->
            <div class="pt-2 border-t border-theme-subtle flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2 min-w-0">
                <!-- Left: 5 Status Tabs (Scrollable inside mobile viewport without stretching page) -->
                <nav class="flex items-center gap-1 overflow-x-auto no-scrollbar min-w-0 max-w-full" aria-label="Photocard Status Tabs">
                    <template x-for="tab in statusTabs" :key="tab.key">
                        <button @click="setStatusTab(tab.key)"
                                :class="activeStatus === tab.key ? tab.activeClass : 'surface-control'"
                                class="px-2.5 sm:px-3 py-1.5 rounded-lg border text-xs font-semibold flex items-center gap-1.5 transition whitespace-nowrap shrink-0">
                            <span class="w-2 h-2 rounded-full shrink-0" :class="tab.dotClass"></span>
                            <span x-text="tab.label"></span>
                            <span class="px-1.5 py-0.5 rounded text-[11px] font-mono font-bold tabular-nums bg-black/10 dark:bg-black/35"
                                  x-text="counts[tab.key] ?? 0"></span>
                        </button>
                    </template>
                </nav>

                <!-- Right: Search Input + Artist Filter + Era Popover Picker -->
                <div class="flex items-center gap-1.5 w-full lg:w-auto min-w-0 flex-wrap sm:flex-nowrap">
                    <!-- Debounced Search Input -->
                    <div class="relative flex-1 lg:w-52 min-w-[140px]">
                        <input type="text"
                               :value="searchInput"
                               @input="onSearchInput($event.target.value)"
                               placeholder="Filter era, member, POB..."
                               aria-label="Filter photocards by era, member, POB, or note"
                               class="w-full pl-7 pr-6 py-1.5 rounded-lg surface-input text-xs focus:outline-none focus:border-violet-500">
                        <svg class="w-3.5 h-3.5 text-theme-muted absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                        <button x-show="searchInput !== ''" @click="clearSearch()" aria-label="Clear search" class="absolute right-2 top-1/2 -translate-y-1/2 text-theme-muted hover:text-theme-primary">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Artist / Member Popover Picker (shown when multiple artists exist or filtered) -->
                    <div x-show="availableArtistsForCurrentStatus.length > 1 || activeArtist !== 'ALL'" x-cloak
                         class="relative shrink-0" @click.outside="artistMenuOpen = false">
                        <button @click="artistMenuOpen = !artistMenuOpen; eraMenuOpen = false; systemMenuOpen = false"
                                :class="activeArtist !== 'ALL' || artistMenuOpen ? 'bg-sky-600 text-white border-sky-600 font-bold' : 'surface-control font-semibold'"
                                class="px-2.5 sm:px-3 py-1.5 rounded-lg border text-xs flex items-center gap-1.5 transition whitespace-nowrap"
                                aria-label="Filter by Artist">
                            <span class="truncate max-w-[110px] sm:max-w-[140px]"
                                  x-text="activeArtist === 'ALL' ? 'Artist: All' : activeArtist"></span>
                            <svg class="w-3 h-3 shrink-0 transition-transform duration-150" :class="artistMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>

                        <div x-show="artistMenuOpen" x-cloak
                             class="absolute right-0 mt-2 w-60 max-h-80 overflow-y-auto rounded-xl surface-modal p-2.5 z-50">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-theme-subtle">
                                <span class="text-[11px] font-bold text-theme-secondary">Select Artist / Member</span>
                                <button @click="setArtist('ALL'); artistMenuOpen = false"
                                        :class="activeArtist === 'ALL' ? 'text-sky-600 dark:text-sky-300 font-bold' : 'text-theme-muted hover:text-theme-primary'"
                                        class="text-[11px] font-mono">
                                    All (<span x-text="statusFilteredCards.length"></span>)
                                </button>
                            </div>
                            <div class="grid grid-cols-1 gap-1">
                                <template x-for="artItem in availableArtistsForCurrentStatus" :key="artItem.name">
                                    <button @click="setArtist(activeArtist === artItem.name ? 'ALL' : artItem.name); artistMenuOpen = false"
                                            :class="activeArtist === artItem.name ? 'bg-sky-600 text-white font-bold border-sky-600' : 'surface-control'"
                                            class="px-2.5 py-1.5 rounded-lg border text-[11px] flex items-center justify-between gap-1.5 transition text-left min-w-0">
                                        <span class="truncate" x-text="artItem.name"></span>
                                        <span class="font-mono text-[10px] tabular-nums px-1.5 py-0.5 rounded bg-black/10 dark:bg-black/35 shrink-0" x-text="artItem.count"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Era Popover Picker -->
                    <div class="relative shrink-0" @click.outside="eraMenuOpen = false">
                        <button @click="eraMenuOpen = !eraMenuOpen; artistMenuOpen = false; systemMenuOpen = false"
                                :class="activeEra !== 'ALL' || eraMenuOpen ? 'bg-violet-600 text-white border-violet-600 font-bold' : 'surface-control font-semibold'"
                                class="px-2.5 sm:px-3 py-1.5 rounded-lg border text-xs flex items-center gap-1.5 transition whitespace-nowrap"
                                aria-label="Filter by Era"
                                :aria-expanded="eraMenuOpen">
                            <span class="truncate max-w-[115px] sm:max-w-[160px]"
                                  x-text="activeEra === 'ALL' ? 'Era: All (' + availableErasForCurrentStatus.length + ')' : 'Era: ' + activeEra"></span>
                            <svg class="w-3 h-3 shrink-0 transition-transform duration-150" :class="eraMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>

                        <!-- 2-Column Era Picker Popover -->
                        <div x-show="eraMenuOpen" x-cloak
                             class="absolute right-0 mt-2 w-72 sm:w-80 max-h-80 overflow-y-auto rounded-xl surface-modal p-2.5 z-50">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-theme-subtle">
                                <span class="text-[11px] font-bold text-theme-secondary">Select Era</span>
                                <button @click="setEra('ALL'); eraMenuOpen = false"
                                        :class="activeEra === 'ALL' ? 'text-violet-600 dark:text-violet-300 font-bold' : 'text-theme-muted hover:text-theme-primary'"
                                        class="text-[11px] font-mono">
                                    Show All (<span x-text="artistFilteredCards.length"></span>)
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5">
                                <template x-for="eraItem in availableErasForCurrentStatus" :key="eraItem.name">
                                    <button @click="setEra(activeEra === eraItem.name ? 'ALL' : eraItem.name); eraMenuOpen = false"
                                            :class="activeEra === eraItem.name ? 'bg-violet-600 text-white font-bold border-violet-600' : 'surface-control'"
                                            class="px-2 py-1.5 rounded-lg border text-[11px] flex items-center justify-between gap-1.5 transition text-left min-w-0">
                                        <span class="truncate" x-text="eraItem.name" :title="eraItem.name"></span>
                                        <span class="font-mono text-[10px] tabular-nums px-1.5 py-0.5 rounded bg-black/10 dark:bg-black/35 shrink-0" x-text="eraItem.count"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Reset Pill when Artist or Era is Filtered -->
                    <button x-show="activeEra !== 'ALL' || activeArtist !== 'ALL'" x-cloak
                            @click="resetFilters()"
                            class="px-2 py-1.5 rounded-lg surface-control text-xs font-semibold shrink-0"
                            title="Clear Filters"
                            aria-label="Clear Filters">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Board -->
    <main class="flex-1 w-full max-w-[1720px] mx-auto px-3 sm:px-5 py-3.5 pb-16" @click="activeCardId = null">

        <!-- Empty State -->
        <div x-show="filteredCards.length === 0" x-cloak
             class="my-12 max-w-md mx-auto text-center p-7 rounded-2xl surface-cluster elevated-panel">
            <h2 class="text-base font-bold text-theme-primary">No photocards match this filter</h2>
            <p class="text-xs text-theme-secondary mt-1.5">Switch status tabs above, clear the Artist/Era filter, or press <kbd class="px-1.5 py-0.5 font-mono text-[11px] surface-control rounded">Ctrl+V</kbd> to paste a screenshot.</p>
            <div class="mt-4 flex justify-center gap-2">
                <button x-show="activeEra !== 'ALL' || activeArtist !== 'ALL' || searchQuery !== ''"
                        @click="resetFilters()"
                        class="px-3.5 py-1.5 rounded-lg surface-control text-xs font-semibold">
                    Reset Filters
                </button>
                <button x-show="isAdmin" @click="openAddModal()"
                        class="px-3.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-xs font-semibold">
                    Add Photocard
                </button>
            </div>
        </div>

        <!-- Unified Edge-to-Edge Binder Grid (Progressive Chunked Rendering) -->
        <template x-if="sortedCards.length > 0">
            <div>
                <div class="binder-grid"
                     :style="`grid-template-columns: repeat(${boardCols}, minmax(0, 1fr));`">
                    <template x-for="card in visibleCards" :key="card.id">
                        <article class="group relative rounded-xl overflow-hidden surface-sleeve card-aspect card-item-cv w-full transition select-none"
                                 data-sleeve
                                 :class="isSelected(card.id) ? 'ring-2 ring-amber-400' : 'hover:border-sky-400'"
                                 @click.stop="handleCardClick(card)">
                            <div class="relative w-full h-full overflow-hidden flex items-center justify-center">
                                <!-- Foreground Photocard Image -->
                                <img :src="card.image_path"
                                     :alt="card.era + (card.title ? ' - ' + card.title : '')"
                                     loading="lazy"
                                     decoding="async"
                                     @load="matchSleeveBg($event, card)"
                                     class="card-img-clean relative z-[1] max-w-full max-h-full w-auto h-auto object-contain transition duration-200 group-hover:scale-[1.02]">

                                <!-- Top-Left Stacked Badges (Era + Status when viewing All) -->
                                <div class="z-10 absolute top-1.5 left-1.5 flex flex-col items-start gap-1 max-w-[72%] pointer-events-none">
                                    <span class="max-w-full truncate px-2 py-0.5 rounded-md text-[10px] font-bold surface-modal text-theme-primary"
                                          x-text="card.era"
                                          :title="card.era"></span>

                                    <span x-show="activeStatus === 'all'"
                                          class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider shadow"
                                          :class="statusBadgeClass(card.status)"
                                          x-text="statusShortLabel(card.status)"></span>
                                </div>

                                <!-- Subtle Bottom Caption for POB Title / Note (when not hovered) -->
                                <div x-show="card.title || (card.notes && !card.notes.startsWith('Sheet cell '))"
                                     class="z-10 absolute inset-x-0 bottom-0 surface-dock px-2 py-1 pointer-events-none group-hover:opacity-0 transition-opacity">
                                    <p x-show="card.title" class="text-[10px] font-semibold text-violet-700 dark:text-violet-200 truncate" x-text="card.title"></p>
                                    <p x-show="!card.title && card.notes && !card.notes.startsWith('Sheet cell ')"
                                       class="text-[10px] text-theme-secondary truncate"
                                       x-text="card.notes"></p>
                                </div>

                                <!-- Batch Selection Overlay -->
                                <div x-show="batchMode"
                                     class="z-10 absolute inset-0 bg-black/25 flex items-start justify-end p-2">
                                    <div class="w-5 h-5 rounded-md border-2 flex items-center justify-center transition"
                                         :class="isSelected(card.id) ? 'bg-amber-400 border-amber-400 text-amber-950' : 'bg-black/65 border-white text-white'">
                                        <svg x-show="isSelected(card.id)" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </div>
                                </div>

                                <!-- Top-Right Quick Utility Icons (Zoom / Prices / Edit / Delete) -->
                                <div x-show="!batchMode"
                                     :class="activeCardId === card.id ? 'opacity-100' : 'opacity-0 group-hover:opacity-100'"
                                     class="z-10 absolute top-1.5 right-1.5 flex items-center gap-1 transition-opacity">
                                    <button @click.stop="openLightbox(card)"
                                            class="p-1 rounded-md surface-modal text-theme-primary hover:bg-violet-600 hover:text-white"
                                            title="Zoom Image"
                                            aria-label="Zoom Image">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/></svg>
                                    </button>
                                    <template x-if="isAdmin">
                                        <div class="flex items-center gap-1">
                                            <button @click.stop="openPriceModal(card)"
                                                    class="p-1 rounded-md surface-modal text-emerald-600 dark:text-emerald-400 hover:bg-emerald-600 hover:text-white"
                                                    :title="'Price Listings' + (card.price_count ? ' (' + card.price_count + ')' : '')"
                                                    aria-label="Price Listings">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </button>
                                            <button @click.stop="openEditModal(card)"
                                                    class="p-1 rounded-md surface-modal text-theme-primary hover:bg-violet-600 hover:text-white"
                                                    title="Edit Details"
                                                    aria-label="Edit Details">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/></svg>
                                            </button>
                                            <button @click.stop="deleteCard(card)"
                                                    class="p-1 rounded-md surface-modal text-theme-primary hover:bg-rose-600 hover:text-white"
                                                    title="Delete Card"
                                                    aria-label="Delete Card">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                <!-- Sleek Bottom Hover/Tap 1-Click Status Dock -->
                                <div x-show="isAdmin && !batchMode"
                                     :class="activeCardId === card.id ? 'translate-y-0 opacity-100' : 'translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100'"
                                     class="z-10 card-dock-transition absolute inset-x-0 bottom-0 surface-dock p-1.5">
                                    <div class="grid grid-cols-3 gap-1">
                                        <template x-for="st in quickMoveTargets(card.status)" :key="st.key">
                                            <button @click.stop="quickMove(card, st.key)"
                                                    :class="st.btnClass"
                                                    class="py-1 px-1 rounded text-[10px] font-bold text-center truncate transition"
                                                    :title="'Move to ' + st.label">
                                                <span x-text="st.shortLabel"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>

                <!-- Infinite Scroll Sentinel & Load More Bar -->
                <div id="scroll-sentinel" class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3 py-3">
                    <span class="text-xs font-mono text-theme-secondary tabular-nums">
                        Showing <strong class="text-theme-primary" x-text="visibleCards.length"></strong> of <strong class="text-theme-primary" x-text="sortedCards.length"></strong> photocards
                    </span>
                    <div x-show="visibleCards.length < sortedCards.length" class="flex items-center gap-2">
                        <button @click="loadMoreCards(96)"
                                class="px-3.5 py-1.5 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition">
                            Load More (+96)
                        </button>
                        <button @click="loadMoreCards(400)"
                                x-show="sortedCards.length - visibleCards.length > 96"
                                class="px-3 py-1.5 rounded-lg surface-control text-xs font-semibold transition">
                            +400
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </main>

    <!-- Footer Credits -->
    <footer class="mt-auto border-t border-theme-subtle surface-header py-4 px-3 sm:px-5">
        <div class="max-w-[1720px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-theme-secondary">
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 text-center sm:text-left">
                <span class="font-display font-bold text-theme-primary" x-text="appTitle"></span>
                <span>·</span>
                <span>Photocard pictures credited to</span>
                <a href="https://x.com/aespa_pclist" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-sky-600 dark:text-sky-300 hover:underline">@aespa_pclist</a>
                <span>(X / Twitter) &amp; multiple community scan / template contributors.</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="https://t.me/swrn_r" target="_blank" rel="noopener noreferrer" class="telegram-pill inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-mono font-bold transition">
                    <span>Telegram @swrn_r</span>
                </a>
            </div>
        </div>
    </footer>

    <!-- Floating Batch Action Bar -->
    <div x-show="batchMode" x-cloak
         class="fixed bottom-5 left-1/2 -translate-x-1/2 z-40 surface-modal backdrop-blur-md rounded-2xl px-4 py-2.5 flex flex-wrap items-center gap-2 max-w-[95vw]">
        <span class="text-xs font-mono font-bold tabular-nums text-amber-600 dark:text-amber-300 mr-1">
            <span x-text="selectedIds.length"></span> selected
        </span>
        <button @click="selectAllVisible()" class="px-2.5 py-1 rounded-lg surface-control text-xs font-medium">
            Select Shown
        </button>
        <div class="h-4 w-px bg-black/15 dark:bg-white/15"></div>
        <button @click="batchMove('uncollected')" class="px-2.5 py-1 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold transition">
            Wishlist
        </button>
        <button @click="batchMove('pending')" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold transition">
            Pending
        </button>
        <button @click="batchMove('collected')" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition">
            Collected
        </button>
        <button @click="batchMove('no_need')" class="px-2.5 py-1 rounded-lg bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs font-bold transition">
            No Need
        </button>
        <div class="h-4 w-px bg-black/15 dark:bg-white/15"></div>
        <button @click="batchDelete()" class="px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold transition">
            Delete
        </button>
    </div>

    <!-- Toast Notification with 1-Click Undo -->
    <div x-show="toast.visible" x-cloak
         x-transition.opacity
         class="fixed bottom-5 right-5 z-50 surface-modal rounded-xl px-4 py-2.5 flex items-center gap-3">
        <span class="text-xs sm:text-sm font-medium text-theme-primary" x-text="toast.message"></span>
        <button x-show="toast.undoItems && toast.undoItems.length > 0"
                @click="undoLastMove()"
                class="px-2.5 py-1 rounded-lg bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold">
            Undo
        </button>
        <button @click="toast.visible = false" aria-label="Dismiss notification" class="text-theme-muted hover:text-theme-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Add / Edit Photocard Modal -->
    <div x-show="formModal.open" x-cloak
         class="fixed inset-0 z-50 surface-backdrop backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div @click.outside="if (!lightboxCard) formModal.open = false"
             class="surface-modal rounded-2xl max-w-lg w-full p-5">
            <div class="flex items-center justify-between pb-3 border-b border-theme-subtle">
                <h2 class="text-base font-bold text-theme-primary" x-text="formModal.isEdit ? 'Edit Photocard' : 'Add Photocard'"></h2>
                <button @click="formModal.open = false" aria-label="Close modal" class="text-theme-muted hover:text-theme-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form @submit.prevent="submitCardForm()" class="mt-4 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-theme-primary mb-1.5">
                        Photocard Image <span class="text-theme-secondary font-normal">(Upload file, press Ctrl+V, or paste URL)</span>
                    </label>
                    <div class="flex items-center gap-4">
                        <div class="w-24 card-aspect rounded-xl surface-sleeve overflow-hidden flex items-center justify-center shrink-0 cursor-pointer group"
                             @click="if(formModal.previewUrl) openLightbox({ image_path: formModal.previewUrl, era: formModal.era || 'Preview', title: formModal.title })"
                             :title="formModal.previewUrl ? 'Click to inspect / zoom image' : ''">
                            <template x-if="formModal.previewUrl">
                                <img :src="formModal.previewUrl" alt="Preview" class="w-full h-full object-contain group-hover:scale-105 transition-transform">
                            </template>
                            <template x-if="!formModal.previewUrl">
                                <span class="text-[11px] text-theme-muted text-center px-2">No image</span>
                            </template>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" accept="image/*" @change="handleFileSelect($event)"
                                   class="block w-full text-xs text-theme-secondary file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-violet-600 file:text-white hover:file:bg-violet-500">
                            <input type="url" x-model="formModal.imageUrl" @input="if(formModal.imageUrl) formModal.previewUrl = formModal.imageUrl"
                                   placeholder="Or paste image URL (https://...)"
                                   class="w-full px-3 py-1.5 rounded-lg surface-input text-xs">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-theme-primary mb-1.5">Status</label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                        <template x-for="st in statusTabs.filter(t => t.key !== 'all')" :key="st.key">
                            <button type="button"
                                    @click="formModal.status = st.key"
                                    :class="formModal.status === st.key ? st.activeClass : 'surface-control'"
                                    class="py-2 px-2.5 rounded-xl border text-xs font-bold text-center transition"
                                    x-text="st.label"></button>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-theme-primary mb-1">Era / Album / Event *</label>
                    <input type="text" required x-model="formModal.era"
                           placeholder="e.g. Girls, Drama, Whiplash, Lemonade..."
                           class="w-full px-3 py-2 rounded-xl surface-input text-sm focus:outline-none focus:border-violet-500">
                    <div class="mt-2 flex items-center gap-1.5 flex-wrap max-h-24 overflow-y-auto">
                        <span class="text-[11px] text-theme-secondary mr-1">Quick pick:</span>
                        <template x-for="eraItem in eras" :key="eraItem.name">
                            <button type="button"
                                    @click="formModal.era = eraItem.name"
                                    :class="formModal.era === eraItem.name ? 'bg-violet-600 text-white' : 'surface-control'"
                                    class="px-2 py-0.5 rounded-md text-[11px] font-medium transition"
                                    x-text="eraItem.name"></button>
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-theme-primary mb-1">POB / Card Label (Optional)</label>
                        <input type="text" x-model="formModal.title"
                               placeholder="e.g. KMS Fancall 2.0, Soundwave"
                               class="w-full px-3 py-1.5 rounded-xl surface-input text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-theme-primary mb-1">Price (<span x-text="currency"></span>, Optional)</label>
                        <input type="number" step="0.01" x-model="formModal.price"
                               placeholder="e.g. 45"
                               class="w-full px-3 py-1.5 rounded-xl surface-input text-xs font-mono tabular-nums">
                    </div>
                </div>

                <div x-show="formModal.isEdit" class="p-3 rounded-xl surface-sleeve flex items-center justify-between gap-2">
                    <div>
                        <div class="text-xs font-bold text-theme-primary">Price Benchmark Listings</div>
                        <div class="text-[11px] text-theme-secondary" x-text="(formModal.price_count ? formModal.price_count : 0) + ' price source(s) recorded.'"></div>
                    </div>
                    <button type="button" @click="openPriceModalById(formModal.id)"
                            class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center gap-1">
                        <span>Manage Prices</span>
                        <span class="font-mono" x-show="formModal.min_price" x-text="'(' + currency + ' ' + Number(formModal.min_price).toFixed(0) + ')'"></span>
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-theme-primary mb-1">Notes / Seller / Tracking (Optional)</label>
                    <input type="text" x-model="formModal.notes"
                           placeholder="e.g. Batch #4 GOM @winteo_go"
                           class="w-full px-3 py-1.5 rounded-xl surface-input text-xs">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-theme-subtle">
                    <button type="button" @click="formModal.open = false"
                            class="px-4 py-2 rounded-xl surface-control text-xs font-semibold">
                        Cancel
                    </button>
                    <button type="submit" :disabled="formModal.saving"
                            class="px-5 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 disabled:opacity-50 text-xs font-bold text-white elevated-panel">
                        <span x-text="formModal.saving ? 'Saving...' : (formModal.isEdit ? 'Save Changes' : 'Add Photocard')"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Price Benchmark Listings Modal -->
    <div x-show="priceModal.open" x-cloak
         style="touch-action: pan-y;"
         class="fixed inset-0 z-50 surface-backdrop backdrop-blur-sm flex items-start sm:items-center justify-center p-4 overflow-y-auto">
        <div @click.outside="if (!lightboxCard) priceModal.open = false"
             class="surface-modal rounded-2xl max-w-xl w-full p-5 space-y-4 my-auto">
            <div class="flex items-center justify-between pb-3 border-b border-theme-subtle">
                <div class="flex items-center gap-2.5 min-w-0">
                    <template x-if="priceModal.card">
                        <img :src="priceModal.card.image_path" class="w-9 h-12 object-cover rounded-md surface-sleeve shrink-0">
                    </template>
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-theme-primary truncate">Price Benchmarks</h2>
                        <p class="text-xs text-theme-secondary truncate" x-text="priceModal.card ? (priceModal.card.era + (priceModal.card.title ? ' · ' + priceModal.card.title : '')) : ''"></p>
                    </div>
                </div>
                <button type="button" @click="priceModal.open = false" aria-label="Close price modal" class="text-theme-muted hover:text-theme-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- List of existing price listings -->
            <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                <div class="text-xs font-semibold text-theme-secondary flex items-center justify-between">
                    <span>Recorded Price Sources</span>
                    <span class="font-mono text-[11px]" x-text="priceModal.list.length + ' listing(s)'"></span>
                </div>

                <template x-if="priceModal.loading">
                    <div class="py-6 text-center text-xs text-theme-muted">Loading price listings...</div>
                </template>

                <template x-if="!priceModal.loading && priceModal.list.length === 0">
                    <div class="py-6 text-center text-xs text-theme-muted surface-cluster rounded-xl">
                        No price listings recorded yet for this card. Add the first price below.
                    </div>
                </template>

                <template x-for="item in priceModal.list" :key="item.id">
                    <div class="p-3 rounded-xl surface-cluster flex items-center justify-between gap-3 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <!-- Proof image thumbnail if present -->
                            <template x-if="item.image_path">
                                <img :src="item.image_path"
                                     @click="openLightbox({ image_path: item.image_path, era: priceModal.card.era, title: 'Price proof: ' + item.source + ' (' + currency + ' ' + Number(item.price).toFixed(2) + ')' })"
                                     class="w-10 h-10 object-cover rounded-lg surface-cluster cursor-pointer hover:opacity-80 transition shrink-0"
                                     title="Click to zoom proof screenshot">
                            </template>
                            <template x-if="!item.image_path">
                                <div class="w-10 h-10 rounded-lg surface-control flex items-center justify-center text-theme-muted shrink-0 text-[10px] font-mono">
                                    No img
                                </div>
                            </template>

                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-mono font-bold text-sm text-emerald-600 dark:text-emerald-400"
                                          x-text="currency + ' ' + Number(item.price).toFixed(2)"></span>
                                    
                                    <!-- Hyperlink if URL, otherwise badge -->
                                    <template x-if="item.source.startsWith('http://') || item.source.startsWith('https://')">
                                        <a :href="item.source" target="_blank" rel="noopener noreferrer"
                                           class="px-2 py-0.5 rounded-md bg-sky-500/10 text-sky-600 dark:text-sky-300 border border-sky-500/30 text-[11px] font-mono font-medium hover:underline inline-flex items-center gap-1 truncate max-w-[180px]">
                                            <span class="truncate" x-text="item.source"></span>
                                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                        </a>
                                    </template>
                                    <template x-if="!(item.source.startsWith('http://') || item.source.startsWith('https://'))">
                                        <span class="px-2 py-0.5 rounded-md surface-control text-[11px] font-semibold text-theme-primary truncate max-w-[180px]"
                                              x-text="item.source"></span>
                                    </template>
                                </div>

                                <p x-show="item.note" class="text-xs text-theme-secondary mt-0.5 truncate" x-text="item.note"></p>
                                <span class="text-[10px] font-mono text-theme-muted" x-text="item.created_at"></span>
                            </div>
                        </div>

                        <!-- Delete button -->
                        <button type="button" @click="deletePriceListing(item.id)"
                                class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-500/10 hover:text-rose-600 transition shrink-0"
                                title="Delete price entry" aria-label="Delete price entry">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            <!-- Add New Price Listing Form -->
            <form @submit.prevent="submitNewPriceListing()" class="p-4 rounded-xl surface-cluster space-y-3 pt-3 border-t border-theme-subtle">
                <div class="text-xs font-bold text-theme-primary">Add New Price Listing</div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-theme-secondary mb-1">Price (<span x-text="currency"></span>) *</label>
                        <input type="number" step="0.01" min="0.01" required x-model="priceForm.price"
                               placeholder="e.g. 35"
                               class="w-full px-3 py-1.5 rounded-lg surface-input text-xs font-mono font-bold">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-theme-secondary mb-1">Source / Platform *</label>
                        <input type="text" required x-model="priceForm.source"
                               placeholder="e.g. Carousell @seller, Shopee, or link"
                               class="w-full px-3 py-1.5 rounded-lg surface-input text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-theme-secondary mb-1">Note (Optional)</label>
                    <input type="text" x-model="priceForm.notes"
                           placeholder="e.g. Includes postage, slight dent at back, GO seller"
                           class="w-full px-3 py-1.5 rounded-lg surface-input text-xs">
                </div>

                <div>
                    <label class="block text-[11px] font-semibold text-theme-secondary mb-1">Proof Screenshot (Optional)</label>
                    <div class="flex items-center gap-2">
                        <input type="file" accept="image/*" x-ref="priceFileInput" @change="handlePriceFileSelect($event)"
                               class="block w-full text-xs text-theme-secondary file:mr-2 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[11px] file:font-semibold file:bg-sky-600 file:text-white hover:file:bg-sky-500">
                    </div>
                </div>

                <div class="flex justify-end pt-1">
                    <button type="submit" :disabled="priceForm.saving"
                            class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white text-xs font-bold transition flex items-center gap-1.5">
                        <span x-text="priceForm.saving ? 'Saving Listing...' : '+ Add Price Listing'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Database Sync / Portability & Backup Modal -->
    <div x-show="syncModalOpen" x-cloak
         class="fixed inset-0 z-50 surface-backdrop backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div @click.outside="syncModalOpen = false"
             class="surface-modal rounded-2xl max-w-lg w-full p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-theme-subtle">
                <div>
                    <h2 class="text-base font-bold text-theme-primary">Database Portability & Server Sync</h2>
                    <p class="text-xs text-theme-secondary font-mono tabular-nums mt-0.5"><span x-text="dbSizeKb + ' KB'"></span> SQLite · <span x-text="counts.all"></span> cards</p>
                </div>
                <button @click="syncModalOpen = false" aria-label="Close modal" class="text-theme-muted hover:text-theme-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-3.5 rounded-xl surface-sleeve space-y-2.5">
                <h3 class="text-sm font-bold text-theme-primary">Export Portable Bundle</h3>
                <p class="text-xs text-theme-secondary">Download a self-contained backup to move between local Laragon and your server in seconds.</p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <a href="api.php?action=export_zip"
                       class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center gap-1.5">
                        <span>Download Full Bundle (.zip)</span>
                    </a>
                    <a href="api.php?action=export_sqlite"
                       class="px-3.5 py-2 rounded-xl surface-control text-xs font-semibold flex items-center gap-1.5">
                        <span>Download database.sqlite Only</span>
                    </a>
                </div>
            </div>

            <form @submit.prevent="submitImportBundle()" class="p-3.5 rounded-xl surface-sleeve space-y-3">
                <h3 class="text-sm font-bold text-theme-primary">Import or Sync from Backup</h3>
                <p class="text-xs text-theme-secondary">Upload a <code class="font-mono text-theme-primary">.zip</code> bundle or <code class="font-mono text-theme-primary">.sqlite</code> database file.</p>

                <input type="file" accept=".zip,.sqlite,.sqlite3,.db" required
                       @change="importFile = $event.target.files[0]"
                       class="block w-full text-xs text-theme-secondary file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-600 file:text-white hover:file:bg-emerald-500">

                <div class="flex items-center gap-4 text-xs">
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" x-model="importMode" value="replace" class="accent-emerald-600">
                        <span class="text-theme-primary font-medium">Replace All (Exact Mirror)</span>
                    </label>
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="radio" x-model="importMode" value="merge" class="accent-emerald-600">
                        <span class="text-theme-primary font-medium">Merge Cards</span>
                    </label>
                </div>

                <button type="submit" :disabled="importingBundle || !importFile"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white text-xs font-bold">
                    <span x-text="importingBundle ? 'Importing & Syncing...' : 'Upload & Sync Now'"></span>
                </button>
            </form>

            <form @submit.prevent="changeAdminPin()" class="p-3.5 rounded-xl surface-sleeve space-y-2">
                <h3 class="text-sm font-bold text-theme-primary">Server Admin PIN</h3>
                <p class="text-xs text-theme-secondary">Protect write actions (default PIN is <code>1234</code> until changed).</p>
                <div class="flex gap-2">
                    <input type="password" x-model="newPinInput" minlength="4" placeholder="New PIN (min 4 chars)"
                           class="w-full px-3 py-1.5 rounded-lg surface-input text-xs">
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-amber-950 text-xs font-bold shrink-0">
                        Save PIN
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin PIN Login Modal -->
    <div x-show="pinModalOpen" x-cloak
         class="fixed inset-0 z-50 surface-backdrop backdrop-blur-sm flex items-center justify-center p-4">
        <form @submit.prevent="submitPinLogin()"
              @click.outside="pinModalOpen = false"
              class="surface-modal rounded-2xl max-w-xs w-full p-5 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-theme-primary">Unlock Admin Mode</h2>
                <button type="button" @click="pinModalOpen = false" aria-label="Close PIN modal" class="text-theme-muted hover:text-theme-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <p class="text-xs text-theme-secondary">Enter your Admin PIN to add, edit, or move photocards.</p>
            <input type="password" x-model="pinLoginInput" autofocus placeholder="PIN"
                   class="w-full px-3 py-2 rounded-xl surface-input text-center font-mono text-base tracking-widest focus:outline-none focus:border-violet-500">
            <button type="submit" class="w-full py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-bold">
                Unlock
            </button>
        </form>
    </div>

    <!-- Image Lightbox Modal with Zoom & Pan -->
    <div x-show="lightboxCard !== null" x-cloak
         @click="closeLightbox()"
         @keydown.escape.window="closeLightbox()"
         @keydown.window="handleLightboxKeydown($event)"
         @touchmove.prevent
         style="touch-action: none;"
         class="fixed inset-0 z-[60] surface-backdrop backdrop-blur-md flex items-center justify-center p-3 sm:p-4 touch-none overscroll-none select-none">
        <template x-if="lightboxCard">
            <div @click.stop class="max-w-lg w-full surface-modal rounded-2xl overflow-hidden shadow-2xl flex flex-col">
                <!-- Zoom & Pan Viewport -->
                <div class="relative surface-sleeve flex items-center justify-center h-[62vh] sm:h-[72vh] overflow-hidden select-none touch-none overscroll-none"
                     style="touch-action: none;"
                     @wheel.prevent="handleLightboxWheel($event)"
                     @mousedown="startLightboxPan($event)"
                     @mousemove="doLightboxPan($event)"
                     @mouseup="endLightboxPan()"
                     @mouseleave="endLightboxPan()"
                     @touchstart.passive="startLightboxTouch($event)"
                     @touchmove.prevent="doLightboxTouch($event)"
                     @touchend="endLightboxPan()"
                     :class="{
                         'cursor-zoom-in': lightboxZoom === 1,
                         'cursor-grab': lightboxZoom > 1 && !lightboxIsDragging,
                         'cursor-grabbing': lightboxZoom > 1 && lightboxIsDragging
                     }">

                    <!-- Zoomable Photocard Image -->
                    <img :src="lightboxCard.image_path"
                         :alt="lightboxCard.era || 'Photocard'"
                         @dblclick="toggleLightboxZoom()"
                         :style="{
                             transform: 'translate(' + lightboxPan.x + 'px, ' + lightboxPan.y + 'px) scale(' + lightboxZoom + ')',
                             transition: lightboxIsDragging ? 'none' : 'transform 0.15s ease-out'
                         }"
                         class="max-h-[62vh] sm:max-h-[72vh] w-auto max-w-full object-contain pointer-events-none select-none will-change-transform">

                    <!-- Top Actions (Open in New Tab & Close) -->
                    <div class="absolute top-3 right-3 z-20 flex items-center gap-1.5">
                        <a :href="lightboxCard.image_path" target="_blank" rel="noopener noreferrer"
                           class="w-8 h-8 rounded-full surface-modal text-theme-primary flex items-center justify-center hover:bg-violet-600 hover:text-white shadow-md transition"
                           title="Open image in new tab">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        </a>
                        <button @click="closeLightbox()" aria-label="Close Lightbox"
                                class="w-8 h-8 rounded-full surface-modal text-theme-primary flex items-center justify-center hover:bg-violet-600 hover:text-white shadow-md transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Floating Zoom Controls Dock -->
                    <div class="absolute bottom-3 inset-x-0 flex items-center justify-center pointer-events-none z-20">
                        <div class="pointer-events-auto flex items-center gap-1.5 px-3 py-1.5 rounded-full surface-modal border border-theme-subtle shadow-lg backdrop-blur-md text-xs">
                            <button type="button" @click.stop="zoomOutLightbox()"
                                    :disabled="lightboxZoom <= 1"
                                    class="w-7 h-7 rounded-full flex items-center justify-center text-theme-primary hover:bg-violet-600 hover:text-white disabled:opacity-30 disabled:hover:bg-transparent disabled:hover:text-theme-primary transition"
                                    title="Zoom Out (-)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                            </button>

                            <button type="button" @click.stop="resetLightboxZoom()"
                                    class="px-2 py-0.5 rounded font-mono text-[11px] font-bold text-theme-secondary hover:text-theme-primary transition"
                                    title="Click to reset zoom to 100%">
                                <span x-text="Math.round(lightboxZoom * 100) + '%'"></span>
                            </button>

                            <button type="button" @click.stop="zoomInLightbox()"
                                    :disabled="lightboxZoom >= 4"
                                    class="w-7 h-7 rounded-full flex items-center justify-center text-theme-primary hover:bg-violet-600 hover:text-white disabled:opacity-30 disabled:hover:bg-transparent disabled:hover:text-theme-primary transition"
                                    title="Zoom In (+)">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </button>

                            <span class="w-px h-3.5 bg-theme-subtle mx-0.5"></span>

                            <button type="button" @click.stop="toggleLightboxZoom()"
                                    class="px-2 py-1 rounded text-theme-secondary hover:text-theme-primary text-[10px] font-semibold transition"
                                    :title="lightboxZoom > 1 ? 'Reset to fit (Double click)' : 'Zoom 2.5x (Double click)'">
                                <span x-text="lightboxZoom > 1 ? 'Reset' : 'Zoom'"></span>
                            </button>

                            <a :href="lightboxCard.image_path" target="_blank" rel="noopener noreferrer"
                               class="w-7 h-7 rounded-full flex items-center justify-center text-theme-secondary hover:bg-violet-600 hover:text-white transition"
                               title="Open image in new tab">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Footer Card Info & Admin Quick Move -->
                <div class="p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 sm:gap-3 border-t border-theme-subtle">
                    <div class="min-w-0">
                        <template x-if="lightboxCard.status">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase"
                                  :class="statusBadgeClass(lightboxCard.status)"
                                  x-text="statusLabel(lightboxCard.status)"></span>
                        </template>
                        <h3 class="text-base font-bold text-theme-primary mt-1 truncate" x-text="lightboxCard.era"></h3>
                        <p x-show="lightboxCard.title" class="text-xs text-violet-700 dark:text-violet-300 truncate" x-text="lightboxCard.title"></p>
                    </div>
                    <div x-show="isAdmin && lightboxCard.id" class="flex items-center gap-1.5 flex-wrap sm:justify-end shrink-0">
                        <button type="button"
                                @click.stop="openPriceFromLightbox(lightboxCard)"
                                class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition inline-flex items-center gap-1"
                                title="View or add price listings">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span x-text="(lightboxCard.price_count > 0 && lightboxCard.min_price !== null) ? (currency + ' ' + Number(lightboxCard.min_price).toFixed(2).replace(/\.00$/, '') + ' (' + lightboxCard.price_count + ')') : '+ Price'"></span>
                        </button>
                        <template x-for="st in quickMoveTargets(lightboxCard.status)" :key="st.key">
                            <button @click="quickMove(lightboxCard, st.key); closeLightbox()"
                                    :class="st.btnClass"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-bold transition">
                                <span x-text="st.shortLabel"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        function prepareCardObject(c) {
            let artist = (c.artist || '').trim();
            if (!artist && c.notes) {
                const m = c.notes.match(/Artist:\s*([^|]+)/i);
                if (m) artist = m[1].trim();
            }
            if (!artist && c.title && c.title.includes('·')) {
                artist = c.title.split('·')[0].trim();
            }
            if (!artist) artist = 'Winter';
            c._artist = artist;
            c._search = `${c.era || ''} ${artist} ${c.title || ''} ${c.card_type || ''} ${c.notes || ''}`.toLowerCase();
            return c;
        }

        function photocardApp(initial) {
            const preparedInitialCards = (initial.cards || []).map(prepareCardObject);
            return {
                appTitle: initial.app_title || "Hafiz's Winteo Peace Photocard Wishlist",
                currency: (typeof initial.currency === 'string' && initial.currency.trim()) ? initial.currency.trim() : 'RM',
                isAdmin: !!initial.is_admin,
                isLocal: !!initial.is_local,
                publicPreview: !!initial.public_preview,
                dbSizeKb: initial.db_size_kb || 0,
                cards: preparedInitialCards,
                counts: initial.counts || { all: 0, uncollected: 0, pending: 0, collected: 0, no_need: 0 },
                eras: initial.eras || [],

                theme: localStorage.getItem('pc_theme') || 'light',
                viewportWidth: window.innerWidth || 1440,
                activeStatus: 'uncollected',
                activeArtist: 'ALL',
                activeEra: 'ALL',
                searchInput: '',
                searchQuery: '',
                searchTimer: null,
                sortBy: 'era',
                cardSize: 'md',
                activeCardId: null,

                renderLimit: 72,
                dataVersion: 1,
                _cache: {},
                _scrollObserver: null,

                batchMode: false,
                selectedIds: [],
                selectedSet: new Set(),

                artistMenuOpen: false,
                eraMenuOpen: false,
                systemMenuOpen: false,
                lightboxCard: null,
                lightboxZoom: 1,
                lightboxPan: { x: 0, y: 0 },
                lightboxIsDragging: false,
                lightboxDragStart: { x: 0, y: 0 },
                lightboxTouchDistance: 0,
                syncModalOpen: false,
                pinModalOpen: false,
                pinLoginInput: '',
                newPinInput: '',
                importFile: null,
                importMode: 'replace',
                importingBundle: false,

                toast: {
                    visible: false,
                    message: '',
                    undoItems: [],
                    timer: null
                },

                priceModal: {
                    open: false,
                    card: null,
                    loading: false,
                    list: []
                },

                priceForm: {
                    price: '',
                    source: '',
                    notes: '',
                    file: null,
                    previewUrl: '',
                    saving: false
                },

                formModal: {
                    open: false,
                    isEdit: false,
                    saving: false,
                    id: null,
                    era: '',
                    title: '',
                    status: 'uncollected',
                    price: '',
                    price_count: 0,
                    min_price: null,
                    notes: '',
                    file: null,
                    imageBase64: '',
                    imageUrl: '',
                    previewUrl: ''
                },

                statusTabs: [
                    {
                        key: 'uncollected',
                        label: 'Wishlist',
                        shortLabel: 'Wishlist',
                        dotClass: 'bg-violet-500',
                        activeClass: 'bg-violet-600 text-white border-violet-600',
                        btnClass: 'bg-violet-600 hover:bg-violet-500 text-white'
                    },
                    {
                        key: 'pending',
                        label: 'Pending Order',
                        shortLabel: 'Pending',
                        dotClass: 'bg-rose-500',
                        activeClass: 'bg-rose-600 text-white border-rose-600',
                        btnClass: 'bg-rose-600 hover:bg-rose-500 text-white'
                    },
                    {
                        key: 'collected',
                        label: 'Collected',
                        shortLabel: 'Collected',
                        dotClass: 'bg-emerald-500',
                        activeClass: 'bg-emerald-600 text-white border-emerald-600',
                        btnClass: 'bg-emerald-600 hover:bg-emerald-500 text-white'
                    },
                    {
                        key: 'no_need',
                        label: 'No Need',
                        shortLabel: 'No Need',
                        dotClass: 'bg-amber-500',
                        activeClass: 'bg-amber-400 text-amber-950 border-amber-400',
                        btnClass: 'bg-amber-400 hover:bg-amber-300 text-amber-950'
                    },
                    {
                        key: 'all',
                        label: 'All Cards',
                        shortLabel: 'All',
                        dotClass: 'bg-sky-500',
                        activeClass: 'bg-sky-600 text-white border-sky-600',
                        btnClass: ''
                    }
                ],

                init() {
                    this.$watch('isAnyModalOpen', (open) => {
                        if (open) {
                            document.documentElement.classList.add('overflow-hidden', 'modal-open');
                            document.body.classList.add('overflow-hidden', 'modal-open');
                        } else {
                            document.documentElement.classList.remove('overflow-hidden', 'modal-open');
                            document.body.classList.remove('overflow-hidden', 'modal-open');
                        }
                    });
                    this.$watch('sortBy', () => {
                        this.renderLimit = 72;
                    });
                    this.$nextTick(() => this.setupScrollObserver());
                },

                setupScrollObserver() {
                    if (this._scrollObserver) {
                        this._scrollObserver.disconnect();
                    }
                    this._scrollObserver = new IntersectionObserver((entries) => {
                        for (const entry of entries) {
                            if (entry.isIntersecting && this.renderLimit < this.sortedCards.length) {
                                this.renderLimit = Math.min(this.sortedCards.length, this.renderLimit + 72);
                            }
                        }
                    }, { rootMargin: '650px 0px' });

                    const attach = () => {
                        const el = document.getElementById('scroll-sentinel');
                        if (el && this._scrollObserver) {
                            this._scrollObserver.observe(el);
                        }
                    };
                    attach();
                    setInterval(attach, 1000);
                },

                loadMoreCards(step = 96) {
                    this.renderLimit = Math.min(this.sortedCards.length, this.renderLimit + step);
                },

                setStatusTab(key) {
                    this.activeStatus = key;
                    this.activeCardId = null;
                    this.renderLimit = 72;
                },

                setArtist(artist) {
                    this.activeArtist = artist;
                    this.activeCardId = null;
                    this.renderLimit = 72;
                },

                setEra(era) {
                    this.activeEra = era;
                    this.activeCardId = null;
                    this.renderLimit = 72;
                },

                onSearchInput(val) {
                    this.searchInput = val;
                    if (this.searchTimer) clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => {
                        this.searchQuery = val.trim().toLowerCase();
                        this.renderLimit = 72;
                    }, 120);
                },

                clearSearch() {
                    this.searchInput = '';
                    this.searchQuery = '';
                    this.renderLimit = 72;
                },

                resetFilters() {
                    this.activeArtist = 'ALL';
                    this.activeEra = 'ALL';
                    this.clearSearch();
                },

                get isAnyModalOpen() {
                    return this.lightboxCard !== null ||
                           (this.formModal && this.formModal.open) ||
                           (this.priceModal && this.priceModal.open) ||
                           this.syncModalOpen ||
                           this.pinModalOpen;
                },

                toggleTheme() {
                    this.theme = this.theme === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('pc_theme', this.theme);
                    if (this.theme === 'dark') {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                },

                get boardCols() {
                    const w = this.viewportWidth;
                    if (w < 640) {
                        return this.cardSize === 'sm' ? 3 : 2;
                    }
                    if (w < 1024) {
                        return this.cardSize === 'sm' ? 6 : (this.cardSize === 'lg' ? 4 : 5);
                    }
                    if (w < 1360) {
                        return this.cardSize === 'sm' ? 8 : (this.cardSize === 'lg' ? 5 : 6);
                    }
                    return this.cardSize === 'sm' ? 10 : (this.cardSize === 'lg' ? 6 : 8);
                },

                get statusFilteredCards() {
                    const key = `st|${this.dataVersion}|${this.activeStatus}`;
                    if (this._cache.stKey !== key) {
                        this._cache.stKey = key;
                        this._cache.stVal = this.activeStatus === 'all'
                            ? this.cards
                            : this.cards.filter(c => c.status === this.activeStatus);
                    }
                    return this._cache.stVal;
                },

                get availableArtistsForCurrentStatus() {
                    const key = `artList|${this.dataVersion}|${this.activeStatus}`;
                    if (this._cache.artListKey !== key) {
                        const map = {};
                        for (const c of this.statusFilteredCards) {
                            const a = c._artist || 'Winter';
                            map[a] = (map[a] || 0) + 1;
                        }
                        this._cache.artListKey = key;
                        this._cache.artListVal = Object.keys(map)
                            .sort((a, b) => map[b] - map[a] || a.localeCompare(b))
                            .map(name => ({ name, count: map[name] }));
                    }
                    return this._cache.artListVal;
                },

                get artistFilteredCards() {
                    const key = `art|${this.dataVersion}|${this.activeStatus}|${this.activeArtist}`;
                    if (this._cache.artKey !== key) {
                        this._cache.artKey = key;
                        this._cache.artVal = this.activeArtist === 'ALL'
                            ? this.statusFilteredCards
                            : this.statusFilteredCards.filter(c => (c._artist || 'Winter') === this.activeArtist);
                    }
                    return this._cache.artVal;
                },

                get availableErasForCurrentStatus() {
                    const key = `eraList|${this.dataVersion}|${this.activeStatus}|${this.activeArtist}`;
                    if (this._cache.eraListKey !== key) {
                        const map = {};
                        for (const c of this.artistFilteredCards) {
                            map[c.era] = (map[c.era] || 0) + 1;
                        }
                        this._cache.eraListKey = key;
                        this._cache.eraListVal = Object.keys(map)
                            .sort((a, b) => map[b] - map[a] || (a < b ? -1 : (a > b ? 1 : 0)))
                            .map(name => ({ name, count: map[name] }));
                    }
                    return this._cache.eraListVal;
                },

                get filteredCards() {
                    const q = this.searchQuery;
                    const key = `flt|${this.dataVersion}|${this.activeStatus}|${this.activeArtist}|${this.activeEra}|${q}`;
                    if (this._cache.fltKey !== key) {
                        const base = this.artistFilteredCards;
                        const era = this.activeEra;
                        if (era === 'ALL' && q === '') {
                            this._cache.fltVal = base;
                        } else {
                            this._cache.fltVal = base.filter(c => {
                                if (era !== 'ALL' && c.era !== era) return false;
                                if (q !== '' && !(c._search || '').includes(q)) return false;
                                return true;
                            });
                        }
                        this._cache.fltKey = key;
                    }
                    return this._cache.fltVal;
                },

                get sortedCards() {
                    const key = `srt|${this.dataVersion}|${this.activeStatus}|${this.activeArtist}|${this.activeEra}|${this.searchQuery}|${this.sortBy}`;
                    if (this._cache.srtKey !== key) {
                        const list = [...this.filteredCards];
                        if (this.sortBy === 'newest') {
                            list.sort((a, b) => b.id - a.id);
                        } else {
                            const eraCounts = {};
                            for (const c of list) {
                                eraCounts[c.era] = (eraCounts[c.era] || 0) + 1;
                            }
                            list.sort((a, b) => {
                                const diff = (eraCounts[b.era] || 0) - (eraCounts[a.era] || 0);
                                if (diff !== 0) return diff;
                                if (a.era !== b.era) return a.era < b.era ? -1 : 1;
                                return a.id - b.id;
                            });
                        }
                        this._cache.srtKey = key;
                        this._cache.srtVal = list;
                    }
                    return this._cache.srtVal;
                },

                get visibleCards() {
                    return this.sortedCards.slice(0, this.renderLimit);
                },

                matchSleeveBg(event, card) {
                    const src = (card && card.image_path) || '';
                    if (src.includes('aespa_')) return;
                    const img = event.target;
                    if (!img || !img.naturalWidth) return;
                    const sleeve = img.closest('[data-sleeve]');
                    if (!sleeve) return;
                    if (!window._sleeveBgCache) window._sleeveBgCache = new Map();
                    if (src && window._sleeveBgCache.has(src)) {
                        sleeve.style.backgroundColor = window._sleeveBgCache.get(src);
                        return;
                    }
                    try {
                        if (!window._pcSampleCanvas) {
                            window._pcSampleCanvas = document.createElement('canvas');
                            window._pcSampleCanvas.width = 32;
                            window._pcSampleCanvas.height = 32;
                        }
                        const size = 32;
                        const ctx = window._pcSampleCanvas.getContext('2d', { willReadFrequently: true });
                        ctx.clearRect(0, 0, size, size);
                        ctx.drawImage(img, 0, 0, size, size);
                        const data = ctx.getImageData(0, 0, size, size).data;

                        const coords = [];
                        for (let i = 1; i < size - 1; i++) {
                            coords.push([i, 1], [i, size - 2], [1, i], [size - 2, i]);
                            coords.push([i, size - 3], [i, size - 4]);
                        }

                        const buckets = new Map();
                        for (const [x, y] of coords) {
                            const idx = (y * size + x) * 4;
                            if (data[idx + 3] < 200) continue;
                            const r = data[idx], g = data[idx + 1], b = data[idx + 2];
                            const kr = Math.round(r / 12) * 12;
                            const kg = Math.round(g / 12) * 12;
                            const kb = Math.round(b / 12) * 12;
                            const key = `${kr},${kg},${kb}`;
                            const entry = buckets.get(key) || { count: 0, rSum: 0, gSum: 0, bSum: 0, lum: (r + g + b) / 3 };
                            entry.count++;
                            entry.rSum += r;
                            entry.gSum += g;
                            entry.bSum += b;
                            buckets.set(key, entry);
                        }

                        if (!buckets.size) return;

                        let best = null;
                        let bestScore = -1;
                        for (const entry of buckets.values()) {
                            const isPaperLike = entry.lum > 230 ? 1.6 : 1.0;
                            const score = entry.count * isPaperLike;
                            if (score > bestScore) {
                                bestScore = score;
                                best = entry;
                            }
                        }

                        if (best) {
                            let rAvg = Math.round(best.rSum / best.count);
                            let gAvg = Math.round(best.gSum / best.count);
                            let bAvg = Math.round(best.bSum / best.count);
                            if (rAvg > 242 && gAvg > 242 && bAvg > 242) {
                                rAvg = 255; gAvg = 255; bAvg = 255;
                            }
                            const rgbStr = `rgb(${rAvg}, ${gAvg}, ${bAvg})`;
                            if (src) window._sleeveBgCache.set(src, rgbStr);
                            sleeve.style.backgroundColor = rgbStr;
                        }
                    } catch (e) {}
                },

                handleCardClick(card) {
                    if (this.batchMode) {
                        this.toggleSelect(card.id);
                        return;
                    }
                    if (this.viewportWidth < 1024 && this.isAdmin) {
                        if (this.activeCardId === card.id) {
                            this.openLightbox(card);
                        } else {
                            this.activeCardId = card.id;
                        }
                        return;
                    }
                    this.openLightbox(card);
                },

                recalculateCountsAndEras() {
                    this.dataVersion++;
                    const c = { all: this.cards.length, uncollected: 0, pending: 0, collected: 0, no_need: 0 };
                    const eMap = {};
                    for (const card of this.cards) {
                        if (c[card.status] !== undefined) c[card.status]++;
                        eMap[card.era] = (eMap[card.era] || 0) + 1;
                    }
                    this.counts = c;
                    this.eras = Object.keys(eMap)
                        .sort((a, b) => a < b ? -1 : (a > b ? 1 : 0))
                        .map(name => ({ name, count: eMap[name] }));
                },

                statusLabel(status) {
                    const found = this.statusTabs.find(t => t.key === status);
                    return found ? found.label : status;
                },

                statusShortLabel(status) {
                    const found = this.statusTabs.find(t => t.key === status);
                    return found ? found.shortLabel : status;
                },

                statusBadgeClass(status) {
                    switch (status) {
                        case 'uncollected': return 'bg-violet-600 text-white';
                        case 'pending': return 'bg-rose-600 text-white';
                        case 'collected': return 'bg-emerald-600 text-white';
                        case 'no_need': return 'bg-amber-400 text-amber-950';
                        default: return 'bg-sky-600 text-white';
                    }
                },

                quickMoveTargets(currentStatus) {
                    return this.statusTabs.filter(t => t.key !== 'all' && t.key !== currentStatus);
                },

                async quickMove(card, targetStatus) {
                    const prevStatus = card.status;
                    card.status = targetStatus;
                    this.activeCardId = null;
                    this.recalculateCountsAndEras();

                    try {
                        const res = await fetch('api.php?action=move', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: card.id, status: targetStatus })
                        });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Move failed');
                        this.showToast(`Moved "${card.era}" → ${this.statusLabel(targetStatus)}`, data.previous || [{ id: card.id, status: prevStatus }]);
                    } catch (err) {
                        card.status = prevStatus;
                        this.recalculateCountsAndEras();
                        alert(err.message);
                    }
                },

                async undoLastMove() {
                    const items = this.toast.undoItems;
                    if (!items || !items.length) return;
                    this.toast.visible = false;

                    for (const item of items) {
                        const found = this.cards.find(c => c.id === Number(item.id));
                        if (found) found.status = item.status;
                    }
                    this.recalculateCountsAndEras();

                    await fetch('api.php?action=undo_move', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ items })
                    });
                },

                showToast(message, undoItems = []) {
                    if (this.toast.timer) clearTimeout(this.toast.timer);
                    this.toast.message = message;
                    this.toast.undoItems = undoItems;
                    this.toast.visible = true;
                    this.toast.timer = setTimeout(() => {
                        this.toast.visible = false;
                    }, 5000);
                },

                toggleBatchMode() {
                    this.batchMode = !this.batchMode;
                    this.selectedIds = [];
                },

                isSelected(id) {
                    return this.selectedIds.includes(id);
                },

                toggleSelect(id) {
                    if (this.isSelected(id)) {
                        this.selectedIds = this.selectedIds.filter(i => i !== id);
                    } else {
                        this.selectedIds.push(id);
                    }
                },

                selectAllVisible() {
                    const visibleIds = this.filteredCards.map(c => c.id);
                    const curSet = new Set(this.selectedIds);
                    const allSelected = visibleIds.length > 0 && visibleIds.every(id => curSet.has(id));
                    if (allSelected) {
                        this.selectedIds = [];
                    } else {
                        for (const id of visibleIds) curSet.add(id);
                        this.selectedIds = Array.from(curSet);
                    }
                },

                async batchMove(targetStatus) {
                    if (!this.selectedIds.length) return;
                    const ids = [...this.selectedIds];
                    const idSet = new Set(ids);
                    try {
                        const res = await fetch('api.php?action=move', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ ids, status: targetStatus })
                        });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Batch move failed');
                        for (const c of this.cards) {
                            if (idSet.has(c.id)) c.status = targetStatus;
                        }
                        this.recalculateCountsAndEras();
                        this.selectedIds = [];
                        this.batchMode = false;
                        this.showToast(`Moved ${ids.length} cards → ${this.statusLabel(targetStatus)}`, data.previous || []);
                    } catch (err) {
                        alert(err.message);
                    }
                },

                async batchDelete() {
                    if (!this.selectedIds.length) return;
                    if (!confirm(`Delete ${this.selectedIds.length} selected photocard(s)?`)) return;
                    const ids = [...this.selectedIds];
                    const idSet = new Set(ids);
                    const res = await fetch('api.php?action=delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ ids })
                    });
                    const data = await res.json();
                    if (data.ok) {
                        this.cards = this.cards.filter(c => !idSet.has(c.id));
                        this.recalculateCountsAndEras();
                        this.selectedIds = [];
                        this.batchMode = false;
                        this.showToast(`Deleted ${ids.length} card(s)`);
                    }
                },

                openAddModal(defaultEra = '') {
                    this.formModal = {
                        open: true,
                        isEdit: false,
                        saving: false,
                        id: null,
                        era: defaultEra || (this.activeEra !== 'ALL' ? this.activeEra : ''),
                        title: '',
                        status: this.activeStatus === 'all' ? 'uncollected' : this.activeStatus,
                        price: '',
                        price_count: 0,
                        min_price: null,
                        notes: '',
                        file: null,
                        imageBase64: '',
                        imageUrl: '',
                        previewUrl: ''
                    };
                },

                openEditModal(card) {
                    this.formModal = {
                        open: true,
                        isEdit: true,
                        saving: false,
                        id: card.id,
                        era: card.era,
                        title: card.title || '',
                        status: card.status,
                        price: card.price !== null ? card.price : '',
                        price_count: card.price_count || 0,
                        min_price: card.min_price || null,
                        notes: card.notes || '',
                        file: null,
                        imageBase64: '',
                        imageUrl: '',
                        previewUrl: card.image_path
                    };
                },

                handleFileSelect(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    this.formModal.file = file;
                    this.formModal.imageBase64 = '';
                    this.formModal.previewUrl = URL.createObjectURL(file);
                },

                handleGlobalPaste(e) {
                    if (!this.isAdmin) return;
                    const items = e.clipboardData?.items;
                    if (!items) return;
                    for (const item of items) {
                        if (item.type.startsWith('image/')) {
                            const blob = item.getAsFile();
                            if (!blob) continue;
                            const reader = new FileReader();
                            reader.onload = (ev) => {
                                if (!this.formModal.open) {
                                    this.openAddModal();
                                }
                                this.formModal.file = null;
                                this.formModal.imageBase64 = ev.target.result;
                                this.formModal.previewUrl = ev.target.result;
                            };
                            reader.readAsDataURL(blob);
                            break;
                        }
                    }
                },

                async submitCardForm() {
                    this.formModal.saving = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', this.formModal.isEdit ? 'update' : 'create');
                        if (this.formModal.isEdit) fd.append('id', this.formModal.id);
                        fd.append('era', this.formModal.era);
                        fd.append('title', this.formModal.title);
                        fd.append('status', this.formModal.status);
                        fd.append('price', this.formModal.price);
                        fd.append('notes', this.formModal.notes);

                        if (this.formModal.file) {
                            fd.append('image', this.formModal.file);
                        } else if (this.formModal.imageBase64) {
                            fd.append('image_base64', this.formModal.imageBase64);
                        } else if (this.formModal.imageUrl) {
                            fd.append('image_url', this.formModal.imageUrl);
                        }

                        const res = await fetch('api.php', { method: 'POST', body: fd });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Failed to save card');

                        const preparedCard = this.prepareCardObject(data.card);
                        if (this.formModal.isEdit) {
                            const idx = this.cards.findIndex(c => c.id === preparedCard.id);
                            if (idx !== -1) this.cards[idx] = preparedCard;
                            this.showToast('Photocard updated');
                        } else {
                            this.cards.unshift(preparedCard);
                            this.showToast(`Added to ${this.statusLabel(preparedCard.status)}`);
                        }
                        this.recalculateCountsAndEras();
                        this.formModal.open = false;
                    } catch (err) {
                        alert(err.message);
                    } finally {
                        this.formModal.saving = false;
                    }
                },

                async deleteCard(card) {
                    if (!confirm(`Delete this "${card.era}" photocard?`)) return;
                    const res = await fetch('api.php?action=delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: card.id })
                    });
                    const data = await res.json();
                    if (data.ok) {
                        this.cards = this.cards.filter(c => c.id !== card.id);
                        this.recalculateCountsAndEras();
                        this.showToast('Photocard deleted');
                    }
                },

                openLightbox(card) {
                    this.lightboxCard = card;
                    this.resetLightboxZoom();
                    document.documentElement.classList.add('overflow-hidden', 'modal-open');
                    document.body.classList.add('overflow-hidden', 'modal-open');
                },

                closeLightbox() {
                    this.lightboxCard = null;
                    this.resetLightboxZoom();
                    if (!this.isAnyModalOpen) {
                        document.documentElement.classList.remove('overflow-hidden', 'modal-open');
                        document.body.classList.remove('overflow-hidden', 'modal-open');
                    }
                },

                resetLightboxZoom() {
                    this.lightboxZoom = 1;
                    this.lightboxPan = { x: 0, y: 0 };
                    this.lightboxIsDragging = false;
                    this.lightboxTouchDistance = 0;
                },

                zoomInLightbox() {
                    this.lightboxZoom = Math.min(4, Math.round((this.lightboxZoom + 0.5) * 10) / 10);
                    if (this.lightboxZoom === 1) {
                        this.lightboxPan = { x: 0, y: 0 };
                    }
                },

                zoomOutLightbox() {
                    this.lightboxZoom = Math.max(1, Math.round((this.lightboxZoom - 0.5) * 10) / 10);
                    if (this.lightboxZoom === 1) {
                        this.lightboxPan = { x: 0, y: 0 };
                    }
                },

                toggleLightboxZoom() {
                    if (this.lightboxZoom > 1) {
                        this.resetLightboxZoom();
                    } else {
                        this.lightboxZoom = 2.5;
                        this.lightboxPan = { x: 0, y: 0 };
                    }
                },

                handleLightboxWheel(e) {
                    const delta = e.deltaY < 0 ? 0.3 : -0.3;
                    const next = Math.min(4, Math.max(1, Math.round((this.lightboxZoom + delta) * 10) / 10));
                    this.lightboxZoom = next;
                    if (this.lightboxZoom === 1) {
                        this.lightboxPan = { x: 0, y: 0 };
                    }
                },

                startLightboxPan(e) {
                    if (this.lightboxZoom <= 1 || e.button !== 0) return;
                    this.lightboxIsDragging = true;
                    this.lightboxDragStart = {
                        x: e.clientX - this.lightboxPan.x,
                        y: e.clientY - this.lightboxPan.y
                    };
                },

                doLightboxPan(e) {
                    if (!this.lightboxIsDragging || this.lightboxZoom <= 1) return;
                    this.lightboxPan = {
                        x: e.clientX - this.lightboxDragStart.x,
                        y: e.clientY - this.lightboxDragStart.y
                    };
                },

                endLightboxPan() {
                    this.lightboxIsDragging = false;
                    this.lightboxTouchDistance = 0;
                },

                startLightboxTouch(e) {
                    if (e.touches.length === 2) {
                        this.lightboxTouchDistance = Math.hypot(
                            e.touches[0].clientX - e.touches[1].clientX,
                            e.touches[0].clientY - e.touches[1].clientY
                        );
                        this.lightboxIsDragging = false;
                    } else if (e.touches.length === 1 && this.lightboxZoom > 1) {
                        this.lightboxIsDragging = true;
                        this.lightboxDragStart = {
                            x: e.touches[0].clientX - this.lightboxPan.x,
                            y: e.touches[0].clientY - this.lightboxPan.y
                        };
                    }
                },

                doLightboxTouch(e) {
                    if (e.touches.length === 2 && this.lightboxTouchDistance > 0) {
                        const dist = Math.hypot(
                            e.touches[0].clientX - e.touches[1].clientX,
                            e.touches[0].clientY - e.touches[1].clientY
                        );
                        const factor = dist / this.lightboxTouchDistance;
                        this.lightboxZoom = Math.min(4, Math.max(1, Math.round(this.lightboxZoom * factor * 10) / 10));
                        this.lightboxTouchDistance = dist;
                        if (this.lightboxZoom === 1) {
                            this.lightboxPan = { x: 0, y: 0 };
                        }
                    } else if (e.touches.length === 1 && this.lightboxIsDragging && this.lightboxZoom > 1) {
                        this.lightboxPan = {
                            x: e.touches[0].clientX - this.lightboxDragStart.x,
                            y: e.touches[0].clientY - this.lightboxDragStart.y
                        };
                    }
                },

                handleLightboxKeydown(e) {
                    if (!this.lightboxCard) return;
                    if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
                    if (e.key === '+' || e.key === '=') {
                        this.zoomInLightbox();
                    } else if (e.key === '-' || e.key === '_') {
                        this.zoomOutLightbox();
                    } else if (e.key === '0') {
                        this.resetLightboxZoom();
                    }
                },

                resetPriceForm() {
                    this.priceForm = {
                        price: '',
                        source: '',
                        notes: '',
                        file: null,
                        previewUrl: '',
                        saving: false
                    };
                    if (this.$refs && this.$refs.priceFileInput) {
                        this.$refs.priceFileInput.value = '';
                    }
                },

                async openPriceModal(card) {
                    this.priceModal.card = card;
                    this.priceModal.open = true;
                    this.priceModal.loading = true;
                    this.resetPriceForm();
                    try {
                        const res = await fetch(`api.php?action=list_prices&card_id=${card.id}`);
                        const data = await res.json();
                        if (data.ok) {
                            this.priceModal.list = data.prices || [];
                        } else {
                            alert(data.error || 'Failed to load prices');
                        }
                    } catch (err) {
                        alert(err.message);
                    } finally {
                        this.priceModal.loading = false;
                    }
                },

                openPriceModalById(cardId) {
                    const card = this.cards.find(c => c.id === Number(cardId));
                    if (card) {
                        this.openPriceModal(card);
                    }
                },

                openPriceFromLightbox(card) {
                    if (!card || !card.id) return;
                    this.openPriceModal(card);
                    this.closeLightbox();
                },

                handlePriceFileSelect(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    this.priceForm.file = file;
                    this.priceForm.previewUrl = URL.createObjectURL(file);
                },

                async submitNewPriceListing() {
                    if (!this.priceModal.card) return;
                    this.priceForm.saving = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'create_price');
                        fd.append('card_id', this.priceModal.card.id);
                        fd.append('price', this.priceForm.price);
                        fd.append('source', this.priceForm.source);
                        if (this.priceForm.notes) fd.append('note', this.priceForm.notes);
                        if (this.priceForm.file) fd.append('image', this.priceForm.file);

                        const res = await fetch('api.php', { method: 'POST', body: fd });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Failed to add price listing');

                        this.priceModal.list = data.prices || [];
                        const card = this.cards.find(c => c.id === this.priceModal.card.id);
                        if (card) {
                            card.price_count = data.prices.length;
                            card.min_price = data.prices.length > 0 ? data.prices[0].price : null;
                            card.price = card.min_price;
                        }
                        if (this.formModal.id === this.priceModal.card.id) {
                            this.formModal.price_count = data.prices.length;
                            this.formModal.min_price = data.prices.length > 0 ? data.prices[0].price : null;
                        }

                        this.resetPriceForm();
                        this.showToast('Price listing added');
                    } catch (err) {
                        alert(err.message);
                    } finally {
                        this.priceForm.saving = false;
                    }
                },

                async deletePriceListing(priceId) {
                    if (!confirm('Delete this price listing?')) return;
                    try {
                        const res = await fetch('api.php?action=delete_price', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: priceId })
                        });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Failed to delete price');

                        this.priceModal.list = data.prices || [];
                        const cardId = Number(data.card_id || (this.priceModal.card ? this.priceModal.card.id : 0));
                        const card = this.cards.find(c => c.id === cardId);
                        if (card) {
                            card.price_count = data.prices.length;
                            card.min_price = data.prices.length > 0 ? data.prices[0].price : null;
                            card.price = card.min_price;
                        }
                        if (this.formModal.id === cardId) {
                            this.formModal.price_count = data.prices.length;
                            this.formModal.min_price = data.prices.length > 0 ? data.prices[0].price : null;
                        }
                        this.showToast('Price listing deleted');
                    } catch (err) {
                        alert(err.message);
                    }
                },

                closeModals() {
                    this.closeLightbox();
                    this.priceModal.open = false;
                    this.formModal.open = false;
                    this.syncModalOpen = false;
                    this.pinModalOpen = false;
                    this.artistMenuOpen = false;
                    this.eraMenuOpen = false;
                    this.systemMenuOpen = false;
                    this.activeCardId = null;
                    document.documentElement.classList.remove('overflow-hidden', 'modal-open');
                    document.body.classList.remove('overflow-hidden', 'modal-open');
                },

                async handleLockButton() {
                    if (this.isAdmin) {
                        const res = await fetch('api.php?action=toggle_preview', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ preview: true })
                        });
                        const data = await res.json();
                        this.isAdmin = !!data.is_admin;
                        this.batchMode = false;
                        this.showToast('Switched to Public Read-Only View');
                    } else {
                        this.pinLoginInput = '';
                        this.pinModalOpen = true;
                    }
                },

                async submitPinLogin() {
                    const res = await fetch('api.php?action=login', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ pin: this.pinLoginInput })
                    });
                    const data = await res.json();
                    if (!data.ok) {
                        alert(data.error || 'Invalid PIN');
                        return;
                    }
                    this.isAdmin = true;
                    this.pinModalOpen = false;
                    this.showToast('Admin Edit Mode Unlocked');
                },

                async changeAdminPin() {
                    if (!this.newPinInput || this.newPinInput.length < 4) {
                        alert('Enter at least 4 characters for the new PIN.');
                        return;
                    }
                    const res = await fetch('api.php?action=update_pin', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ new_pin: this.newPinInput })
                    });
                    const data = await res.json();
                    if (data.ok) {
                        this.newPinInput = '';
                        this.showToast('Admin PIN updated');
                    } else {
                        alert(data.error || 'Could not update PIN');
                    }
                },

                async submitImportBundle() {
                    if (!this.importFile) return;
                    this.importingBundle = true;
                    try {
                        const fd = new FormData();
                        fd.append('action', 'import_bundle');
                        fd.append('mode', this.importMode);
                        fd.append('bundle', this.importFile);

                        const res = await fetch('api.php', { method: 'POST', body: fd });
                        const data = await res.json();
                        if (!data.ok) throw new Error(data.error || 'Import failed');

                        await this.reloadState();
                        this.syncModalOpen = false;
                        this.showToast(`Synced ${data.result.cards_imported} cards (${data.result.mode})`);
                    } catch (err) {
                        alert(err.message);
                    } finally {
                        this.importingBundle = false;
                    }
                },

                async reloadState() {
                    const res = await fetch('api.php?action=list');
                    const data = await res.json();
                    if (data.ok) {
                        this.cards = (data.cards || []).map(c => this.prepareCardObject(c));
                        this.counts = data.counts;
                        this.eras = data.eras;
                        this.dbSizeKb = data.db_size_kb;
                        this.dataVersion++;
                        this.resetRenderLimit();
                    }
                }
            };
        }
    </script>
</body>
</html>
