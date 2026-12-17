@vite('src/style/footer.scss','css')

@data('footerList')

<footer class="xblog-footer">
    <div class="container footer-content">
        <ul class="">
            @foreach ($footerList as $footerItem)
                <li class="">
                    @if (isset($footerItem['link']))
                        <a href="{{ $footerItem['link'] }}" target="_blank" rel="noopener noreferrer">{!! $footerItem['name'] !!}</a>
                    @else
                        {!! $footerItem['name'] !!}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</footer>