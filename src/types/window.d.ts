export { }

declare global {
    interface Window {
        $awajie: {
            [key: string]: any;
        };
    }
}
