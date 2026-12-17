@vite('src/style/init.scss','css')
@title($doc['data']['title'])
@component('components.header')@endcomponent

<main class="">
    <div class="container">
        <h1 class="">{{ $doc['data']['title'] }}</h1>
        {!! $doc['data']['content'] !!}
    </div>
</main>

@component('components.footer')@endcomponent