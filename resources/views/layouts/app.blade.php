<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NadiKita | @yield('title', 'Third-Party Reviewer Portal')</title>

    <!-- Google Fonts: Fraunces & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Fraunces"', 'serif'],
                    },
                    colors: {
                        'nk-cream': '#FAF6F0',
                        'nk-white': '#FFFFFF',
                        'nk-soft-peach': '#FDE8DC',
                        'nk-peach': '#F4A27E',
                        'nk-sage': '#8FA88B',
                        'nk-olive': '#3A4634',
                        'nk-coral': '#D96B52',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F6F2EC] text-nk-olive font-sans antialiased">

<div class="min-h-screen flex">
    <!-- Sidebar (Matching Management Portal Style) -->
    <aside class="w-64 bg-nk-cream border-r border-[#E6DDD3] flex flex-col justify-between shrink-0">
        <div>
            <!-- Logo Header -->
            <div class="px-6 py-5 border-b border-[#E6DDD3] flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-nk-coral inline-block shrink-0"></span>
                <h1 class="text-xl font-serif font-bold tracking-tight text-nk-olive">NadiKita</h1>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3.5 space-y-1 text-sm">
                <a href="{{ route('reviewer.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reviewer.dashboard') ? 'bg-[#E2ECE1] text-nk-olive font-semibold' : 'text-nk-olive/70 hover:bg-nk-olive/5 hover:text-nk-olive' }}">
                    <!-- Grid / Dashboard Icon -->
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reviewer.dashboard') ? 'text-nk-olive' : 'text-nk-olive/60' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    <span>Risk & Alert Monitor</span>
                </a>

                <a href="{{ route('reviewer.rules') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reviewer.rules') ? 'bg-[#E2ECE1] text-nk-olive font-semibold' : 'text-nk-olive/70 hover:bg-nk-olive/5 hover:text-nk-olive' }}">
                    <!-- Sliders / Rules Icon -->
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reviewer.rules') ? 'text-nk-olive' : 'text-nk-olive/60' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                    </svg>
                    <span>Rule Configurations</span>
                </a>

                <a href="{{ route('reviewer.audit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('reviewer.audit') ? 'bg-[#E2ECE1] text-nk-olive font-semibold' : 'text-nk-olive/70 hover:bg-nk-olive/5 hover:text-nk-olive' }}">
                    <!-- Document / Audit Log Icon -->
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('reviewer.audit') ? 'text-nk-olive' : 'text-nk-olive/60' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Permanent Audit Log</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Profile & Privacy Footer (Matching Partner's Card) -->
        <div class="p-4 border-t border-[#E6DDD3] space-y-3">
            <!-- Compact Privacy Guard Pill -->
            <div class="px-3 py-2 rounded-xl bg-[#EFE9E0] border border-[#E2D8CC] text-[11px] leading-relaxed">
                <p class="font-semibold text-nk-olive flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-nk-sage inline-block"></span>
                    Privacy Guard Active
                </p>
                <p class="text-nk-olive/70 mt-0.5">Child names stripped. Restricted to anonymized IDs.</p>
            </div>

            <!-- Reviewer Profile Row -->
            <div class="flex items-center gap-3 px-1">
                <div class="w-9 h-9 rounded-full bg-nk-olive text-nk-cream text-xs font-bold flex items-center justify-center shrink-0">
                    R1
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-nk-olive truncate">Reviewer REV-01</p>
                    <p class="text-[11px] text-nk-olive/65 truncate">Independent Reviewer</p>
                </div>
            </div>

            <!-- Outlined Action Button (Matching "Sign out" Button) -->
            <button type="button"
                    class="w-full py-1.5 px-3 rounded-lg bg-nk-white border border-[#DCD2C6] text-xs font-medium text-nk-olive/80 hover:bg-nk-soft-peach/50 hover:text-nk-olive transition">
                Sign out
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 space-y-8">
        <!-- Header -->
        <header class="flex flex-wrap justify-between items-center gap-4 border-b border-[#E6DDD3] pb-5">
            <div>
                <h2 class="text-2xl font-serif font-bold text-nk-olive">@yield('header_title')</h2>
                <p class="text-sm text-nk-olive/70 mt-0.5">@yield('header_subtitle')</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1.5 rounded-full bg-nk-soft-peach text-nk-olive text-xs font-semibold border border-nk-peach">
                    Reviewer ID: REV-01
                </span>
            </div>
        </header>

        @if(session('success'))
            <div class="p-4 rounded-xl bg-nk-sage/20 border border-nk-sage text-nk-olive text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-nk-coral/15 border border-nk-coral text-nk-olive text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>