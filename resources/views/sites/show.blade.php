@php
$themes = [
    'khadilkar-agency-sangli' => ['grad' => 'linear-gradient(135deg,#059669,#0d9488,#10b981)', 'accent' => '#059669', 'dark' => '#022c22', 'glow' => 'rgba(16,185,129,0.35)'],
    'ganesh-saloon-sangli' => ['grad' => 'linear-gradient(135deg,#4f46e5,#7c3aed,#3b82f6)', 'accent' => '#4f46e5', 'dark' => '#1e1b4b', 'glow' => 'rgba(99,102,241,0.35)'],
    'ustra-saloon-sangli' => ['grad' => 'linear-gradient(135deg,#ea580c,#f59e0b,#ef4444)', 'accent' => '#ea580c', 'dark' => '#431407', 'glow' => 'rgba(249,115,22,0.35)'],
    'dominos-pizza-sangli' => ['grad' => 'linear-gradient(135deg,#dc2626,#f97316,#f59e0b)', 'accent' => '#dc2626', 'dark' => '#450a0a', 'glow' => 'rgba(239,68,68,0.35)'],
];
$theme = $themes[$business->slug] ?? $themes['ganesh-saloon-sangli'];
$hero = $business->websiteSections->where('section_type', 'hero')->first();
$about = $business->websiteSections->where('section_type', 'about')->first();
$services = $business->websiteSections->where('section_type', 'services')->first();
$pricing = $business->websiteSections->where('section_type', 'pricing')->first();
$contact = $business->websiteSections->where('section_type', 'contact')->first();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $business->name }} — {{ $business->city }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .display { font-family: 'Playfair Display', serif; }
        html { scroll-behavior: smooth; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes shine { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        .fade-up { animation: fadeUp 0.7s ease both; }
        .d1 { animation-delay: .05s; } .d2 { animation-delay: .15s; } .d3 { animation-delay: .25s; } .d4 { animation-delay: .35s; }
        .floaty { animation: floaty 5s ease-in-out infinite; }
        .hero-bg { background: {{ $theme['grad'] }}; background-size: 200% 200%; animation: shine 12s ease infinite; }
        .hero-bg::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.25), transparent 40%), radial-gradient(circle at 80% 80%, rgba(255,255,255,0.15), transparent 40%); }
        .glass { background: rgba(255,255,255,0.14); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.25); }
        .card { transition: transform .3s ease, box-shadow .3s ease; }
        .card:hover { transform: translateY(-6px) scale(1.01); box-shadow: 0 20px 40px {{ $theme['glow'] }}; }
        .img-zoom { transition: transform .4s ease; } .img-zoom:hover { transform: scale(1.06); }
        .accent { color: {{ $theme['accent'] }}; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800">

    <header class="fixed top-0 inset-x-0 z-20 bg-white/80 backdrop-blur-md shadow-sm">
        <div class="max-w-6xl mx-auto px-5 py-4 flex items-center justify-between">
            <span class="text-lg sm:text-xl font-black tracking-tight accent">{{ $business->name }}</span>
            <nav class="flex gap-4 sm:gap-7 text-sm font-semibold text-slate-600">
                <a href="#about" class="hover:opacity-60 transition">About</a>
                <a href="#services" class="hover:opacity-60 transition">Services</a>
                <a href="#pricing" class="hover:opacity-60 transition">Pricing</a>
                <a href="#contact" class="px-4 py-1.5 rounded-full text-white text-xs sm:text-sm" style="background: {{ $theme['accent'] }}">Contact</a>
            </nav>
        </div>
    </header>

    <section class="hero-bg relative overflow-hidden text-white pt-32 pb-20 sm:pt-40 sm:pb-28">
        <div class="relative max-w-6xl mx-auto px-5 text-center fade-up">
            <span class="glass inline-block text-xs sm:text-sm font-semibold tracking-widest uppercase px-4 py-2 rounded-full">{{ $business->city }} • Est. for you</span>
            <h1 class="display mt-6 text-5xl sm:text-7xl font-extrabold leading-[1.05]">{{ $hero->content['heading'] ?? $business->name }}</h1>
            <p class="mt-5 text-base sm:text-xl text-white/85 max-w-2xl mx-auto">{{ $hero->content['subheading'] ?? $business->city }}</p>
            <div class="mt-9 flex flex-col sm:flex-row gap-3 justify-center">
                <a href="#services" class="bg-white font-bold px-7 py-3.5 rounded-full shadow-lg hover:scale-105 transition" style="color: {{ $theme['accent'] }}">Explore services</a>
                <a href="#contact" class="glass font-bold px-7 py-3.5 rounded-full hover:scale-105 transition">Get in touch →</a>
            </div>
        </div>
        <div class="floaty absolute -bottom-10 -left-10 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>
        <div class="floaty absolute top-20 -right-10 w-56 h-56 rounded-full bg-white/10 blur-2xl" style="animation-delay: 1.5s"></div>
    </section>

    <main class="max-w-6xl mx-auto px-5 py-10 sm:py-14 space-y-12 sm:space-y-16">

        <section id="about" class="fade-up d1 -mt-16 sm:-mt-20 relative z-10">
            <div class="bg-white rounded-[2rem] shadow-xl p-7 sm:p-10 flex flex-col sm:flex-row gap-6 items-start">
                <div class="w-14 h-14 shrink-0 rounded-2xl flex items-center justify-center text-white text-2xl font-black" style="background: {{ $theme['grad'] }}">✦</div>
                <div>
                    <p class="text-xs font-bold tracking-widest uppercase accent">About us</p>
                    <h2 class="display text-3xl font-bold mt-1">Welcome to {{ $business->name }}</h2>
                    <p class="mt-3 text-slate-600 leading-relaxed text-base sm:text-lg">{{ $about->content['text'] ?? 'Details coming soon.' }}</p>
                </div>
            </div>
        </section>

        <section id="services" class="fade-up d2">
            <p class="text-xs font-bold tracking-widest uppercase accent">What we do</p>
            <h2 class="display text-3xl sm:text-4xl font-bold mt-1">Our Services</h2>
            @if(count($services->content['items'] ?? []))
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">
                    @foreach($services->content['items'] as $i => $item)
                        <div class="card bg-white rounded-[1.5rem] shadow p-6 sm:p-7">
                            <span class="inline-flex w-11 h-11 rounded-xl items-center justify-center text-white font-black" style="background: {{ $theme['grad'] }}">{{ $i + 1 }}</span>
                            <h3 class="font-bold text-lg mt-4">{{ $item['name'] ?? '' }}</h3>
                            <p class="mt-2 text-slate-600 text-sm leading-relaxed">{{ $item['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-6 text-slate-500 bg-white rounded-[1.5rem] shadow p-7">Services not provided yet — ask the owner for details, and this page will fill in.</p>
            @endif
        </section>

        <section id="pricing" class="fade-up d3">
            <p class="text-xs font-bold tracking-widest uppercase accent">Clear &amp; simple</p>
            <h2 class="display text-3xl sm:text-4xl font-bold mt-1">Pricing</h2>
            @if(count($pricing->content['items'] ?? []))
                <div class="mt-6 bg-white rounded-[1.5rem] shadow-xl overflow-hidden">
                    @foreach($pricing->content['items'] as $item)
                        <div class="flex justify-between gap-4 px-6 sm:px-8 py-5 border-b last:border-0 hover:bg-slate-50 transition">
                            <span class="font-semibold">{{ $item['item'] ?? '' }}</span>
                            <span class="font-black accent whitespace-nowrap">{{ $item['price'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="mt-6 text-slate-500 bg-white rounded-[1.5rem] shadow p-7">Pricing not provided yet — ask the owner for details.</p>
            @endif
        </section>

        @if($business->sources->where('type', 'photo')->count())
            <section class="fade-up d4">
                <p class="text-xs font-bold tracking-widest uppercase accent">Take a look</p>
                <h2 class="display text-3xl sm:text-4xl font-bold mt-1">Photos</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6">
                    @foreach($business->sources->where('type', 'photo') as $source)
                        <div class="overflow-hidden rounded-[1.5rem] shadow">
                            <img src="{{ Storage::url($source->path) }}" class="img-zoom w-full h-48 sm:h-56 object-cover">
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section id="contact" class="fade-up d4 rounded-[2rem] shadow-xl p-8 sm:p-10 text-white" style="background: {{ $theme['grad'] }}">
            <h2 class="display text-3xl sm:text-4xl font-bold">Visit us today</h2>
            <p class="mt-4 text-white/90">Phone: <strong>{{ $contact->content['phone'] ?? 'Not provided' }}</strong></p>
            <p class="mt-1 text-white/90">Address: <strong>{{ $contact->content['address'] ?? 'Not provided' }}</strong></p>
            @if(!empty($business->social_links))
                <div class="mt-6 flex flex-wrap gap-3">
                    @foreach($business->social_links as $name => $url)
                        <a href="{{ $url }}" target="_blank" class="bg-white font-bold px-5 py-2.5 rounded-full text-sm hover:scale-105 transition shadow" style="color: {{ $theme['accent'] }}">{{ ucfirst($name) }} →</a>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <footer class="text-center text-sm text-slate-400 py-8">
        {{ $business->name }}, {{ $business->city }} — built with AI Builds My Website
    </footer>
</body>
</html>