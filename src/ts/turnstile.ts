export function turnstile(fun?: (token: string)=> void) {
    window.turnstile.render('#widget-container', {
        sitekey: '0x4AAAAAAFpIeGNORELpgYcb',
        size: 'flexible',
        callback: (token: string) => {
            fun && fun(token);
            // console.log('Challenge Success:', token);
        },
        'error-callback': function (errorCode) {
            console.log('Challenge Error:', errorCode);
        },
        'expired-callback': function () {
            console.log('Token expired');
        },
        'timeout-callback': function () {
            console.log('Challenge timed out');
        }
    });
}