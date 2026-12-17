type Theme = 'light' | 'dark' | 'system';

const theme: Theme[] = ['light', 'dark', 'system'];

const svg = document.querySelectorAll('.theme-btn svg');

// 监听系统主题变化
const updateSystemTheme = (e: MediaQueryListEvent) => {
    document.documentElement.dataset.theme = e.matches ? 'dark' : 'light';
}

localStorage.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', updateSystemTheme);


document.querySelector('.theme-btn')?.addEventListener('click', (e) => {
    const a = handleBeforeChange();
    a.then(() => {
        const dq = (e.target as HTMLElement).closest('svg')?.getAttribute('name') as Theme;

        const xIndex = theme.indexOf(dq) === 2 ? 0 : theme.indexOf(dq) + 1;

        document.documentElement.dataset.vtheme = theme[xIndex];

        localStorage.theme = theme[xIndex];

        if (theme[xIndex] === 'system') {
            document.documentElement.dataset.theme = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', updateSystemTheme);
        } else {
            document.documentElement.dataset.theme = theme[xIndex];
            window.matchMedia('(prefers-color-scheme: dark)').removeEventListener('change', updateSystemTheme);
        }

        svg[xIndex].classList.add('lg');
    })

})


const handleBeforeChange = () => {
    return new Promise(resolve => {
        if (!document.startViewTransition) {
            resolve(true)
        }
        const switchEl = document.querySelector('.theme-btn') as HTMLElement
        const rect = switchEl.getBoundingClientRect()
        const x = rect.left + rect.width / 2
        const y = rect.top + rect.height / 2
        const radius = Math.hypot(
            Math.max(x, innerWidth - x),
            Math.max(y, innerHeight - y)
        )
        const transition = document.startViewTransition(() => {
            resolve(true)
        })
        console.log(x, y, radius)
        transition.ready.then(() => {
            document.documentElement.animate(
                [
                    { clipPath: `circle(0px at ${x}px ${y}px)` },
                    { clipPath: `circle(${radius}px at ${x}px ${y}px)` }
                ],
                {
                    duration: 400,
                    easing: 'ease-in',
                    pseudoElement: '::view-transition-new(root)'
                }
            )
        })
    })
}

const toggleNavbarButton = document.querySelector('.toggle-navbar-button');
toggleNavbarButton?.addEventListener('click', () => {
    const sidebarBody = document.querySelector('.toggle-navbar');
    toggleNavbarButton?.classList.toggle("active");
    sidebarBody?.classList.toggle("active");
    document.body.classList.toggle("active");
});
