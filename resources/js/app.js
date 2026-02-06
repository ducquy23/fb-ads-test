import './bootstrap';

import { createApp } from 'vue';
import FacebookAdsTool from './components/FacebookAdsTool.vue';

const el = document.getElementById('facebook-app');

if (el) {
    createApp(FacebookAdsTool, {
        adAccounts: window.__AD_ACCOUNTS__ ?? null,
        error: window.__FB_ERROR__ ?? null,
        routes: window.__ROUTES__ ?? {},
    }).mount(el);
}

