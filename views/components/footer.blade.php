<footer>
    <ul class="container" style="padding: 0">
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
</footer>