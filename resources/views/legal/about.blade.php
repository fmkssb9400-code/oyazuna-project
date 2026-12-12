@extends('layouts.app')

@section('title', '会社概要 - オヤズナ')
@section('description', '高所作業の一括見積もり・比較サイト「オヤズナ」の運営者情報です。所在地、事業内容、連絡先メールアドレスを掲載しています。')

@section('content')
<x-legal-page title="会社概要" updated="2026年12月12日">

    <section>
        <h2>運営者情報</h2>
        <ul>
            <li>サービス名：オヤズナ（oyazuna.com）</li>
            <li>運営：オヤズナ運営事務局（法人化前の個人運営）</li>
            <li>所在地：東京都新宿区</li>
            <li>連絡先メールアドレス：<a href="mailto:oyazuna.info@gmail.com" class="text-blue-600 hover:underline">oyazuna.info@gmail.com</a></li>
        </ul>
    </section>

    <section>
        <h2>事業内容</h2>
        <p>高所ロープ作業をはじめとする高所作業の一括見積もり・比較サイト「オヤズナ」の運営</p>
    </section>

    <section>
        <h2>お問い合わせ</h2>
        <p><a href="{{ route('contact.create') }}" class="text-blue-600 hover:underline">お問い合わせフォーム</a>からもご連絡いただけます。</p>
    </section>

</x-legal-page>
@endsection
