@extends('layouts.app')

@php
    // <title>タグは検索結果での表示上限(日本語でおおむね32字前後)を考慮して短縮する。
    // H1(本文見出し)は$article->titleを直接使っているため、ここでの短縮の影響を受けない。
    $__titleLimit = 30;
    $__articleTitleForTag = mb_strlen($article->title) > $__titleLimit
        ? mb_substr($article->title, 0, $__titleLimit) . '…'
        : $article->title;

    $__articleDesc = $article->excerpt ? strip_tags($article->excerpt) : '';
    $__articleDesc = mb_strlen($__articleDesc) > 155 ? mb_substr($__articleDesc, 0, 155) . '...' : $__articleDesc;
@endphp
@section('title', $__articleTitleForTag . ' | オヤズナ')
@section('description', $__articleDesc ?: '高所ロープ作業の専門業者を口コミと実績で比較できるサイトです。窓ガラス清掃、外壁補修・塗装、鳥害対策などの高所作業に対応。安心・信頼できる業者選びをサポートします。')
@section('og_image', $article->featured_image_url ?: asset('images/logo.png'))

@if(!empty($article->faq_pairs))
@section('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => collect($article->faq_pairs)->map(fn ($item) => [
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $item['a'],
                ],
            ])->values()->all(),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endsection
@endif

@section('content')
<div class="max-w-7xl mx-auto px-2 md:px-4 py-4 md:py-8 overflow-x-hidden">
    @if(!empty($isPreview))
        <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 text-sm font-bold text-center">
            プレビュー中（この内容はまだ公開されていません）
        </div>
    @endif

    <!-- Breadcrumb -->
    <nav class="mb-6">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="{{ route('home') }}" class="hover:text-blue-600">ホーム</a></li>
            <li><span class="mx-2">/</span></li>
            <li><a href="{{ route('news.index') }}" class="hover:text-blue-600">ニュース・記事</a></li>
            <li><span class="mx-2">/</span></li>
            <li class="text-gray-900">{{ Str::limit($article->title, 30) }}</li>
        </ol>
    </nav>
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'ホーム', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'ニュース・記事', 'item' => route('news.index')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => route('news.show', $article->slug)],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    <!-- Main Content with Sidebar -->
    <div class="lg:grid lg:grid-cols-3 lg:gap-8">
        <!-- 左：記事本文 -->
        <div class="lg:col-span-2">
            <article class="bg-white shadow-md overflow-hidden">
                <div class="p-4 md:p-8 pb-0">
                    <!-- Article Meta -->
                    <div class="mb-4">
                        <time class="text-sm text-gray-500">{{ $article->published_at->format('Y年n月j日') }}</time>
                    </div>

                    <!-- Article Title -->
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 leading-tight">{{ $article->title }}</h1>
                </div>

                @if($article->featured_image_url)
                    <div class="aspect-video overflow-hidden mx-4 md:mx-8 mb-6">
                        <img src="{{ $article->featured_image_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="p-4 md:p-8 pt-0">
                    <!-- Supervisor Information -->
                    @if($article->show_supervisor && $article->supervisor)
                    @php
                        $supervisor = $article->supervisor;
                    @endphp
                    <div class="mb-8 bg-gray-50 border border-gray-200 p-6">
                        <div class="flex items-start gap-4">
                            @if($supervisor->avatar_url ?? null)
                                <div class="w-20 h-20 rounded-full overflow-hidden border-2 border-gray-200 flex-shrink-0">
                                    <img src="{{ $supervisor->avatar_url }}"
                                         alt="{{ $supervisor->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-20 h-20 rounded-full bg-blue-100 border-2 border-gray-200 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="flex-1">
                                <div class="text-xs text-gray-500 mb-1">監修者</div>
                                <h3 class="text-base font-medium text-gray-900 mb-1">{{ $supervisor->name }}</h3>
                                @if($supervisor->title)
                                    <p class="text-blue-600 font-normal text-xs mb-2">{{ $supervisor->title }}</p>
                                @endif
                                @if($supervisor->description)
                                    <div class="supervisor-description">
                                        <p class="text-gray-700 text-xs leading-relaxed supervisor-text-preview" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                            {!! nl2br(e($supervisor->description)) !!}
                                        </p>
                                        <p class="text-gray-700 text-xs leading-relaxed supervisor-text-full" style="display: none;">
                                            {!! nl2br(e($supervisor->description)) !!}
                                        </p>
                                        <button onclick="toggleSupervisorDescription(this)" class="text-blue-600 hover:text-blue-800 text-xs mt-2 flex items-center gap-1 supervisor-toggle">
                                            <span class="toggle-text">続きを見る</span>
                                            <svg class="w-3 h-3 toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Table of Contents Toggle -->
                    <div id="toc-container" class="mb-8" style="display: none;">
                        <button id="toc-toggle" class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 font-medium transition-colors">
                            <div class="w-6 h-6 bg-blue-600 rounded-full flex items-center justify-center">
                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"/>
                                </svg>
                            </div>
                            <span>目次</span>
                            <span id="toc-button-text" class="bg-gray-600 text-white px-2 py-1 text-sm">表示</span>
                        </button>
                        
                        <!-- Table of Contents -->
                        <div id="table-of-contents" class="bg-gray-50 border border-gray-200 p-4 mt-4" style="display: none;">
                            <ul id="toc-list" class="space-y-2 text-sm"></ul>
                        </div>
                    </div>

                    <!-- カスタムCSS出力 -->
                    @if($article->custom_css)
                        <style>
                            /* Article {{ $article->id }} Custom CSS */
                            {!! $article->scoped_custom_css !!}
                        </style>
                    @endif

                    <!-- テスト用強制CSS（一時的） -->
                    <style>
                        .article-content .check-point-box {
                            background: linear-gradient(135deg, #e8f5e8 0%, #f0fff0 100%) !important;
                            border: 2px solid #4caf50 !important;
                            border-radius: 0;
                            padding: 20px !important;
                            margin: 30px 0 !important;
                            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.15) !important;
                            position: relative !important;
                        }

                        .article-content .check-point-header {
                            display: flex !important;
                            align-items: center !important;
                            margin-bottom: 15px !important;
                            padding-bottom: 10px !important;
                            border-bottom: 1px solid #c8e6c9 !important;
                        }

                        .article-content .check-icon {
                            background: #4caf50 !important;
                            color: white !important;
                            width: 30px !important;
                            height: 30px !important;
                            border-radius: 50% !important;
                            display: flex !important;
                            align-items: center !important;
                            justify-content: center !important;
                            font-weight: bold !important;
                            font-size: 18px !important;
                            margin-right: 12px !important;
                            flex-shrink: 0 !important;
                        }

                        .article-content .check-point-header h3 {
                            margin: 0 !important;
                            color: #2e7d32 !important;
                            font-size: 18px !important;
                            font-weight: 700 !important;
                            background: none !important;
                            border: none !important;
                            padding: 0 !important;
                            box-shadow: none !important;
                            border-left: none !important;
                        }

                        .article-content .check-list {
                            list-style: none !important;
                            padding: 0 !important;
                            margin: 0 !important;
                        }

                        .article-content .check-list li {
                            position: relative !important;
                            padding-left: 25px !important;
                            margin: 12px 0 !important;
                            line-height: 1.7 !important;
                            color: #2c2c2c !important;
                            font-size: 15px !important;
                        }

                        .article-content .check-list li::before {
                            content: "✓" !important;
                            position: absolute !important;
                            left: 0 !important;
                            top: 2px !important;
                            color: #4caf50 !important;
                            font-weight: bold !important;
                            font-size: 16px !important;
                            width: 18px !important;
                            height: 18px !important;
                            display: flex !important;
                            align-items: center !important;
                            justify-content: center !important;
                        }

                        /* targetlist_21のスタイル */
                        .article-content .targetlist_21 {
                            position: relative !important;
                            margin: 3em 0 2em 0 !important; /* 上部マージンを追加してタイトル用スペースを確保 */
                            padding: 15px 20px 15px 20px !important;
                            background: #f0f7ff !important;
                            border: 2px solid #5b8bd0 !important;
                        }

                        .article-content .targetlist_21 span,
                        .targetlist_21 span,
                        div.targetlist_21 span {
                            position: absolute !important;
                            top: -20px !important;
                            left: 15px !important;
                            background: #5b8bd0 !important;
                            padding: 12px 30px !important;
                            border-radius: 0;
                            font-weight: bold !important;
                            font-size: 18px !important;
                            box-shadow: 1px 1px 2px rgba(0,0,0,.3) !important;
                            color: white !important;
                            min-height: 24px !important;
                            display: flex !important;
                            align-items: center !important;
                            z-index: 10 !important;
                        }

                        /* インラインスタイルも上書き */
                        .targetlist_21[style] span[style] {
                            position: absolute !important;
                            top: -20px !important;
                            left: 15px !important;
                            background: #5b8bd0 !important;
                            padding: 12px 30px !important;
                            border-radius: 0;
                            font-weight: bold !important;
                            font-size: 18px !important;
                            box-shadow: 1px 1px 2px rgba(0,0,0,.3) !important;
                            color: white !important;
                            min-height: 24px !important;
                            display: flex !important;
                            align-items: center !important;
                            z-index: 10 !important;
                        }

                        .article-content .targetlist_21 ul {
                            list-style: none !important;
                            padding: 0 !important;
                            margin: 0 !important;
                        }

                        .article-content .targetlist_21 li {
                            padding: 0 !important;
                            margin: 8px 0 !important;
                            line-height: 1.6 !important;
                        }

                        .article-content .targetlist_21 li::before {
                            display: none !important;
                        }
                        
                        /* モバイル専用の追加調整 */
                        @media (max-width: 767px) {
                            .article-content .targetlist_21,
                            .targetlist_21 {
                                margin: 4em 0 2em 0 !important; /* モバイルでさらに上部マージンを増加 */
                                padding: 20px 15px 20px 15px !important;
                                width: 90vw !important;
                                max-width: 90vw !important;
                                box-sizing: border-box !important;
                            }
                            
                            .article-content .targetlist_21 span,
                            .targetlist_21 span,
                            div.targetlist_21 span {
                                top: -18px !important; /* モバイルでタイトル位置を少し調整 */
                                left: 10px !important;
                                padding: 8px 15px !important;
                                font-size: 14px !important;
                                max-width: calc(90vw - 40px) !important;
                                white-space: nowrap !important;
                                overflow: hidden !important;
                                text-overflow: ellipsis !important;
                            }
                        }
                    </style>



                    <!-- Article Content -->
                    @php
                        // 題名の語から依頼内容を選ぶ（上から順に判定）
                        $__ctaService = null;
                        foreach ([7 => '雨漏り', 6 => '看板', 5 => '鳩|ハト|鳥害|鳥獣', 1 => '窓ガラス|窓清掃|ガラスクリーニング', 2 => '12条|外壁調査|打診', 3 => '補修|タイル|ひび割れ|爆裂|シーリング|笠木', 4 => '塗装'] as $__id => $__re) {
                            if (preg_match("/{$__re}/u", $article->title)) { $__ctaService = $__id; break; }
                        }
                    @endphp
                    <x-quote-cta :service="$__ctaService" />

                    <div class="article-content article-content-{{ $article->id }}">
                        {!! \App\Support\ContentShortcode::render($article->rendered_content) !!}
                    </div>
                </div>
            </article>

            <!-- Navigation -->
            <div class="mt-8 flex flex-col md:flex-row md:justify-between md:items-center space-y-4 md:space-y-0">
                <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    記事一覧に戻る
                </a>

                <!-- Social Share Buttons -->
                <div class="flex justify-center space-x-2">
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(request()->url()) }}" 
                       target="_blank" 
                       class="inline-flex items-center px-3 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M6.29 18.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0020 3.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.073 4.073 0 01.8 7.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 010 16.407a11.616 11.616 0 006.29 1.84"></path>
                        </svg>
                        ツイート
                    </a>
                    
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                       target="_blank" 
                       class="inline-flex items-center px-3 py-2 bg-blue-700 hover:bg-blue-800 text-white text-sm transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M20 10C20 4.477 15.523 0 10 0S0 4.477 0 10c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V10h2.54V7.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V10h2.773l-.443 2.89h-2.33v6.988C16.343 19.128 20 14.991 20 10z" clip-rule="evenodd"></path>
                        </svg>
                        シェア
                    </a>
                </div>
            </div>
        </div>

        <!-- 右：サイドバー -->
        <aside class="mt-10 lg:mt-0 space-y-6">
            <!-- サイドバー広告1 -->
            @php
                $siteSettings = app(\App\Models\SiteSetting::class)->getSettings();
            @endphp
            
            @if(!empty($siteSettings['sidebar_ad_1']))
            <div class="bg-white shadow border border-gray-200">
                <div class="p-4">
                    <div class="text-xs text-gray-400 mb-2 text-center">広告</div>
                    <div class="ad-container">
                        {!! $siteSettings['sidebar_ad_1'] !!}
                    </div>
                </div>
            </div>
            @endif

            <!-- お問い合わせフォーム -->
            <div class="bg-gray-500 shadow-lg text-white">
                <div class="p-6">
                    <h4 class="text-xl font-bold mb-6 text-center">お急ぎの方へ</h4>

                    @php
                        $__quotePrefectures = \App\Models\Prefecture::all();
                        $__quoteServiceCategories = \App\Models\ServiceCategory::all();
                    @endphp
                    <form action="{{ route('quote.store') }}" method="POST" class="space-y-6 article-quote-form">
                        @csrf
                        <div class="grid grid-cols-1 gap-6">
                            <!-- 依頼者区分 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">依頼者区分 <span class="text-red-300">*</span></label>
                                <div class="flex space-x-4">
                                    <label class="flex items-center">
                                        <input type="radio" name="client_kind" value="corp" class="mr-2 js-client-kind" required>
                                        <span class="text-white">法人</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="client_kind" value="personal" class="mr-2 js-client-kind" required>
                                        <span class="text-white">個人</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 会社名(法人選択時のみ) -->
                            <div class="js-company-name-field hidden">
                                <label class="block text-sm font-medium text-white mb-2">会社名 <span class="text-red-300">*</span></label>
                                <input type="text"
                                       name="company_name"
                                       placeholder="例：株式会社○○"
                                       class="js-company-name-input w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- ご担当者名 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">ご担当者名 <span class="text-red-300">*</span></label>
                                <input type="text"
                                       name="name"
                                       placeholder="例：田中太郎"
                                       required
                                       class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- メールアドレス -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">メールアドレス <span class="text-red-300">*</span></label>
                                <input type="email"
                                       name="email"
                                       placeholder="example@email.com"
                                       required
                                       class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- 電話番号 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">電話番号</label>
                                <input type="tel"
                                       name="phone"
                                       placeholder="03-1234-5678"
                                       class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- 都道府県 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">都道府県 <span class="text-red-300">*</span></label>
                                <select name="prefecture_id" required class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                    <option value="">選択してください</option>
                                    @foreach($__quotePrefectures as $prefecture)
                                        <option value="{{ $prefecture->id }}">{{ $prefecture->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- 建物名 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">建物名 <span class="text-xs text-gray-200">（入力推奨）</span></label>
                                <input type="text"
                                       name="building_name"
                                       placeholder="例：○○ビル、○○マンション"
                                       class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- 階数 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">階数 <span class="text-red-300">*</span></label>
                                <input type="number"
                                       name="floors"
                                       min="1"
                                       placeholder="例：10"
                                       required
                                       class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                            </div>

                            <!-- 作業内容 -->
                            <div>
                                <label class="block text-sm font-medium text-white mb-2">作業内容 <span class="text-red-300">*</span></label>
                                <select name="service_category_id" required class="w-full px-3 py-2 text-gray-700 bg-white border border-gray-300 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                                    <option value="">選択してください</option>
                                    @foreach($__quoteServiceCategories as $serviceCategory)
                                        <option value="{{ $serviceCategory->id }}">{{ $serviceCategory->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <p class="text-xs text-gray-200">
                            ※作業範囲や建物の詳細など、見積もりに必要な情報は送信後に業者から直接ご確認させていただきます。
                        </p>
                        <script>
                        document.querySelectorAll('.article-quote-form .js-client-kind').forEach(function(radio) {
                            radio.addEventListener('change', function() {
                                const form = this.closest('.article-quote-form');
                                const field = form.querySelector('.js-company-name-field');
                                const input = form.querySelector('.js-company-name-input');
                                if (this.value === 'corp') {
                                    field.classList.remove('hidden');
                                    input.setAttribute('required', 'required');
                                } else {
                                    field.classList.add('hidden');
                                    input.removeAttribute('required');
                                }
                            });
                        });
                        </script>

                        <button type="submit"
                                class="w-full bg-orange-600 text-white px-6 py-4 font-bold text-lg hover:bg-orange-700 transition-colors">
                            無料で見積もり依頼
                        </button>
                        
                        <div class="text-xs text-gray-200 text-center">
                            <p>※送信後、オヤズナにて内容確認後、適切な業者へ共有いたします。</p>
                            <p>※その後、業者より直接ご連絡させていただきます。</p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- サイドバー広告2 -->
            @if(!empty($siteSettings['sidebar_ad_2']))
            <div class="bg-white shadow border border-gray-200">
                <div class="p-4">
                    <div class="text-xs text-gray-400 mb-2 text-center">広告</div>
                    <div class="ad-container">
                        {!! $siteSettings['sidebar_ad_2'] !!}
                    </div>
                </div>
            </div>
            @endif

            <!-- おすすめ記事 -->

            @if($featuredArticles->count() > 0)
            <div class="bg-white shadow p-6">
                <h2 class="text-xl font-bold mb-6 text-blue-600">
                    おすすめ記事
                </h2>

                <div class="space-y-6">
                    @foreach($featuredArticles as $item)
                        <a href="{{ $item['url'] }}"
                           class="flex gap-4 hover:opacity-80 transition">

                            <div class="w-24 h-16 bg-blue-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if(!empty($item['featured_image_url']))
                                    <img src="{{ $item['featured_image_url'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                                @else
                                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="flex-1">
                                <div class="text-sm font-semibold leading-snug mb-1">
                                    {{ $item['title'] }}
                                </div>
                            </div>

                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- 関連ページ -->
            @if(!empty($hubCategoryPages) || !empty($hubConditionPages))
            <div class="border border-gray-200">
                <div class="bg-blue-500 px-4 py-3">
                    <h2 class="text-white font-bold">関連ページ</h2>
                </div>
                <div class="bg-white divide-y divide-dashed divide-gray-300">
                    <a href="{{ route('companies.index') }}" class="block px-4 py-4 text-blue-600 underline hover:text-blue-800">
                        専門業者一覧（全カテゴリ）
                    </a>
                </div>
                @if($hubCategoryPages->isNotEmpty())
                <div class="bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-600">工法で探す</div>
                <div class="bg-white divide-y divide-dashed divide-gray-300">
                    @foreach($hubCategoryPages as $hubSlug => $hubConfig)
                        <a href="{{ route('hub.category', $hubSlug) }}" class="block px-4 py-4 text-blue-600 underline hover:text-blue-800">
                            {{ $hubConfig['nav_label'] ?? ($hubConfig['label'] . '業者一覧') }}
                        </a>
                    @endforeach
                </div>
                @endif
                @if($hubConditionPages->isNotEmpty())
                <div class="bg-gray-50 px-4 py-2 text-sm font-semibold text-gray-600">条件から絞り込む</div>
                <div class="bg-white divide-y divide-dashed divide-gray-300">
                    @foreach($hubConditionPages as $hubSlug => $hubConfig)
                        <a href="{{ route('hub.category', $hubSlug) }}" class="block px-4 py-4 text-blue-600 underline hover:text-blue-800">
                            {{ $hubConfig['nav_label'] ?? ($hubConfig['label'] . '対応業者一覧') }}
                        </a>
                    @endforeach
                </div>
                @endif
            </div>
            @endif

            <!-- サイドバー広告3 -->
            @if(!empty($siteSettings['sidebar_ad_3']))
            <div class="bg-white shadow border border-gray-200">
                <div class="p-4">
                    <div class="text-xs text-gray-400 mb-2 text-center">広告</div>
                    <div class="ad-container">
                        {!! $siteSettings['sidebar_ad_3'] !!}
                    </div>
                </div>
            </div>
            @endif
        </aside>
    </div>
</div>

    <style>
        /* 記事内のh2スタイル */
        .article-content h2 {
            background: #dfefff;
            box-shadow: 0px 0px 0px 5px #dfefff;
            border: dashed 0.5px #96c2fe;
            padding: 0.6em 0.5em 0.4em;
            color: #454545;
            margin: 1.5em 0;
            position: relative;
            line-height: 1.4;
            display: block;
        }
        
        /* 記事内のh3スタイル */
        .article-content h3 {
            border-left: 4px solid #3b82f6;
            padding: 0.8em 1em;
            background: #f8fafc;
            color: #1f2937;
            margin: 1.5em 0;
            font-weight: 600;
        }
        
        /* 記事内の画像のクリック機能を無効化 */
        .article-content img {
            cursor: default !important;
            pointer-events: none !important;
        }
        
        /* 画像の境界線やボックスシャドウを無効化 */
        .article-content img {
            border: none !important;
            box-shadow: none !important;
            transition: none !important;
        }
        
        /* 画像のサイズ調整（PC用） */
        .article-content img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 1rem auto;
            object-fit: contain;
            width: auto;
        }
        
        /* スマホでの記事コンテナとパディング調整 */
        @media (max-width: 767px) {
            /* HTML全体の制御 */
            html, body {
                overflow-x: hidden !important;
                max-width: 100vw !important;
            }
            
            /* 記事コンテンツ内の全要素 */
            .article-content,
            .article-content *,
            .article-content img,
            .article-content div,
            .article-content p,
            .article-content figure {
                max-width: 85vw !important;
                overflow-x: hidden !important;
                word-wrap: break-word !important;
            }
            
            /* 画像の特別制御 */
            .article-content img {
                width: 85vw !important;
                height: auto !important;
                margin: 1rem auto !important;
                display: block !important;
                object-fit: contain !important;
                border: none !important;
            }
            
            /* 記事全体のコンテナ調整 */
            .max-w-7xl {
                max-width: 100vw !important;
                padding: 0 0.5rem !important;
                overflow-x: hidden !important;
            }
            
            .lg\\:col-span-2 {
                overflow-x: hidden !important;
                width: 100vw !important;
                max-width: 100vw !important;
            }
            
            /* 記事カード自体の調整 */
            .bg-white.rounded-lg.shadow-md {
                overflow: hidden !important;
                margin: 0 !important;
                width: 95vw !important;
                max-width: 95vw !important;
            }
            
            /* 記事コンテンツのパディング調整 */
            .bg-white.rounded-lg.shadow-md > div {
                padding: 0.75rem !important;
                overflow-x: hidden !important;
            }
            
            /* proseクラスの制御 */
            .prose {
                max-width: none !important;
                overflow-x: hidden !important;
            }
            
            /* テーブルや図表の制御 */
            table, figure, .figure {
                max-width: 85vw !important;
                overflow-x: auto !important;
                display: block !important;
            }
        }

        /* 広告コンテナのスタイル */
        .ad-container {
            text-align: center;
            overflow: hidden;
        }

        .ad-container * {
            max-width: 100% !important;
            height: auto !important;
        }

        /* レスポンシブ広告対応 */
        @media (max-width: 768px) {
            .ad-container {
                font-size: 14px;
            }
        }

        /* おすすめ記事のline-clamp */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* 監修者説明文の切り替えアイコン */
        .supervisor-toggle .toggle-icon {
            transition: transform 0.3s ease;
        }

        /* 記事内の表スタイル */
        .article-content table {
            margin: 1.5em 0;
            border-collapse: collapse;
            width: 100%;
            max-width: 100%;
            background-color: white !important;
        }

        .article-content table th,
        .article-content table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #e5e7eb;
            background-color: white !important;
        }

        /* 最初の行（ヘッダー行）のみ薄いグレー */
        .article-content table tr:first-child th,
        .article-content table tr:first-child td,
        .article-content table thead tr th,
        .article-content table thead tr td {
            background-color: #f3f4f6 !important;
            font-weight: 600 !important;
            color: #374151 !important;
        }

        /* 他のすべての行を白背景に強制 */
        .article-content table tr:not(:first-child) th,
        .article-content table tr:not(:first-child) td,
        .article-content table tbody tr th,
        .article-content table tbody tr td {
            background-color: white !important;
            font-weight: normal !important;
        }

        /* 縞模様や他のスタイルを完全に無効化 */
        .article-content table tr:nth-child(even) th,
        .article-content table tr:nth-child(even) td,
        .article-content table tr:nth-child(odd) th,
        .article-content table tr:nth-child(odd) td,
        .article-content table tbody tr:nth-child(even) th,
        .article-content table tbody tr:nth-child(even) td,
        .article-content table tbody tr:nth-child(odd) th,
        .article-content table tbody tr:nth-child(odd) td {
            background-color: white !important;
        }

        /* 最初の行だけは再度グレーに */
        .article-content table tr:first-child:nth-child(1) th,
        .article-content table tr:first-child:nth-child(1) td {
            background-color: #f3f4f6 !important;
            font-weight: 600 !important;
        }

        /* 記事内のカスタムボタンスタイル - 大きなフルサイズボタン */
        .article-content a.bg-blue-500 {
            background-color: #3b82f6 !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 0;
            font-weight: 700 !important;
            font-size: 18px !important;
            padding: 20px 40px !important;
            margin: 2rem 0 !important;
            text-align: center !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3) !important;
            border: none !important;
            position: relative !important;
            overflow: hidden !important;
        }

        .article-content a.bg-blue-500:hover {
            background-color: #1d4ed8 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4) !important;
        }

        .article-content a.bg-blue-500:active {
            transform: translateY(0) !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3) !important;
        }

        .article-content a.bg-green-500 {
            background-color: #10b981 !important;
            color: white !important;
        }

        .article-content a.bg-green-500:hover {
            background-color: #047857 !important;
        }

        .article-content a.bg-orange-500 {
            background-color: #f59e0b !important;
            color: white !important;
            text-decoration: none !important;
            border-radius: 0;
            font-weight: 700 !important;
            font-size: 18px !important;
            padding: 20px 40px !important;
            margin: 2rem 0 !important;
            text-align: center !important;
            display: block !important;
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
            transition: all 0.3s ease !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3) !important;
            border: none !important;
            position: relative !important;
            overflow: hidden !important;
        }

        .article-content a.bg-orange-500:hover {
            background-color: #d97706 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4) !important;
        }

        .article-content a.bg-orange-500:active {
            transform: translateY(0) !important;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3) !important;
        }

        .article-content a.bg-red-500 {
            background-color: #ef4444 !important;
            color: white !important;
        }

        .article-content a.bg-red-500:hover {
            background-color: #dc2626 !important;
        }

        .article-content a.bg-gray-500 {
            background-color: #6b7280 !important;
            color: white !important;
        }

        .article-content a.bg-gray-500:hover {
            background-color: #4b5563 !important;
        }

        /* レスポンシブ表対応 */
        @media (max-width: 767px) {
            .article-content table {
                font-size: 0.875rem;
            }
            
            .article-content table th,
            .article-content table td {
                padding: 8px 6px;
            }
        }

        /* マーカー機能のスタイル */
        .article-content mark,
        .article-content .marker {
            background-color: #fef08a;
            color: #1f2937;
            padding: 2px 0;
            border-radius: 0;
        }


        /* 比較表スタイル（km-接頭辞） */
        .article-content .km-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .article-content .km-table th {
            background-color: #3b82f6;
            color: white;
            font-weight: 600;
            padding: 16px;
            text-align: left;
        }

        .article-content .km-table td {
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .article-content .km-table td:first-child {
            background-color: #f8fafc;
            font-weight: 600;
            color: #1f2937;
            width: 25%;
        }

        .article-content .km-table tr:last-child td {
            border-bottom: none;
        }

        .article-content .km-table tbody tr:hover {
            background-color: #f1f5f9;
        }

        /* レスポンシブ対応（km-table） */
        @media (max-width: 767px) {
            .article-content .km-cta {
                padding: 10px 20px;
                font-size: 14px;
            }

            .article-content .km-table {
                font-size: 14px;
            }

            .article-content .km-table th,
            .article-content .km-table td {
                padding: 12px 8px;
            }

            .article-content .km-table td:first-child {
                width: 30%;
            }
        }
    </style>


<script src="{{ asset('js/frontend-table-fix.js') }}"></script>
<script>
// 記事内の画像のクリック機能を完全に無効化 + モバイル対応
document.addEventListener('DOMContentLoaded', function() {
    const articleImages = document.querySelectorAll('.article-content img');
    
    function resizeImages() {
        const isMobile = window.innerWidth <= 767;
        
        articleImages.forEach(function(img) {
            // 全てのイベントリスナーを削除
            img.onclick = null;
            img.removeAttribute('data-click-handler');
            img.removeAttribute('data-resize-enabled');
            
            // クリックイベントを完全に防止
            img.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                return false;
            }, true);
            
            // スタイルをリセット
            img.style.cursor = 'default';
            img.style.border = 'none';
            img.style.boxShadow = 'none';
            img.style.transition = 'none';
            
            // モバイルでの強制サイズ調整
            if (isMobile) {
                img.style.maxWidth = '85vw';
                img.style.width = '85vw';
                img.style.height = 'auto';
                img.style.display = 'block';
                img.style.margin = '1rem auto';
                img.style.objectFit = 'contain';
                img.style.setProperty('max-width', '85vw', 'important');
                img.style.setProperty('width', '85vw', 'important');
            } else {
                // PC用：通常のスタイルに戻す
                img.style.maxWidth = '100%';
                img.style.width = 'auto';
                img.style.height = 'auto';
                img.style.display = 'block';
                img.style.margin = '1rem auto';
                img.style.objectFit = 'contain';
                img.style.removeProperty('max-width');
                img.style.removeProperty('width');
            }
        });
    }
    
    // 初回実行
    resizeImages();
    
    // リサイズ時にも実行
    window.addEventListener('resize', resizeImages);
});

// 目次生成機能
document.addEventListener('DOMContentLoaded', function() {
    generateTableOfContents();
});

// 監修者説明文の表示切り替え機能
function toggleSupervisorDescription(button) {
    const container = button.closest('.supervisor-description');
    const preview = container.querySelector('.supervisor-text-preview');
    const full = container.querySelector('.supervisor-text-full');
    const toggleText = button.querySelector('.toggle-text');
    const toggleIcon = button.querySelector('.toggle-icon');
    
    if (preview.style.display === 'none') {
        // 全文表示から省略表示に戻す
        preview.style.display = '-webkit-box';
        full.style.display = 'none';
        toggleText.textContent = '続きを見る';
        toggleIcon.style.transform = 'rotate(0deg)';
    } else {
        // 省略表示から全文表示に切り替え
        preview.style.display = 'none';
        full.style.display = 'block';
        toggleText.textContent = '閉じる';
        toggleIcon.style.transform = 'rotate(180deg)';
    }
}

function generateTableOfContents() {
    const articleContent = document.querySelector('.article-content');
    const tocContainer = document.getElementById('toc-container');
    const tocList = document.getElementById('toc-list');
    const tocToggle = document.getElementById('toc-toggle');
    const tocButtonText = document.getElementById('toc-button-text');
    const tableOfContents = document.getElementById('table-of-contents');
    
    if (!articleContent || !tocContainer || !tocList) return;
    
    // h2, h3要素を取得
    const headings = articleContent.querySelectorAll('h2, h3');
    
    if (headings.length === 0) {
        return; // 見出しがない場合は目次を表示しない
    }
    
    let tocHTML = '';
    let counter = 1;
    
    headings.forEach((heading, index) => {
        // 見出しにIDを設定（既存のIDがない場合のみ）
        if (!heading.id) {
            heading.id = `heading-${index + 1}`;
        }
        
        const level = heading.tagName.toLowerCase();
        const text = heading.textContent.trim();
        
        if (level === 'h2') {
            tocHTML += `
                <li class="border-b border-gray-200 pb-2">
                    <a href="#${heading.id}" class="block text-blue-600 hover:text-blue-800 font-medium py-1 transition-colors">
                        ${counter}. ${text}
                    </a>
                </li>
            `;
            counter++;
        } else if (level === 'h3') {
            tocHTML += `
                <li class="ml-4">
                    <a href="#${heading.id}" class="block text-gray-600 hover:text-gray-800 py-1 transition-colors">
                        • ${text}
                    </a>
                </li>
            `;
        }
    });
    
    if (tocHTML) {
        tocList.innerHTML = tocHTML;
        tocContainer.style.display = 'block';
        
        // 目次の表示/非表示切り替え
        let isVisible = false;
        tocToggle.addEventListener('click', function() {
            isVisible = !isVisible;
            if (isVisible) {
                tableOfContents.style.display = 'block';
                tocButtonText.textContent = '非表示';
                tocButtonText.className = 'bg-red-600 text-white px-2 py-1 rounded text-sm';
            } else {
                tableOfContents.style.display = 'none';
                tocButtonText.textContent = '表示';
                tocButtonText.className = 'bg-gray-600 text-white px-2 py-1 rounded text-sm';
            }
        });
        
        // スムーススクロールを追加
        tocList.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') {
                e.preventDefault();
                const targetId = e.target.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    }
}
</script>
<!-- PC版：画面下部固定の見積もり依頼CTA（ホームと同デザイン。少しスクロールしたら表示） -->
<div id="article-fixed-cta" class="hidden md:flex fixed bottom-0 inset-x-0 z-40 justify-center bg-black/50 px-3 py-4 transform translate-y-full transition-transform duration-300">
    <a href="{{ route('quote.create') }}"
       class="inline-flex items-center justify-center gap-3 bg-blue-600 hover:bg-blue-700 transition-colors text-white font-bold text-xl px-12 py-4 shadow-lg glowing-button">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
            <path d="M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
        </svg>
        かんたん入力で見積もり依頼
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctaBar = document.getElementById('article-fixed-cta');
    if (!ctaBar) return;
    const toggleCta = () => ctaBar.classList.toggle('translate-y-full', window.scrollY < 400);
    toggleCta();
    window.addEventListener('scroll', toggleCta, { passive: true });
});
</script>

@endsection