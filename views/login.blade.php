@vite('src/style/init.scss','css')
@vite('src/style/v.scss','css')
@vite('src/ts/login.ts','js')
@vite('https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit','js-url')
@env('publicKey')

<div id="loginMessage"></div>
<form id="loginForm" action="">
    <input placeholder="username" name="username" type="text">
    <input placeholder="password" name="password" type="text">
    <div class="cf-turnstile" id="widget-container"></div>
    <button class="login-btn" type="submit" disabled="true">登录</button>
</form>