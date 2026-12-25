@php
  $blocks = [
    [
      'q' => '足場を組まずに高所作業はできる？',
      'type' => 'rows',
      'p1' => '高所の外壁や窓の作業は、足場を組む方法だけではありません。ロープアクセス・ゴンドラ・高所作業車の3つを、総称して「無足場工法」と呼びます。',
      'p2a' => 'どれが合うかは、建物の形と作業の種類で決まります。',
      'p2b' => '足場の組立・解体が発生しないのが、3つに共通する特徴です。',
      'dTitle' => '工法ごとの向いている場面',
      'rows' => [['ロープアクセス', 'ピンポイントの補修、複雑な形の壁面'], ['ゴンドラ', '高層ビルの窓清掃など、面で行う定期作業'], ['高所作業車', '車両が入れる低〜中層で、範囲が狭いとき']],
      'dNote' => '3つの工法の、一般的な使い分けです。',
      'checks' => [
        ['建物の形と、作業の種類から、工法を選ぶ', '外壁の部分補修のような作業か、窓清掃のような面の作業か。建物の高さや、車両・機材を置ける場所でも、使える工法が変わります。'],
        ['現地調査で、その建物に使える工法かを判断してもらう', 'ロープアクセスでは、屋上にロープを固定できる支点があるかと、建物周辺に作業スペースがあるかが、主に確認されます。'],
      ],
      'close1' => '足場が必要かどうかは、工法の選び方で変わります。',
      'close2' => '建物と作業内容を伝えたうえで、複数の会社に提案してもらいましょう。',
      'refs' => [['高所作業4工法の比較ガイド', 'four-high-altitude-methods-comparison'], ['無足場工法とは', 'no-scaffold-method-overview'], ['無足場工法は違法ではないか', 'no-scaffold-method-legality']],
    ],
    [
      'q' => '外壁の調査は、何年ごとに必要？',
      'type' => 'cycle',
      'p1' => '建築基準法12条点検の対象になるビルやマンションでは、外壁の全面打診等調査を、おおむね10年ごとに行う決まりです。',
      'p2a' => '手の届かない高所は、足場のほか、ロープアクセスなどの「同等の方法」でも調査できます。',
      'p2b' => 'ドローンによる赤外線調査も、2022年の告示改正で認められました。',
      'dTitle' => '外壁の全面調査のサイクル',
      'dNote' => '12条点検の対象建物での、一般的な取り扱いです。',
      'checks' => [
        ['建物全体の定期調査とは別に、外壁の10年周期を管理する', '「築10年が近いのに把握していなかった」という見落としが起きやすい点です。竣工または前回の外壁改修・全面調査から、おおむね10年を超えると対象になります。'],
        ['調査できる人の資格を、依頼前に確認する', '調査できるのは、一級・二級建築士か特定建築物調査員です。報告書には調査者の氏名と資格が載るので、契約前に在籍状況を聞けます。'],
      ],
      'close1' => '築10年が近づいたら、調査の時期と方法を決めておきましょう。',
      'close2' => '調べる方法は、足場・ロープアクセス・ゴンドラ・赤外線などから、建物に合わせて選べます。',
      'refs' => [['建築基準法12条点検の解説', 'article-12-building-inspection'], ['特定建築物調査員とは', 'certified-building-inspector-qualification'], ['ドローン・赤外線による外壁調査', 'exterior-inspection-drone-infrared']],
    ],
    [
      'q' => '依頼から作業完了までの流れは？',
      'type' => 'steps',
      'p1' => '初めて高所作業を頼むときは、現地調査から始まります。現地調査は見積もりの精度を上げるための工程で、契約の前提ではありません。',
      'p2a' => '現地調査は30分〜1時間程度、見積書が届くまでは1〜2週間程度が一般的です。',
      'p2b' => '期間は目安で、建物や時期によって変わります。',
      'dTitle' => '依頼から完了までの4段階',
      'steps' => [['現地調査', '30分〜1時間程度'], ['見積書の受け取り', '1〜2週間程度'], ['契約', '提出物を取り決める'], ['作業・完了報告', '報告書と写真で確認']],
      'dNote' => '期間は、一般的な目安です。',
      'checks' => [
        ['見積書は、金額だけでなく、内訳・工期・保証まで確認する', '現地調査もせずその場で金額を即答する業者や、極端に早く届く見積書は、粗い概算にとどまっている可能性があります。'],
        ['契約のときに、報告書と写真の提出物を取り決める', '高所は、作業のあとにもう一度近づくのに手間と費用がかかります。撮る箇所、図面の有無、提出の期限を、契約のときに書面にしておきます。'],
      ],
      'close1' => '現地調査の前に、建物の情報と希望の作業内容を整理しておくと進めやすくなります。',
      'close2' => '',
      'refs' => [['見積もりから着工までの流れ', 'quote-to-construction-process-guide'], ['ロープアクセスの現地調査で確認されること', 'rope-access-site-survey-what-to-expect'], ['完了報告と写真の確認方法', 'high-altitude-work-completion-report-photo-check']],
    ],
  ];
  $hl = 'text-gray-900 font-bold bg-blue-100 px-0.5';
@endphp
<section class="mb-16 md:mb-24">
  <div class="flex items-center justify-center mb-8">
    <h2 class="heading-6 text-xl md:text-2xl font-bold">依頼前に知っておきたいこと</h2>
  </div>

  <div class="space-y-20 md:space-y-28 md:w-3/4 mx-auto">
    @foreach($blocks as $b)
    <article>
      <h3 class="bg-blue-900 text-white font-bold text-lg md:text-2xl px-5 md:px-6 py-4 md:py-5">{{ $b['q'] }}</h3>

      <div class="md:grid md:grid-cols-2 md:gap-10 items-start pt-6 md:pt-8">
        <div class="text-sm md:text-base text-gray-700 leading-loose space-y-4 mb-6 md:mb-0">
          <p>{{ $b['p1'] }}</p>
          <p>{{ $b['p2a'] }}<span class="{{ $hl }}">{{ $b['p2b'] }}</span></p>
        </div>

        <div>
          <p class="text-center font-bold text-blue-900 text-sm md:text-base mb-3">{{ $b['dTitle'] }}</p>
          <div class="bg-white border border-blue-200 p-3 md:p-4">
            @if($b['type'] === 'rows')
              <div class="space-y-2">
                @foreach($b['rows'] as $i => $r)
                <div class="flex items-center gap-3">
                  <span class="{{ $i === 0 ? 'bg-blue-600' : 'bg-blue-900' }} text-white text-xs md:text-sm font-bold w-28 md:w-32 py-3 text-center shrink-0">{{ $r[0] }}</span>
                  <span class="text-xs md:text-sm font-bold text-blue-900">{{ $r[1] }}</span>
                </div>
                @endforeach
              </div>
            @elseif($b['type'] === 'cycle')
              <div class="flex items-stretch gap-1 md:gap-2 text-center">
                <span class="flex-1 bg-blue-900 text-white text-xs md:text-sm font-bold p-3 flex items-center justify-center">竣工・前回の外壁改修</span>
                <span class="self-center text-blue-500 font-bold">▶</span>
                <span class="flex-1 bg-blue-600 text-white text-xs md:text-sm font-bold p-3 flex items-center justify-center">おおむね<br>10年</span>
                <span class="self-center text-blue-500 font-bold">▶</span>
                <span class="flex-1 bg-blue-900 text-white text-xs md:text-sm font-bold p-3 flex items-center justify-center">全面打診等調査</span>
              </div>
              <p class="text-xs md:text-sm font-bold text-blue-900 mt-4 text-center">調べる方法：足場／ロープアクセス／ゴンドラ／赤外線（ドローン）など</p>
            @else
              <div class="space-y-2">
                @foreach($b['steps'] as $i => $st)
                <div class="flex items-center gap-3">
                  <span class="{{ $i === 0 ? 'bg-blue-600' : 'bg-blue-900' }} text-white text-xs md:text-sm font-bold w-7 h-7 flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                  <div class="flex-1 flex flex-col md:flex-row md:items-center gap-1 md:gap-3">
                    <span class="bg-blue-900 text-white text-xs md:text-sm font-bold px-3 py-2 md:w-40 shrink-0 text-center">{{ $st[0] }}</span>
                    <span class="text-xs md:text-sm font-bold text-blue-900">{{ $st[1] }}</span>
                  </div>
                </div>
                @if(!$loop->last)<div class="pl-2 text-blue-300 text-xs leading-none">▼</div>@endif
                @endforeach
              </div>
            @endif
          </div>
          <p class="text-xs text-gray-500 mt-2">{{ $b['dNote'] }}</p>
        </div>
      </div>

      <div class="bg-white border border-blue-200 p-5 md:p-8 mt-6 md:mt-8 space-y-5">
        @foreach($b['checks'] as $c)
        <div class="flex gap-4">
          <span class="bg-blue-600 text-white w-7 h-7 flex items-center justify-center shrink-0 font-bold">✓</span>
          <div>
            <p class="font-bold text-blue-900 underline text-sm md:text-base">{{ $c[0] }}</p>
            <p class="text-xs md:text-sm text-gray-700 leading-relaxed mt-1">{{ $c[1] }}</p>
          </div>
        </div>
        @endforeach
      </div>

      <p class="mt-5 text-sm md:text-base text-gray-800"><span class="{{ $hl }}">{{ $b['close1'] }}</span>{{ $b['close2'] }}</p>
      <p class="mt-3 text-xs md:text-sm text-gray-700">参考：
        @foreach($b['refs'] as $r)<a href="{{ url('/news/' . $r[1]) }}" class="text-blue-700 underline">{{ $r[0] }}</a>@if(!$loop->last) ・ @endif @endforeach
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 mt-6">
        <a href="{{ route('quote.create') }}" class="flex items-center justify-center bg-blue-600 hover:bg-blue-700 transition-colors !text-white !no-underline font-bold text-sm md:text-base py-4 px-4 text-center">無料で見積もりを依頼する</a>
        <a href="{{ route('companies.index') }}" class="flex items-center justify-center bg-white border-2 border-blue-600 hover:bg-blue-50 transition-colors !text-blue-700 !no-underline font-bold text-sm md:text-base py-4 px-4 text-center">掲載企業を探す</a>
      </div>
    </article>
    @endforeach
  </div>
</section>
