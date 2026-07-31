<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi — {{ config('app.name') }}</title>
    <meta name="description" content="Dokumentasi lengkap aplikasi e-commerce. Tutorial step-by-step, daftar fitur, dan akun demo.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; color: #0f172a; }
        code, pre { font-family: 'JetBrains Mono', monospace; }
        .prose { max-width: 65ch; }
    </style>
</head>
<body class="antialiased">
    <!-- Nav -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="/" class="font-bold text-xl text-indigo-600">{{ config('app.name') }}</a>
            <div class="flex gap-4 text-sm font-medium">
                <a href="#demo" class="text-slate-600 hover:text-indigo-600">Akun Demo</a>
                <a href="#menu" class="text-slate-600 hover:text-indigo-600">Menu</a>
                <a href="#tutorial" class="text-slate-600 hover:text-indigo-600">Tutorial</a>
                <a href="/admin/login" class="px-4 py-1.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">Login Admin &rarr;</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header class="bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 text-white py-20 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-5xl font-extrabold tracking-tight mb-4">Dokumentasi Aplikasi</h1>
            <p class="text-xl text-indigo-200 max-w-2xl mx-auto">Tutorial lengkap step-by-step dari setup awal hingga operasional harian. Semua fitur dijelaskan dengan daftar menu dan akun demo.</p>
            <div class="flex gap-4 justify-center mt-8">
                <a href="/admin/login" class="px-8 py-3 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50">Masuk Admin Panel &rarr;</a>
                <a href="#tutorial" class="px-8 py-3 border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10">Lihat Tutorial</a>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12 space-y-16">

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
                            <td class="px-6 py-4 font-mono text-sm text-slate-600">{{ $acc['email'] }}</td>
                            <td class="px-6 py-4 font-mono text-sm text-slate-600">{{ $acc['password'] }}</td>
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
                <div class="bg-white rounded-xl border border-slate-200 p-5">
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
                    <div class="bg-white rounded-xl border border-slate-200 p-5 flex gap-4">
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

        <!-- CTA -->
        <section class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl p-12 text-center text-white">
            <h2 class="text-3xl font-extrabold mb-3">Siap Memulai?</h2>
            <p class="text-indigo-200 mb-6 max-w-lg mx-auto">Login ke admin panel dan ikuti tutorial di atas untuk setup toko online Anda.</p>
            <div class="flex gap-4 justify-center">
                <a href="/admin/login" class="px-8 py-3 bg-white text-indigo-700 font-bold rounded-xl hover:bg-indigo-50">Login Admin &rarr;</a>
                <a href="/" class="px-8 py-3 border-2 border-white/30 text-white font-bold rounded-xl hover:bg-white/10">Lihat Storefront</a>
            </div>
        </section>

    </main>

    <footer class="border-t border-slate-200 py-8 text-center text-sm text-slate-400">
        © {{ date('Y') }} {{ config('app.name') }} · Powered by Bagisto · <a href="https://whitelabel.co.id" class="text-indigo-600 hover:underline">Source Code tersedia di Whitelabel.co.id</a>
    </footer>
</body>
</html>
