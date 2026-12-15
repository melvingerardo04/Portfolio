<script setup>
import { computed } from 'vue';
import NavBar from './components/NavBar.vue';
import HeroSection from './components/HeroSection.vue';
import AboutSection from './components/AboutSection.vue';
import ProjectsSection from './components/ProjectsSection.vue';
import SkillsSection from './components/SkillsSection.vue';
import ExperienceSection from './components/ExperienceSection.vue';
import SiteFooter from './components/SiteFooter.vue';

const props = defineProps({
    portfolio: { type: Object, required: true },
});

const profile = computed(() => props.portfolio.profile ?? {});
const projects = computed(() => props.portfolio.projects ?? []);
const skills = computed(() => props.portfolio.skills ?? []);
const experiences = computed(() => props.portfolio.experiences ?? []);

const stats = computed(() => ({
    projects: projects.value.length,
    technologies: new Set(projects.value.flatMap((p) => p.tech ?? [])).size,
    since: Math.min(...projects.value.map((p) => p.year).filter(Boolean)),
}));
</script>

<template>
    <NavBar :name="profile.name" />
    <main>
        <HeroSection :profile="profile" :stats="stats" />
        <AboutSection :profile="profile" />
        <ProjectsSection :projects="projects" />
        <SkillsSection :skills="skills" />
        <ExperienceSection :experiences="experiences" />
    </main>
    <SiteFooter :profile="profile" />
</template>
