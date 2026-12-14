@vite('src/style/init.scss','css')
@title('阿瓦，小杰没找到您要的页面呢qwq')

<div style="margin: auto; text-align: center;">
    <div style="font-size: 2rem; margin: .5rem 0;">no page</div>
    <a href="/">返回首页</a> | <a href="/edit/{{ $id }}" class="">新建《{{ $id }}》</a>
</div>