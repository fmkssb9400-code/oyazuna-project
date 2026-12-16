{{-- ヘッダーの地域セレクター。初期表示は東京都。選択はlocalStorageに保存する(JSはlayouts/app側) --}}
@php $default = $regionCounts['tokyo']; @endphp
<div class="relative flex items-center gap-2 whitespace-nowrap" data-region-selector>
    <button type="button" data-region-toggle aria-expanded="false" class="flex items-center gap-1 border border-gray-300 bg-white px-2 py-1 text-blue-950 font-bold cursor-pointer hover:border-blue-500">
        <span data-region-name>{{ $default['name'] }}</span>
        <span aria-hidden="true" class="text-xs">▼</span>
    </button>
    <a href="{{ $default['url'] }}" data-region-link class="text-blue-950 hover:opacity-80 font-bold">掲載社数<span data-region-count class="text-[#1d4ed8] leading-none" style="font-size: 1.25em;">{{ $default['count'] }}</span>社</a>

    <div data-region-panel class="hidden {{ $panelClass }} bg-white border border-gray-300 shadow-lg overflow-y-auto overscroll-contain whitespace-normal text-left text-sm" style="max-height: 70vh; z-index: 60;">
        @foreach($regionCounts as $slug => $pref)
            @if($pref['count'] > 0)
                <a href="{{ $pref['url'] }}" data-region-option="{{ $slug }}" data-name="{{ $pref['name'] }}" data-count="{{ $pref['count'] }}" class="block px-4 py-3 border-b border-gray-100 text-blue-950 hover:bg-blue-50"><span>{{ $pref['name'] }}</span></a>
            @else
                <span class="block px-4 py-3 border-b border-gray-100 text-gray-300"><span>{{ $pref['name'] }}</span></span>
            @endif
        @endforeach
    </div>
</div>
