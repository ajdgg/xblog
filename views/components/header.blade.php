@vite('src/style/header.scss','css')
@vite('src/ts/theme.ts','js')
@data('headerList')
<header class="header">
    <nav class="header-nav container">
        <div class="header-icon">
            <a href="/"><img src="/favicon.ico" alt=""></a>
        </div>
        <div class="toggle-navbar">
            <div class="herder-link">
                @foreach ($headerList as $link)
                    <a href="{{ $link['href'] }}">{{ $link['name'] }}</a>
                @endforeach
                <div class="theme-btn">
                    @component('components.theme')@endcomponent
                </div>
            </div>
        </div>
        <div class="toggle-navbar-button">
            <span class="toggle-navbar-button-icon"></span>
        </div>
    </nav>
</header>