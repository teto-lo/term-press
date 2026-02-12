<!DOCTYPE html>
<html lang="ja" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ホーム') | TermPress</title>
    <meta name="description" content="@yield('meta_description', '今さら聞けないを、今すぐ理解。知らないと会話が止まる言葉たち。')">
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%236366f1'/><text x='50' y='70' font-size='60' font-weight='bold' fill='white' text-anchor='middle' font-family='sans-serif'>T</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 8s ease infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(3deg);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(139, 92, 246, 0.5);
            }
        }

        .animate-pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        /* グラスモーフィズム */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* ネオンテキスト風 */
        .neon-text {
            text-shadow: 0 0 10px rgba(99, 102, 241, 0.5),
                0 0 20px rgba(139, 92, 246, 0.3),
                0 0 30px rgba(168, 85, 247, 0.2);
        }
    </style>
    @stack('head')
</head>

<body class="h-full flex flex-col bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 text-gray-900 antialiased">
    <!-- 背景デコレーション -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div
            class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-purple-300 to-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float">
        </div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-gradient-to-br from-indigo-300 to-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"
            style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-br from-purple-300 to-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"
            style="animation-delay: 4s;"></div>
    </div>

    <!-- ヘッダー広告 -->
    @if ($headerAd = \App\Models\Ad::getForPosition('header'))
        <div class="relative bg-white/80 backdrop-blur-sm border-b border-white/60 shadow-sm">
            <div class="container mx-auto px-4 py-2">
                <div class="max-w-7xl mx-auto text-center">
                    {!! $headerAd !!}
                </div>
            </div>
        </div>
    @endif

    <header class="sticky top-0 z-50 glass border-b border-white/60 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-4 group">
                    <div class="relative">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl blur-lg opacity-60 group-hover:opacity-100 transition-opacity animate-pulse-glow">
                        </div>
                        <div
                            class="relative w-12 h-12 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform animate-gradient">
                            <span class="text-white font-black text-2xl">T</span>
                        </div>
                    </div>
                    <div>
                        <h1
                            class="text-2xl font-black tracking-tight bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                            TermPress
                        </h1>
                        <p class="text-xs text-gray-500 font-semibold -mt-0.5">今さら聞けないを、今すぐ理解</p>
                    </div>
                </a>

                <nav class="flex items-center gap-3">
                    <a href="{{ route('home') }}"
                        class="px-5 py-2.5 text-sm font-bold text-gray-700 hover:text-gray-900 hover:bg-white/60 rounded-xl transition-all">
                        🏠 ホーム
                    </a>
                    <a href="{{ route('home') }}#categories"
                        class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-xl hover:shadow-lg hover:scale-105 transition-all animate-gradient">
                        📚 カテゴリ
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-1 container mx-auto px-4 py-8 md:py-16 relative">
        @yield('content')
    </main>
    @if ($sideAd = \App\Models\Ad::getForPosition('side_or_floating'))
    <!-- PC用：右サイド追従広告 -->
        <div class="hidden lg:block fixed top-32 right-6 z-40 w-[300px]">
            <div class="glass border border-white/60 rounded-2xl p-4 shadow-2xl sticky top-32">
                {!! $sideAd !!}
            </div>
        </div>

        <!-- スマホ用：右下固定広告 -->
        <div class="lg:hidden fixed bottom-4 right-4 z-50">
            <div
                class="glass border border-white/60 rounded-2xl p-3 shadow-2xl w-64 animate-fade-in-up">
                {!! $sideAd !!}
            </div>
        </div>
    @endif

    <!-- フッター広告 -->
    @if ($footerAd = \App\Models\Ad::getForPosition('footer'))
        <div class="relative bg-white/80 backdrop-blur-sm border-t border-white/60 py-4 shadow-lg">
            <div class="container mx-auto px-4">
                <div class="max-w-7xl mx-auto text-center">
                    {!! $footerAd !!}
                </div>
            </div>
        </div>
    @endif

    <footer class="relative mt-auto bg-gradient-to-br from-gray-900 via-indigo-900 to-purple-900 text-white">
        <div
            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQiIHdpZHRoPSI2MCIgaGVpZ2h0PSI2MCIgcGF0dGVyblVuaXRzPSJ1c2VyU3BhY2VPblVzZSI+PHBhdGggZD0iTSAxMCAwIEwgMCAwIDAgMTAiIGZpbGw9Im5vbmUiIHN0cm9rZT0id2hpdGUiIHN0cm9rZS13aWR0aD0iMC41IiBvcGFjaXR5PSIwLjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZCkiLz48L3N2Zz4=')] opacity-20">
        </div>
        <div class="container mx-auto px-4 py-12 relative">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-8">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-2xl animate-gradient">
                            <span class="text-white font-black text-2xl">T</span>
                        </div>
                        <div>
                            <p
                                class="font-black text-2xl bg-gradient-to-r from-indigo-300 via-purple-300 to-pink-300 bg-clip-text text-transparent">
                                TermPress</p>
                            <p class="text-sm text-indigo-200">置いていかれないための用語辞典</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <a href="{{ route('home') }}"
                            class="text-indigo-200 hover:text-white transition-colors font-semibold">
                            ホーム
                        </a>
                        <a href="{{ route('home') }}#categories"
                            class="text-indigo-200 hover:text-white transition-colors font-semibold">
                            カテゴリ
                        </a>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-8 text-center">
                    <p class="text-sm text-indigo-200 mb-2">
                        知らないと、会話が一瞬止まる言葉たち 💬
                    </p>
                    <p class="text-xs text-indigo-300/60">
                        &copy; {{ date('Y') }} TermPress. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
