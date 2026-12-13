import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

if (import.meta.env.VITE_REVERB_ENABLED === 'true') {
    const key = import.meta.env.VITE_REVERB_APP_KEY;
    const host = import.meta.env.VITE_REVERB_HOST;
    const port = Number(import.meta.env.VITE_REVERB_PORT);
    const scheme = import.meta.env.VITE_REVERB_SCHEME;

    if (!key || !host || !Number.isInteger(port) || port < 1 || port > 65535 || !['http', 'https'].includes(scheme)) {
        throw new Error('Invalid Bazar Reverb client configuration');
    }

    window.Pusher = Pusher;
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: host,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: scheme === 'https' ? ['wss'] : ['ws'],
    });
}
