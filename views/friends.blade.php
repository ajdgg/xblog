@vite('src/style/init.scss','css')
@vite('src/style/friends.scss','css')
@title('小杰和珩屿的朋友们')
@data('linkList')
@component('components.header')@endcomponent
<main style="margin-top: 2rem">
    <div class="container">
        <div class="friends-list">
            @foreach ($linkList as $item)
                <div class="friends-item">
                    <a href="{{ $item['href'] ?? '' }}">
                        <div class="link-curtain"></div>
                        <div class="friends-item-icon">
                            <img src="{{ $item['icon'] }}" alt="{{ $item['name'] }}-icon" >
                        </div>
                        <div class="friends-item-info">
                            <div class="friends-item-name">{{ $item['name'] }}</div>
                            <div class="friends-item-desc">{{ $item['desc'] }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</main>

@component('components.footer')@endcomponent
