@extends('layouts.app')

@section('title', '高所の窓ガラス清掃の費用シミュレーター｜面積と頻度から目安を確認 - オヤズナ')
@section('description', '窓ガラスの面積と清掃の頻度から、公開されている料金をもとにした費用の目安を確認できます。稟議や予算取りの資料として印刷できます。')

@section('head')
@include('simulator._print')
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:py-8">
    @include('simulator._tabs')
    <h1 class="text-2xl md:text-3xl font-bold mb-2">窓ガラス清掃の費用シミュレーター</h1>
    <p class="text-sm text-gray-600 mb-6">高所の窓ガラス清掃について、面積と頻度から費用の目安を確認します。稟議や予算取りの資料として印刷できます。メールアドレスの入力は不要です。</p>

    <form id="sim-form" class="bg-white shadow p-4 md:p-8 space-y-6" novalidate>
        <fieldset>
            <legend class="font-bold mb-2">窓ガラスの面積</legend>
            <label class="block mb-3"><span class="text-sm text-gray-700 block mb-1">面積が分かる場合（㎡・片側の面積）</span>
                <input type="number" id="area" min="1" inputmode="numeric" class="w-full border border-gray-800 px-3 py-3" placeholder="例：300">
            </label>
            <p class="text-sm text-gray-700 mb-2">分からない場合は、窓の寸法と枚数から概算します。</p>
            <div class="grid grid-cols-3 gap-2">
                <label class="block text-sm">幅（m）<input type="number" id="width" min="0.1" step="0.1" inputmode="decimal" class="w-full border border-gray-800 px-2 py-3"></label>
                <label class="block text-sm">高さ（m）<input type="number" id="height" min="0.1" step="0.1" inputmode="decimal" class="w-full border border-gray-800 px-2 py-3"></label>
                <label class="block text-sm">枚数<input type="number" id="count" min="1" inputmode="numeric" class="w-full border border-gray-800 px-2 py-3"></label>
            </div>
            <p class="text-xs text-gray-500 mt-1">内側と外側の両面を清掃して、面積は片側分で数えます。</p>
        </fieldset>

        <fieldset>
            <legend class="font-bold mb-2">清掃の頻度</legend>
            <label class="block py-1"><input type="radio" name="frequency" value="spot"> 単発（今回だけ）</label>
            <label class="block py-1"><input type="radio" name="frequency" value="regular"> 年2〜3回</label>
            <label class="block py-1"><input type="radio" name="frequency" value="often"> 年4回以上</label>
        </fieldset>

        <fieldset>
            <legend class="font-bold mb-2">作業方法</legend>
            <label class="block py-1"><input type="radio" name="method" value="rope"> ロープ（ブランコ）</label>
            <label class="block py-1"><input type="radio" name="method" value="gondola"> ゴンドラ</label>
            <label class="block py-1"><input type="radio" name="method" value="boom"> 高所作業車</label>
            <label class="block py-1"><input type="radio" name="method" value="unknown"> 分からない</label>
        </fieldset>

        <fieldset>
            <legend class="font-bold mb-2">道路や歩道に面していますか</legend>
            <label class="block py-1"><input type="radio" name="road" value="yes"> 面している</label>
            <label class="block py-1"><input type="radio" name="road" value="no"> 面していない</label>
            <label class="block py-1"><input type="radio" name="road" value="unknown"> 分からない</label>
        </fieldset>

        <label class="block"><span class="font-bold block mb-2">階数（任意）</span>
            <input type="number" id="floors" min="1" max="100" inputmode="numeric" class="w-full border border-gray-800 px-3 py-3" placeholder="例：8">
        </label>

        <p id="error" class="text-red-600 font-bold" role="alert" hidden></p>
        <div class="text-center">
            <button type="submit" class="bg-orange-600 text-white px-12 py-4 font-bold text-lg hover:bg-orange-700">結果を見る</button>
        </div>
    </form>

    <div id="result" class="bg-white shadow p-4 md:p-8 mt-8 space-y-6" hidden></div>
</div>
@endsection

@section('scripts')
<script>
(function () {
    const form = document.getElementById('sim-form');
    const result = document.getElementById('result');
    const error = document.getElementById('error');
    const quoteUrl = @json(route('quote.create'));
    const val = (name) => form.querySelector(`input[name="${name}"]:checked`)?.value;
    const num = (id) => Math.max(0, Number(document.getElementById(id).value) || 0);
    const man = (yen) => (Math.round(yen / 1000) / 10).toLocaleString() + '万円';

    const LABEL = {
        frequency: { spot: '単発', regular: '年2〜3回', often: '年4回以上' },
        method: { rope: 'ロープ（ブランコ）', gondola: 'ゴンドラ', boom: '高所作業車', unknown: '分からない' },
        road: { yes: '面している', no: '面していない', unknown: '分からない' },
    };
    // 1回あたりの下限額。クリア・ウィズ・ナセナの公開料金(2026-12-13確認)の最安〜最高
    const BANDS = [
        { max: 100, spot: [25000, 30000], regular: [20000, 26000], often: [20000, 22000] },
        { max: 250, spot: [50000, 52000], regular: [40000, 46000], often: [40000, 42000] },
        { max: 500, spot: [68000, 75000], regular: [60000, 64000], often: [60000, 60000] },
    ];

    function cost(area, frequency) {
        const band = BANDS.find((b) => area <= b.max);
        if (band) {
            const [low, high] = band[frequency];
            return [low === high ? `${man(low)}から` : `${man(low)}〜${man(high)}から`, '面積の区分ごとの定額です。区切りは会社ごとに少し異なります。'];
        }
        if (area < 960) {
            return ['個別見積もり', '500㎡を超えると個別見積もりとする会社が多く、目安を出せるだけの公開料金がありません。500㎡の区分（6万円〜）より高くなります。'];
        }
        const note = '公開されている定期清掃の料金例（2社、960〜2,600㎡）をもとにした幅です。単発はこれより高くなることがあります。'
            + (area > 2600 ? '2,600㎡を超える料金例はないため、参考値です。' : '');
        return [`約${man(area * 110)}〜${man(area * 250)}`, note];
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const frequency = val('frequency'), method = val('method'), road = val('road');
        let area = Math.round(num('area')), estimated = false;
        if (!area && num('width') && num('height') && num('count')) {
            area = Math.round(num('width') * num('height') * num('count'));
            estimated = true;
        }
        if (!area || !frequency || !method || !road) {
            error.textContent = '面積（または寸法と枚数）・頻度・作業方法・道路の状況を入力してください。';
            error.hidden = false;
            return;
        }
        error.hidden = true;

        const floors = Math.floor(num('floors'));
        const areaText = `${estimated ? '概算 ' : ''}${area.toLocaleString()}㎡`;
        const [price, priceNote] = cost(area, frequency);
        const conditions = [
            ['ガラス面積', areaText], ['頻度', LABEL.frequency[frequency]], ['作業方法', LABEL.method[method]],
            ['道路・歩道', LABEL.road[road]], ...(floors > 0 ? [['階数', floors + '階']] : []),
        ];

        const extras = [];
        if (road !== 'no') extras.push(['地上監視員', '必要な場合は1人1日2万〜2.5万円']);
        if (method === 'gondola' || method === 'unknown') extras.push(['仮設ゴンドラ', '常設がない場合は設置費がかかります（公開例は14万円・1社）']);
        if (method === 'boom') extras.push(['高所作業車', '車両の費用が別にかかることがあります']);
        if (method === 'boom' && road !== 'no') extras.push(['道路使用許可の申請', '公道に車両を置く場合は3万円〜（公開例・1社）']);

        const h2 = 'font-bold text-lg border-l-4 border-orange-600 pl-3 mb-2';
        const table = (rows) => `<table class="w-full text-sm border-collapse"><tbody>${rows.map(([k, v]) =>
            `<tr><th class="border border-gray-300 bg-gray-50 px-2 py-2 text-left w-1/3 align-top">${k}</th><td class="border border-gray-300 px-2 py-2">${v}</td></tr>`).join('')}</tbody></table>`;
        const list = (items) => `<ul class="list-disc pl-5 text-sm space-y-1">${items.map((i) => `<li>${i}</li>`).join('')}</ul>`;
        const link = (url, text) => `<a href="${url}" target="_blank" rel="noopener" class="underline text-blue-700">${text}</a>`;

        result.innerHTML = `
            <p class="text-xl font-bold">窓ガラス清掃の検討資料</p>
            <section><h2 class="${h2}">建物の条件</h2>${table(conditions)}</section>
            <section><h2 class="${h2}">1回あたりの費用の目安（内外両面）</h2>
                <p class="text-2xl font-bold mb-1">${price}</p><p class="text-sm">${priceNote}</p>
                <p class="text-xs text-gray-600 mt-2">各社が公開している料金をもとにした目安で、見積額を保証するものではありません。税抜表示の会社と、税の記載がない会社があります（2026年12月13日確認）。<br>
                出典：${link('https://www.clear-limited.com/menu_price/', 'クリア')}、${link('https://www.gowizyou.co.jp/price/', 'ウィズ')}、${link('https://nasena.co.jp/price/', 'ナセナ')}、${link('https://k-onetec.co.jp/day/teikiglasscleaning', 'ケーワンテック')}、${link('https://www.asljapan.co.jp/userguide/', 'アゼルジャパン')}</p>
            </section>
            ${extras.length ? `<section><h2 class="${h2}">別にかかる可能性がある費用</h2>${table(extras)}</section>` : ''}
            <section><h2 class="${h2}">金額が変わる条件</h2>${list(['ロープを降ろす回数（建物の横幅や形）', '屋上にロープを固定できる丸環などがあるか', '汚れの程度', '作業できる曜日や時間帯の指定'])}</section>
            <section><h2 class="${h2}">相見積もりで確認すること</h2>${list(['面積の数え方（両面込みか、片面ごとか）', 'サッシや網戸が含まれるか', '地上監視員と諸経費が含まれるか', '雨や強風で延期した場合の扱い', '賠償責任保険への加入と、特別教育の修了'])}</section>
            <div class="no-print flex flex-col md:flex-row gap-3 justify-center">
                <button type="button" id="print-btn" class="border border-gray-800 px-6 py-3 font-bold">印刷・PDFで保存</button>
                <a href="${quoteUrl}?from=simulator" id="to-quote" class="bg-orange-600 text-white px-6 py-3 font-bold text-center hover:bg-orange-700">この条件で見積もりを依頼する</a>
            </div>`;
        result.hidden = false;

        const summary = ['窓ガラス清掃シミュレーターの内容', ...conditions.map(([k, v]) => `${k}: ${v}`)].join('\n');
        document.getElementById('print-btn').addEventListener('click', () => window.print());
        document.getElementById('to-quote').addEventListener('click', () => {
            sessionStorage.setItem('simulation', JSON.stringify({ summary, floors: floors > 0 ? floors : '', serviceKey: 'window' }));
        });
        result.scrollIntoView({ behavior: 'smooth' });
    });
})();
</script>
@endsection
