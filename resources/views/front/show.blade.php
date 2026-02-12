@extends('front.layout')

@section('title', $term->title)
@section('meta_description', $term->meta_description ?? $term->short_description)

@section('content')
    <article class="max-w-3xl mx-auto animate-fade-in-up">
        <!-- パンくず -->
        <nav class="mb-6">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-900 transition-colors">
                        ホーム
                    </a>
                </li>
                <li class="text-gray-300">/</li>
                <li>
                    <a href="{{ route('category.show', $term->category) }}"
                        class="text-gray-500 hover:text-gray-900 transition-colors">
                        {{ $term->category->name }}
                    </a>
                </li>
                <li class="text-gray-300">/</li>
                <li class="text-gray-900 font-medium truncate">{{ $term->title }}</li>
            </ol>
        </nav>

        <div class="bg-white rounded-3xl overflow-hidden border border-gray-200 shadow-sm">
            <!-- ヘッダー -->
            <header class="p-8 md:p-10 border-b border-gray-100">
                <div class="flex items-center gap-3 mb-6">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg">
                        {{ $term->category->name }}
                    </span>
                    <time class="text-xs text-gray-400">{{ $term->updated_at->format('Y.m.d') }} 更新</time>
                </div>
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $term->title }}
                </h1>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 rounded-xl">
                    <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-semibold text-indigo-700">3分で理解</span>
                </div>
            </header>

            <div class="p-8 md:p-10">
                <!-- タイトル下広告 -->
                @if ($afterTitleAd = \App\Models\Ad::getForPosition('after_title'))
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-2xl p-6">
                        {!! $afterTitleAd !!}
                    </div>
                @endif

                <!-- 目次上広告 -->
                @if ($tocAd = \App\Models\Ad::getForPosition('toc_top'))
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-2xl p-6">
                        {!! $tocAd !!}
                    </div>
                @endif

                <!-- 一言でいうと -->
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">一言でいうと</h2>
                    </div>
                    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-6 border border-indigo-100">
                        <p class="text-lg font-bold text-gray-900 leading-relaxed">
                            {{ $term->short_description }}
                        </p>
                    </div>
                </div>

                <!-- 本文 -->
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-gray-900">超ざっくり理解</h2>
                    </div>
                    <div class="prose prose-lg max-w-none">
                        <div class="text-gray-700 leading-relaxed space-y-4">
                            {!! nl2br(e($term->body)) !!}
                        </div>
                    </div>
                </div>

                <!-- コンテンツ中広告 -->
                @if ($midAd = \App\Models\Ad::getForPosition('mid_content'))
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-2xl p-6">
                        {!! $midAd !!}
                    </div>
                @endif

                <!-- 使用例 -->
                @if ($term->example)
                    <div class="mb-10">
                        <div class="flex items-center gap-2 mb-4">
                            <div
                                class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">こう使えばそれっぽい</h2>
                        </div>
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-100">
                            <p class="text-gray-800 leading-relaxed">{{ $term->example }}</p>
                        </div>
                    </div>
                @endif

                <!-- カスタム広告（記事個別） -->
                @if ($term->custom_ad_code)
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-2xl p-6">
                        {!! $term->custom_ad_code !!}
                    </div>
                @endif

                <!-- 記事下広告 -->
                @if ($bottomAd = \App\Models\Ad::getForPosition('article_bottom'))
                    <div class="mb-10 bg-gray-50 border border-gray-200 rounded-2xl p-6">
                        {!! $bottomAd !!}
                    </div>
                @endif

                <!-- わかった感アクション -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-8 text-center border border-gray-200">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-sm mb-3">
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-semibold text-gray-700">理解完了！</span>
                    </div>
                    <p class="text-gray-600 text-sm">これで会話についていける 👍</p>
                </div>
            </div>
        </div>

        <!-- 関連記事前広告 -->
        @if ($relatedTerms->count() && ($beforeRelatedAd = \App\Models\Ad::getForPosition('before_related')))
            <div class="mt-12 bg-white border border-gray-200 rounded-2xl p-6">
                {!! $beforeRelatedAd !!}
            </div>
        @endif

        <!-- 関連用語 -->
        @if ($relatedTerms->count())
            <section class="mt-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">関連する用語</h2>
                    <p class="text-sm text-gray-600">合わせて知っておくとさらに理解が深まる</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($relatedTerms as $related)
                        <a href="{{ route('term.show', $related) }}"
                            class="group bg-white border border-gray-200 hover:border-indigo-300 rounded-2xl p-5 transition-all hover:shadow-lg">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-gray-100 group-hover:bg-gradient-to-br group-hover:from-indigo-500 group-hover:to-purple-600 rounded-xl flex items-center justify-center transition-all">
                                    <svg class="w-5 h-5 text-gray-600 group-hover:text-white transition-colors"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3
                                        class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors mb-1 line-clamp-1">
                                        {{ $related->title }}
                                    </h3>
                                    <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed">
                                        {{ $related->short_description }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
