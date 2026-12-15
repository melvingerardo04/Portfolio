<script setup>
import { computed, ref } from 'vue';
import ProjectCard from './ProjectCard.vue';

const props = defineProps({ projects: { type: Array, required: true } });

const filter = ref('All');

// Top technologies (by frequency) become filter chips.
const filters = computed(() => {
    const counts = {};
    props.projects.flatMap((p) => p.tech ?? []).forEach((t) => { counts[t] = (counts[t] ?? 0) + 1; });
    const top = Object.entries(counts)
        .filter(([, c]) => c > 1)
        .sort((a, b) => b[1] - a[1])
        .map(([t]) => t)
        .slice(0, 6);
    return ['All', ...top];
});

const visible = computed(() =>
    filter.value === 'All' ? props.projects : props.projects.filter((p) => p.tech?.includes(filter.value)),
);
</script>

<template>
    <section id="projects" class="section section--tinted">
        <div class="container">
            <div class="section__head section__head--row" v-reveal>
                <div>
                    <span class="eyebrow">Selected work</span>
                    <h2 class="section__title">Projects</h2>
                    <p class="section__lead">A mix of production systems, client sites and side projects, all on GitHub.</p>
                </div>
                <div class="chips" role="tablist" aria-label="Filter projects by technology">
                    <button
                        v-for="f in filters"
                        :key="f"
                        class="chip"
                        :class="{ 'chip--active': filter === f }"
                        role="tab"
                        :aria-selected="filter === f"
                        @click="filter = f"
                    >{{ f }}</button>
                </div>
            </div>

            <TransitionGroup name="grid" tag="div" class="projects-grid">
                <ProjectCard v-for="project in visible" :key="project.id" :project="project" />
            </TransitionGroup>
        </div>
    </section>
</template>
