@vite('src/style/init.scss','css')
@vite('src/style/edit.scss','css')
@vite('https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit','js-url')
@vite('src/ts/edit.ts','js')

@component('components.header')@endcomponent

<main class="container">
    <div class="edit">
        <div class="">
            {{ $state }}: 
            <span class="doc-title" id="doc-title">{{ $data['params']['docid'] }}</span>
        </div>
        <textarea form="edit-form" name="content" id="" cols="30" rows="10" class="edit-textarea" style="resize: none;">{{ $content }}</textarea>
        <form class="edit-form" id="edit-form">
            <div class="cf-turnstile" id="widget-container"></div>
            <button class="btn">保存</button>
        </form>
    </div>
</main>
