import { createApp } from 'vue';
import App from './App.vue';
import reveal from './directives/reveal';

async function loadPortfolio() {
    if (window.__PORTFOLIO__) return window.__PORTFOLIO__;
    const res = await fetch('/api/portfolio', { headers: { Accept: 'application/json' } });
    return res.json();
}

loadPortfolio().then((portfolio) => {
    createApp(App, { portfolio })
        .directive('reveal', reveal)
        .mount('#app');
});
