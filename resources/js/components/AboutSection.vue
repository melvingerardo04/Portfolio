<script setup>
import { computed } from 'vue';

const props = defineProps({ profile: { type: Object, required: true } });

const paragraphs = computed(() => (props.profile.about ?? '').split(/\n\s*\n/).filter(Boolean));

const focus = [
    { title: 'Backend', text: 'Laravel APIs, business logic and well-structured MySQL schemas.' },
    { title: 'Frontend', text: 'Reactive, component-driven interfaces with Vue.js.' },
    { title: 'DevOps', text: 'Reproducible environments and deployments with Docker.' },
];
</script>

<template>
    <section id="about" class="section">
        <div class="container about">
            <div class="section__head" v-reveal>
                <span class="eyebrow">About me</span>
                <h2 class="section__title">Turning ideas into reliable web apps</h2>
            </div>
            <div class="about__grid">
                <div class="about__text">
                    <p v-for="(p, i) in paragraphs" :key="i" v-reveal="i * 80">{{ p }}</p>
                </div>
                <ul class="about__focus">
                    <li v-for="(f, i) in focus" :key="f.title" v-reveal="i * 100" class="card focus-card">
                        <span class="focus-card__num">0{{ i + 1 }}</span>
                        <div>
                            <h3>{{ f.title }}</h3>
                            <p>{{ f.text }}</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </section>
</template>
