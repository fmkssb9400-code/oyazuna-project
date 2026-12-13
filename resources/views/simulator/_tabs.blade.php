<nav class="flex border-b-2 border-gray-200 mb-6" aria-label="シミュレーションの種類">
    @foreach(['simulator.wall-inspection' => '外壁調査', 'simulator.window-cleaning' => '窓ガラス清掃'] as $route => $label)
        <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif
           class="flex-1 md:flex-none text-center px-4 md:px-8 py-3 font-bold border-b-4 -mb-0.5 {{ request()->routeIs($route) ? 'border-orange-600 text-orange-700' : 'border-transparent text-gray-500 hover:text-gray-900' }}">{{ $label }}</a>
    @endforeach
</nav>
