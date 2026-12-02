const pwaScript = document.currentScript;
const serviceWorkerUrl = pwaScript && pwaScript.dataset.serviceWorker;

if ('serviceWorker' in navigator && serviceWorkerUrl) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register(serviceWorkerUrl).catch((error) => {
            console.error('PWA service worker registration failed.', error);
        });
    });
}
