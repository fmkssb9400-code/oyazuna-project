@extends('layouts.app')

@section('title', '会社概要 - オヤズナ')
@section('description', 'オヤズナの会社概要です。所在地、事業内容、連絡先メールアドレスを掲載しています。')

@section('content')
<div style="max-width: 720px; margin: 0 auto; padding: 40px 16px 64px;">
    <h1 style="font-size: 22px; font-weight: bold; margin-bottom: 24px;">会社概要</h1>
    <table style="width: 100%; border-collapse: collapse; background: #fff; font-size: 15px; line-height: 1.8;">
        <tbody>
            @foreach ([
                'サービス名' => 'オヤズナ',
                '所在地' => '東京都新宿区',
                '事業内容' => '高所ロープ作業をはじめとする高所作業の一括見積もり',
            ] as $label => $value)
                <tr>
                    <th style="width: 8.5em; text-align: left; vertical-align: top; padding: 14px 12px; border: 1px solid #d1d5db; background: #f3f4f6;">{{ $label }}</th>
                    <td style="padding: 14px 12px; border: 1px solid #d1d5db;">{{ $value }}</td>
                </tr>
            @endforeach
            <tr>
                <th style="text-align: left; vertical-align: top; padding: 14px 12px; border: 1px solid #d1d5db; background: #f3f4f6;">メール</th>
                <td style="padding: 14px 12px; border: 1px solid #d1d5db; word-break: break-all;"><a href="mailto:oyazuna.info@gmail.com" style="text-decoration: underline;">oyazuna.info@gmail.com</a></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
