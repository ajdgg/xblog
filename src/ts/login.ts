import { ecies } from './ecies'
import { turnstile } from './turnstile'

(function () {
    const loginForm = document.querySelector('#loginForm');
    const loginBtn = document.querySelector('.login-btn') as HTMLButtonElement;

    if (!loginForm || !loginBtn) return;

    // init
    turnstile(()=>{
        loginBtn.disabled = false;
    });


    loginForm.addEventListener('submit', async (e: Event) => {
        e.preventDefault();
        const formData = new FormData(e.target as HTMLFormElement);
        const data = Object.fromEntries(formData);

        if (!data.username || !data.password) return console.log('Please fill in all fields');

        const formdata = new FormData();
        const eciess = new ecies();
        const key = window.$awajie.publicKey ?? ''
        formdata.append('username', (await eciess.ecies(data.username.toString(), key))!);
        formdata.append('password', (await eciess.ecies(data.password.toString(), key))!);
        formdata.append('cf-turnstile-response', data['cf-turnstile-response']);

        fetch('/api/user/login', {
            method: 'POST',
            body: formdata
        }).then(res => res.json()).then(data => {
            if (data.code === 200) {
                history.go(-1);
            }
        })
    })

    const loginMessage = document.querySelector('#loginMessage');
    fetch('/api/user/verifyLogin').then(res => res.json()).then(data => {
        console.log(data);
        if(!loginMessage) return;
        loginMessage.textContent = data.data.isLogin ? '您已登录' : '您未登录';
    })
})();