import _ from 'lodash';
window._ = _;



import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
window.Pusher = Pusher;

window.initEcho = function initEcho() {
	if (window.Echo) return;
	const key = document.querySelector('meta[name="pusher-key"]')?.content || import.meta.env.VITE_PUSHER_APP_KEY;
	const cluster = document.querySelector('meta[name="pusher-cluster"]')?.content || import.meta.env.VITE_PUSHER_APP_CLUSTER;
	if (!key) return;
	window.Echo = new Echo({
		broadcaster: 'pusher',
		key,
		cluster,
		forceTLS: true,
	});
};
