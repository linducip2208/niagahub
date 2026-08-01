<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi — {{ config('app.name') }}</title>
    <meta name="description" content="Dokumentasi lengkap Pandusolusi. Pengenalan, instalasi, fitur, tutorial step-by-step, deploy Docker, demo account.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; }
        code, pre, .mono { font-family: 'JetBrains Mono', monospace; }
        html { scroll-behavior: smooth; }
        .prose { max-width: 65ch; }
        pre { background: #1e293b; color: #e2e8f0; padding: 16px 20px; border-radius: 12px; overflow-x: auto; font-size: 13px; line-height: 1.6; }
        .card-hover { transition: transform 0.25s, box-shadow 0.25s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 16px 32px -8px rgba(0,0,0,0.12); }
    </style>
</head>
<body class="antialiased">
    <!-- Nav -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="/" class="font-bold text-xl text-indigo-600">{{ config('app.name') }}</a>
            <div class="flex gap-4 text-sm font-medium flex-wrap">
                <a href="#intro" class="text-slate-600 hover:text-indigo-600">Pengenalan</a>
                <a href="#install" class="text-slate-600 hover:text-indigo-600">Instalasi</a>
                <a href="#features" class="text-slate-600 hover:text-indigo-600">Fitur</a>
                <a href="#demo" class="text-slate-600 hover:text-indigo-600">Demo</a>
                <a href="#menu" class="text-slate-600 hover:text-indigo-600">Menu</a>
                <a href="#tutorial" class="text-slate-600 hover:text-indigo-600">Tutorial</a>
                <a href="#docker" class="text-slate-600 hover:text-indigo-600">Docker</a>
                <a href="/admin/login" class="px-4 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Login Admin &rarr;</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 text-white py-24 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl font-extrabold tracking-tight mb-4">{{ $introduction['headline'] }}</h1>
            <p class="text-xl text-indigo-200 max-w-3xl mx-auto">{{ $introduction['description'] }}</p>
            <div class="flex gap-4 justify-center mt-8">
                <a href="/admin/login" class="px-8 py-3 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50">Masuk Admin Panel &rarr;</a>
                <a href="https://bagisto.com/en/download/" class="px-8 py-3 border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10">Download Pandusolusi</a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12 space-y-20">

        <!-- INTRODUCTION -->
        <section id="intro">
            <h2 class="text-3xl font-extrabold mb-8">🚀 Pengenalan</h2>
            <p class="text-slate-600 text-lg mb-8 max-w-3xl">{{ $introduction['description'] }}</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($introduction['highlights'] as $hl)
                <div class="bg-white rounded-xl border border-slate-200 p-5 card-hover">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-2xl">{{ $hl['icon'] }}</span>
                        <h3 class="font-bold text-slate-800">{{ $hl['title'] }}</h3>
                    </div>
                    <p class="text-sm text-slate-500">{{ $hl['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </section>

        <!-- GETTING STARTED -->
        <section id="install">
            <h2 class="text-3xl font-extrabold mb-8">📦 Getting Started</h2>
            <div class="space-y-4">
                @foreach ($gettingStarted as $gs)
                <div class="bg-white rounded-xl border border-slate-200 p-5">
                    <h3 class="font-bold text-lg text-indigo-700">{{ $gs['method'] }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $gs['description'] }}</p>
                    @if(isset($gs['command']))
                        <pre class="mt-3"><code>{{ $gs['command'] }}</code></pre>
                    @endif
                    @if(isset($gs['link']))
                        <a href="{{ $gs['link'] }}" target="_blank" class="inline-block mt-2 text-sm text-indigo-600 hover:underline">Lihat panduan &rarr;</a>
                    @endif
                </div>
                @endforeach
            </div>
        </section>

        <!-- FEATURES -->
        <section id="features">
            <h2 class="text-3xl font-extrabold mb-8">✨ Fitur Pandusolusi</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($features as $feat)
                <div class="bg-white rounded-xl border border-slate-200 p-5 card-hover">
                    <h3 class="font-bold text-slate-800 mb-2">{{ $feat['name'] }}</h3>
                    <p class="text-sm text-slate-500 mb-3">{{ $feat['description'] }}</p>
                    <a href="{{ $feat['link'] }}" target="_blank" class="text-xs text-indigo-600 hover:underline font-medium">Selengkapnya &rarr;</a>
                </div>
                @endforeach
            </div>
        </section>

        <!-- DEMO ACCOUNTS -->
        <section id="demo">
            <h2 class="text-3xl font-extrabold mb-6">🧪 Akun Demo</h2>
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3 text-sm font-semibold text-slate-600">Role</th>
                            <th class="px-6 py-3 text-sm font-semibold text-slate-600">Email</th>
                            <th class="px-6 py-3 text-sm font-semibold text-slate-600">Password</th>
                            <th class="px-6 py-3 text-sm font-semibold text-slate-600">Akses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($demoAccounts as $acc)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $acc['role'] }}</td>
                            <td class="px-6 py-4 mono text-sm text-slate-600">{{ $acc['email'] }}</td>
                            <td class="px-6 py-4 mono text-sm text-slate-600">{{ $acc['password'] }}</td>
                            <td class="px-6 py-4 text-sm text-slate-500">{{ $acc['access'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <!-- MENU STRUCTURE -->
        <section id="menu">
            <h2 class="text-3xl font-extrabold mb-6">📂 Struktur Menu Admin</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($menuStructure as $menu)
                <div class="bg-white rounded-xl border border-slate-200 p-5 card-hover">
                    <h3 class="font-bold text-indigo-700 mb-2">{{ $menu['group'] }}</h3>
                    <ul class="space-y-1">
                        @foreach ($menu['items'] as $item)
                            <li class="text-sm text-slate-600">• {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </section>

        <!-- TUTORIAL -->
        <section id="tutorial">
            <h2 class="text-3xl font-extrabold mb-8">📖 Tutorial Langkah Demi Langkah</h2>

            @foreach ($tutorial as $phase)
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center text-sm font-bold">{{ $loop->index + 1 }}</span>
                    {{ $phase['phase'] }}
                </h3>
                <div class="space-y-4">
                    @foreach ($phase['steps'] as $step)
                    <div class="bg-white rounded-xl border border-slate-200 p-5 flex gap-4 card-hover">
                        <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0">{{ $step['num'] }}</div>
                        <div>
                            <h4 class="font-bold text-slate-800">{{ $step['title'] }}</h4>
                            <p class="text-sm text-slate-500 mt-1">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </section>

        <!-- DOCKER PRODUCTION -->
        <section id="docker">
            <h2 class="text-3xl font-extrabold mb-8">🐳 Docker Production Deployment</h2>
            <p class="text-slate-600 text-lg mb-8">{{ $docker['overview'] }}</p>

            <!-- Variants -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Web Server Variants</h3>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Varian</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Web Server</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">PHP SAPI</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Docker Tag</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($docker['variants'] as $v)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 font-semibold text-slate-800">{{ $v['server'] }}</td>
                                <td class="px-6 py-3 text-sm text-slate-600">—</td>
                                <td class="px-6 py-3 text-sm text-slate-600">{{ $v['php'] }}</td>
                                <td class="px-6 py-3 text-sm mono text-slate-600">{{ $v['tag'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- What's Inside -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Yang Ada di Dalam Image</h3>
                <ul class="bg-white rounded-xl border border-slate-200 p-6 space-y-2">
                    @foreach ($docker['inside'] as $item)
                        <li class="text-sm text-slate-600">• {{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Quick Start -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Quick Start</h3>
                <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                    <div>
                        <p class="text-sm font-semibold text-slate-700 mb-2">Pull dari Docker Hub:</p>
                        <pre><code>{{ $docker['quickstart']['pull'] }}</code></pre>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700 mb-2">Run di port 80:</p>
                        <pre><code>{{ $docker['quickstart']['run'] }}</code></pre>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-700 mb-2">Run di port lain:</p>
                        <pre><code>{{ $docker['quickstart']['runAlt'] }}</code></pre>
                    </div>
                </div>
            </div>

            <!-- Persistence -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Persistence (Volumes)</h3>
                <pre class="mb-4"><code>{{ $docker['persistence']['command'] }}</code></pre>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Volume</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Container Path</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Yang Dipersist</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($docker['persistence']['volumes'] as $vol)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 font-mono text-sm text-slate-700">{{ $vol['volume'] }}</td>
                                <td class="px-6 py-3 text-sm mono text-slate-600">{{ $vol['path'] }}</td>
                                <td class="px-6 py-3 text-sm text-slate-500">{{ $vol['desc'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- External DB -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">External Database Mode</h3>
                <pre class="mb-2"><code>{{ $docker['externalDb']['command'] }}</code></pre>
                <p class="text-sm text-slate-500 bg-amber-50 border border-amber-200 rounded-xl p-4">{{ $docker['externalDb']['note'] }}</p>
            </div>

            <!-- Env Vars -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Environment Variables (Runtime)</h3>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Variable</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Default</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($docker['envVars'] as $ev)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 text-sm mono text-slate-700 font-semibold">{{ $ev['var'] }}</td>
                                <td class="px-6 py-3 text-sm mono text-slate-600">{{ $ev['default'] }}</td>
                                <td class="px-6 py-3 text-sm text-slate-500">{{ $ev['desc'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Build -->
            <div class="mb-10">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Build Sendiri</h3>
                <pre class="mb-4"><code>{{ $docker['build']['command'] }}</code></pre>
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Build Arg</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Default</th>
                                <th class="px-6 py-3 text-sm font-semibold text-slate-600">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($docker['build']['buildArgs'] as $ba)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-3 text-sm mono text-slate-700 font-semibold">{{ $ba['arg'] }}</td>
                                <td class="px-6 py-3 text-sm mono text-slate-600">{{ $ba['default'] }}</td>
                                <td class="px-6 py-3 text-sm text-slate-500">{{ $ba['desc'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Security -->
            <div class="mb-4">
                <h3 class="text-xl font-bold text-indigo-700 mb-4">Security Checklist (Production)</h3>
                <ul class="bg-red-50 border border-red-200 rounded-xl p-6 space-y-2">
                    @foreach ($docker['security'] as $sec)
                        <li class="text-sm text-red-800">⚠️ {{ $sec }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <!-- COMMUNITY -->
        <section id="community">
            <h2 class="text-3xl font-extrabold mb-8">🌐 Komunitas & Support</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($community as $key => $com)
                <a href="{{ $com['url'] }}" target="_blank" class="bg-white rounded-xl border border-slate-200 p-5 card-hover block">
                    <h3 class="font-bold text-indigo-700 mb-1">{{ $com['label'] }}</h3>
                    <p class="text-sm text-slate-500">{{ $com['desc'] }}</p>
                </a>
                @endforeach
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl font-extrabold mb-3">Siap Memulai?</h2>
            <p class="text-indigo-200 mb-6 max-w-lg mx-auto">Login ke admin panel dan ikuti tutorial di atas untuk setup toko online Anda. Pandusolusi open source, gratis selamanya di bawah lisensi MIT.</p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="/admin/login" class="px-8 py-3 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50">Login Admin &rarr;</a>
                <a href="/" class="px-8 py-3 border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10">Lihat Storefront</a>
                <a href="https://github.com/bagisto/bagisto" target="_blank" class="px-8 py-3 border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10">GitHub</a>
            </div>
        </section>

    </main>

    <footer class="border-t border-slate-200 py-8 text-center text-sm text-slate-400">
        © {{ date('Y') }} {{ config('app.name') }} · MIT License · <a href="https://whitelabel.co.id" class="text-indigo-600 hover:underline">Source Code tersedia di Whitelabel.co.id</a>
    </footer>
</body>
</html>
