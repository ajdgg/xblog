import { turnstile } from './turnstile';

(()=>{
    turnstile();

    const editForm = document.querySelector('#edit-form') as HTMLFormElement;
    // const editTextarea = document.querySelector('.edit-textarea') as HTMLTextAreaElement;
    const editTitle = document.querySelector('#doc-title') as HTMLElement;

    editForm.addEventListener('submit', (e) => {
        e.preventDefault();

        if (editTitle.innerText === '') {
            return;
        }
        
        const formdata = new FormData(editForm);
        formdata.append('title', editTitle.innerText);
        console.log(formdata.forEach((item) => console.log(item)));

        fetch('/api/article/setArticle', {
            method: 'POST',
            body: formdata
        }).then((res) => {
            console.log(res);
        });
    })
})();