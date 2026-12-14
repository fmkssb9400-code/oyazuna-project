@props(['service' => null])
@php
    $__cta = [
        1 => ['高い窓の清掃を頼みたい方へ', '窓ガラス清掃の見積もりを依頼する'],
        2 => ['外壁の調査を頼みたい方へ', '外壁調査の見積もりを依頼する'],
        3 => ['外壁の傷みが気になる方へ', '外壁補修の見積もりを依頼する'],
        4 => ['外壁の塗装を頼みたい方へ', '外壁塗装の見積もりを依頼する'],
        5 => ['鳩などの鳥害でお困りの方へ', '鳥害対策の見積もりを依頼する'],
        6 => ['看板の点検・修理・撤去を頼みたい方へ', '看板作業の見積もりを依頼する'],
        7 => ['雨漏りの原因を調べたい方へ', '雨漏り調査の見積もりを依頼する'],
    ][$service] ?? ['高所作業を頼みたい方へ', '無料で見積もりを依頼する'];
@endphp
<div class="not-prose border border-blue-200 bg-blue-50 p-4 md:p-5 my-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
    <div>
        <p class="text-base font-bold text-gray-900 !m-0">{{ $__cta[0] }}</p>
        <p class="text-sm text-gray-600 !mt-1 !mb-0">法人向け・無料。建物と作業内容を入力して依頼できます。</p>
    </div>
    <a href="{{ route('quote.create', $service ? ['service' => $service] : []) }}" class="inline-flex shrink-0 items-center justify-center bg-blue-600 hover:bg-blue-700 transition-colors !text-white !no-underline font-bold text-sm md:text-base px-6 py-3">{{ $__cta[1] }}</a>
</div>
