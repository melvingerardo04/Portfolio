// Static entry (Vercel): same Vue app, data bundled from resources/data/portfolio.json.
import { createApp } from 'vue';
import '../css/app.css';
import App from './App.vue';
import reveal from './directives/reveal';
import data from '../data/portfolio.json';

const portfolio = {
    ...data,
    projects: data.projects.map((p, i) => ({ id: i + 1, ...p }))
        .sort((a, b) => Number(b.featured) - Number(a.featured)),
    experiences: data.experiences.map((e, i) => ({ id: i + 1, ...e })),
};

createApp(App, { portfolio }).directive('reveal', reveal).mount('#app');
