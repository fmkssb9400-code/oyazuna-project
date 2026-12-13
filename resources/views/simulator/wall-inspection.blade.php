@extends('layouts.app')

@section('title', '外壁調査の費用シミュレーター｜調査方法と費用の幅 - オヤズナ')
@section('description', '建物の条件を選ぶと、外壁調査の方法と費用の幅を確認できます。出典つきで、稟議や予算取りの資料として印刷できます。')

@section('head')
@include('simulator._print')
@endsection

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:py-8">
    @include('simulator._tabs')
    <h1 class="text-2xl md:text-3xl font-bold mb-2">外壁調査の費用シミュレーター</h1>
    <p class="text-sm text-gray-600 mb-6">建物の条件から、調査方法と費用の幅を確認します。稟議や予算取りの資料として印刷できます。メールアドレスの入力は不要です。</p>

    <form id="sim-form" class="bg-white shadow p-4 md:p-8 space-y-6" novalidate>
        <fieldset>
            <legend class="font-bold mb-2">調査の目的</legend>
            <label class="block py-1"><input type="radio" name="purpose" value="report"> 定期報告（建築基準法12条）</label>
            <label class="block py-1"><input type="radio" name="purpose" value="trouble"> 浮き・ひび割れ・落下などの不具合がある</label>
            <label class="block py-1"><input type="radio" name="purpose" value="repair"> 修繕工事の前に状態を確認したい</label>
        </fieldset>

        <div id="trouble-box" class="border border-red-600 bg-red-50 p-4" hidden>
            <p class="font-bold text-red-700 mb-2">先に安全を確保してください</p>
            <p class="text-sm mb-3">落下のおそれがある場所の下は立ち入りを止め、建物の所有者・管理者へ連絡してください。不具合がある場合は、費用の試算より現地確認を優先することをおすすめします。</p>
            <a href="{{ route('quote.create') }}" class="inline-block bg-orange-600 text-white px-6 py-3 font-bold hover:bg-orange-700">現地確認を依頼する</a>
        </div>

        <fieldset>
            <legend class="font-bold mb-2">外壁の仕上げ</legend>
            <label class="block py-1"><input type="radio" name="finish" value="tile"> タイル・石貼り（乾式工法を除く）</label>
            <label class="block py-1"><input type="radio" name="finish" value="mortar"> モルタル</label>
            <label class="block py-1"><input type="radio" name="finish" value="paint"> 塗装</label>
            <label class="block py-1"><input type="radio" name="finish" value="unknown"> 分からない</label>
        </fieldset>

        <div class="grid md:grid-cols-2 gap-4">
            <label class="block"><span class="font-bold block mb-2">階数</span>
                <input type="number" id="floors" min="1" max="100" inputmode="numeric" class="w-full border border-gray-800 px-3 py-3" placeholder="例：8">
            </label>
            <label class="block"><span class="font-bold block mb-2">建物の用途</span>
                <select id="use" class="w-full border border-gray-800 px-3 py-3 bg-white">
                    <option>マンション</option>
                    <option>オフィスビル</option>
                    <option>店舗・商業施設</option>
                    <option>その他</option>
                </select>
            </label>
        </div>

        <fieldset>
            <legend class="font-bold mb-2">外壁を離れた場所から撮影できますか</legend>
            <label class="block py-1"><input type="radio" name="shooting" value="ok"> どの面も離れて撮れそう</label>
            <label class="block py-1"><input type="radio" name="shooting" value="hard"> 隣の建物や道路が近く、撮りにくい面がある</label>
            <label class="block py-1"><input type="radio" name="shooting" value="unknown"> 分からない</label>
        </fieldset>

        <fieldset>
            <legend class="font-bold mb-2">外壁面積（分かる範囲で）</legend>
            <label class="block mb-3"><span class="text-sm text-gray-700 block mb-1">外壁面積が分かる場合（㎡）</span>
                <input type="number" id="area" min="1" inputmode="numeric" class="w-full border border-gray-800 px-3 py-3" placeholder="例：2000">
            </label>
            <p class="text-sm text-gray-700 mb-2">分からない場合は、建物の寸法から概算します。</p>
            <div class="grid grid-cols-3 gap-2">
                <label class="block text-sm">幅（m）<input type="number" id="width" min="1" inputmode="decimal" class="w-full border border-gray-800 px-2 py-3"></label>
                <label class="block text-sm">奥行き（m）<input type="number" id="depth" min="1" inputmode="decimal" class="w-full border border-gray-800 px-2 py-3"></label>
                <label class="block text-sm">階の高さ（m）<input type="number" id="height" min="2" step="0.1" value="3" inputmode="decimal" class="w-full border border-gray-800 px-2 py-3"></label>
            </div>
            <p class="text-xs text-gray-500 mt-1">（幅＋奥行き）×2×階数×階の高さで計算します。階の高さ3mは仮の値です。窓は差し引きません。</p>
        </fieldset>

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
    const man = (yen) => Math.round(yen / 10000).toLocaleString() + '万円';

    const LABEL = {
        purpose: { report: '定期報告', trouble: '不具合の確認', repair: '修繕前の確認' },
        finish: { tile: 'タイル・石貼り', mortar: 'モルタル', paint: '塗装', unknown: '分からない' },
        shooting: { ok: '離れて撮れる', hard: '撮りにくい面がある', unknown: '分からない' },
    };

    form.addEventListener('change', () => {
        document.getElementById('trouble-box').hidden = val('purpose') !== 'trouble';
    });

    function method(purpose, shooting) {
        if (purpose === 'repair') return ['打診調査（ロープアクセスなど）', '補修する箇所と数量を確かめるには、手で叩いて確認する打診が向いています。'];
        if (purpose === 'trouble') return ['現地確認のうえ、打診で状態を確認', '不具合が出ている箇所は、近くで直接確認する必要があります。'];
        if (shooting === 'ok') return ['赤外線調査（一部は打診で確認）', '足場を使わずに広い面を撮影できます。国のガイドラインでは、打診との併用による確認が求められます。'];
        if (shooting === 'hard') return ['赤外線と打診の併用', '撮りにくい面は赤外線の精度が下がるおそれがあるため、打診で補います。'];
        return ['現地確認のうえ、赤外線か打診かを判断', '撮影できる距離と角度によって、赤外線が使えるかが決まります。'];
    }

    function costRows(area) {
        if (!area) {
            return [
                ['赤外線調査', '約120〜450円/㎡'],
                ['ロープアクセスの打診調査', '約240〜600円/㎡'],
            ];
        }
        if (area < 1000) {
            return [
                ['赤外線調査', 'ドローン赤外線は30万円から（1社の例・税抜・諸経費別）'],
                ['ロープアクセスの打診調査', '面積の単価では出せません。現地条件による見積もりになります'],
            ];
        }
        return [
            ['赤外線調査', `約${man(area * 120)}〜${man(area * 450)}`],
            ['ロープアクセスの打診調査', `約${man(area * 240)}〜${man(area * 600)}`],
        ];
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const purpose = val('purpose'), finish = val('finish'), shooting = val('shooting');
        const floors = Math.floor(num('floors'));
        if (!purpose || !finish || !shooting || floors < 1) {
            error.textContent = '調査の目的・仕上げ・階数・撮影の条件を入力してください。';
            error.hidden = false;
            return;
        }
        error.hidden = true;

        let area = Math.round(num('area')), estimated = false;
        if (!area && num('width') && num('depth') && num('height')) {
            area = Math.round((num('width') + num('depth')) * 2 * floors * num('height'));
            estimated = true;
        }
        const use = document.getElementById('use').value;
        const areaText = area ? `${estimated ? '概算 ' : ''}${area.toLocaleString()}㎡` : '未入力';
        const [name, reason] = method(purpose, shooting);
        const rows = costRows(area);
        const conditions = [
            ['目的', LABEL.purpose[purpose]], ['仕上げ', LABEL.finish[finish]], ['用途', use],
            ['階数', floors + '階'], ['撮影条件', LABEL.shooting[shooting]], ['外壁面積', areaText],
        ];

        const notes = [];
        if (purpose === 'report') notes.push('定期報告では、竣工や外壁改修から10年を超え、直近3年以内に全面的な打診等をしていない場合などに、落下で歩行者に危害を加えるおそれのある部分の全面調査が必要になります。報告の時期は自治体（特定行政庁）ごとに異なります。');
        if (finish === 'paint') notes.push('塗装仕上げでも下地がモルタルの場合は、定期報告の打診対象になります。下地は図面か調査資格者への確認が必要です。');
        if (finish === 'unknown') notes.push('仕上げによって対象と方法が変わります。竣工図か改修の記録を用意しておくと確認が早く進みます。');

        const h2 = 'font-bold text-lg border-l-4 border-orange-600 pl-3 mb-2';
        const table = (list) => `<table class="w-full text-sm border-collapse"><tbody>${list.map(([k, v]) =>
            `<tr><th class="border border-gray-300 bg-gray-50 px-2 py-2 text-left w-1/3 align-top">${k}</th><td class="border border-gray-300 px-2 py-2">${v}</td></tr>`).join('')}</tbody></table>`;
        const list = (items) => `<ul class="list-disc pl-5 text-sm space-y-1">${items.map((i) => `<li>${i}</li>`).join('')}</ul>`;
        const link = (url, text) => `<a href="${url}" target="_blank" rel="noopener" class="underline text-blue-700">${text}</a>`;

        result.innerHTML = `
            <p class="text-xl font-bold">外壁調査の検討資料</p>
            <section><h2 class="${h2}">建物の条件</h2>${table(conditions)}</section>
            <section><h2 class="${h2}">調査方法の候補</h2><p class="font-bold mb-1">${name}</p><p class="text-sm">${reason}</p>${notes.length ? '<div class="mt-2">' + list(notes) + '</div>' : ''}</section>
            <section><h2 class="${h2}">費用の幅</h2>${table(rows)}
                <p class="text-sm mt-2">足場・ゴンドラ・高所作業車を使う場合は、仮設費が別にかかります。国土交通省の研究者による調査（2012〜13年実施）では、打診調査の総費用の約4割が仮設費でした。</p>
                <p class="text-xs text-gray-600 mt-2">各社が公開している料金をもとにした幅で、見積額を保証するものではありません。税と諸経費の扱いは会社ごとに異なります（2026年12月13日確認）。<br>
                出典：${link('https://www.taishin-jsda.jp/infrared.html', '日本耐震診断協会')}、${link('https://dronemate.co.jp/exterior-wall-survey-cost', 'ドローンメイト')}、${link('https://withnology.com/service/inspection/', 'Withnology')}、${link('https://www.jstage.jst.go.jp/article/aijt/21/48/21_449/_pdf', '外壁診断費用に関する調査（日本建築学会、2015年）')}</p>
            </section>
            <section><h2 class="${h2}">金額が変わる条件</h2>${list(['仮設の方法（ロープアクセス・ゴンドラ・高所作業車・足場）', '建物の形（庇やセットバックなど凹凸の多さ）', '劣化の程度（浮きが多いほど確認の手間が増えます）', '調査する範囲と、報告書の内容'])}</section>
            <section><h2 class="${h2}">相見積もりで確認すること</h2>${list(['面積に窓などの開口部を含むか', '打診で確認する範囲はどこか', '報告書に損傷図と写真が含まれるか', '仮設費と諸経費が金額に含まれるか', '定期報告の書類作成まで含むか'])}</section>
            <div class="no-print flex flex-col md:flex-row gap-3 justify-center">
                <button type="button" id="print-btn" class="border border-gray-800 px-6 py-3 font-bold">印刷・PDFで保存</button>
                <a href="${quoteUrl}?from=simulator" id="to-quote" class="bg-orange-600 text-white px-6 py-3 font-bold text-center hover:bg-orange-700">この条件で見積もりを依頼する</a>
            </div>`;
        result.hidden = false;

        const summary = ['外壁調査シミュレーターの内容', ...conditions.map(([k, v]) => `${k}: ${v}`), `調査方法の候補: ${name}`].join('\n');
        document.getElementById('print-btn').addEventListener('click', () => window.print());
        document.getElementById('to-quote').addEventListener('click', () => {
            sessionStorage.setItem('simulation', JSON.stringify({ summary, floors, serviceKey: 'inspection' }));
        });
        result.scrollIntoView({ behavior: 'smooth' });
    });
})();
</script>
@endsection
