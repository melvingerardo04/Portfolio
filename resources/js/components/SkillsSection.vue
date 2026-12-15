<script setup>
import AppIcon from './AppIcon.vue';

defineProps({ skills: { type: Array, required: true } });

const icons = {
    Backend: 'server',
    Frontend: 'layout',
    Database: 'database',
    'DevOps & Tools': 'wrench',
};
</script>

<template>
    <section id="skills" class="section">
        <div class="container">
            <div class="section__head" v-reveal>
                <span class="eyebrow">Toolbox</span>
                <h2 class="section__title">Skills &amp; technologies</h2>
                <p class="section__lead">The stack I reach for day to day, taken from the projects above.</p>
            </div>

            <div class="skills-grid">
                <div v-for="(group, i) in skills" :key="group.category" v-reveal="i * 90" class="card skill-card">
                    <div class="skill-card__icon"><AppIcon :name="icons[group.category] ?? 'wrench'" :size="20" /></div>
                    <h3>{{ group.category }}</h3>
                    <ul class="tags">
                        <li v-for="item in group.items" :key="item" class="tag tag--lg">{{ item }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>
