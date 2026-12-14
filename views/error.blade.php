@vite('src/style/init.scss','css')
@title(("阿瓦报错了呢-".($error ?? '404')))

<div style="margin: auto; text-align: center;">
    <div style="font-size: 2rem; margin: .5rem 0;">{{ $error ?? 'error' }}</div>
</div>