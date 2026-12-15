<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({ name: String });

const links = [
    { id: 'about', label: 'About' },
    { id: 'projects', label: 'Projects' },
    { id: 'skills', label: 'Skills' },
    { id: 'experience', label: 'Experience' },
];

const scrolled = ref(false);
const open = ref(false);
const active = ref('');

const initials = computed(() =>
    (props.name ?? '').split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase(),
);

let observer;
const onScroll = () => { scrolled.value = window.scrollY > 12; };

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    observer = new IntersectionObserver((entries) => {
        entries.forEach((e) => { if (e.isIntersecting) active.value = e.target.id; });
    }, { rootMargin: '-45% 0px -50% 0px' });
    links.forEach((l) => {
        const el = document.getElementById(l.id);
        if (el) observer.observe(el);
    });
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', onScroll);
    observer?.disconnect();
});
</script>

<template>
    <header class="nav" :class="{ 'nav--scrolled': scrolled }">
        <div class="container nav__inner">
            <a href="#top" class="nav__brand" @click="open = false">
                <span class="nav__logo">{{ initials }}</span>
                <span class="nav__name">{{ name }}</span>
            </a>

            <nav class="nav__links" :class="{ 'nav__links--open': open }">
                <a
                    v-for="link in links"
                    :key="link.id"
                    :href="`#${link.id}`"
                    :class="{ active: active === link.id }"
                    @click="open = false"
                >{{ link.label }}</a>
                <a href="#contact" class="btn btn--primary btn--sm" @click="open = false">Contact</a>
            </nav>

            <button class="nav__toggle" :aria-expanded="open" aria-label="Toggle menu" @click="open = !open">
                <AppIcon :name="open ? 'close' : 'menu'" :size="22" />
            </button>
        </div>
    </header>
</template>
