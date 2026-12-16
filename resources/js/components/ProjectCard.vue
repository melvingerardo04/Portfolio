<script setup>
import AppIcon from './AppIcon.vue';

defineProps({ project: { type: Object, required: true } });
</script>

<template>
    <article class="card project" :class="{ 'project--featured': project.featured }">
        <header class="project__head">
            <div class="project__meta">
                <span v-if="project.featured" class="badge badge--accent"><AppIcon name="star" :size="12" /> Featured</span>
                <span class="project__year">{{ project.year }}</span>
            </div>
            <div class="project__links">
                <a v-if="project.repo_url" :href="project.repo_url" target="_blank" rel="noopener" :aria-label="`${project.title} source code`" title="Source code">
                    <AppIcon name="github" />
                </a>
                <a v-if="project.live_url" :href="project.live_url" target="_blank" rel="noopener" :aria-label="`${project.title} live demo`" title="Live demo">
                    <AppIcon name="external" />
                </a>
            </div>
        </header>

        <h3 class="project__title">
            <a :href="project.live_url || project.repo_url" target="_blank" rel="noopener">{{ project.title }}</a>
        </h3>
        <p class="project__desc">{{ project.description }}</p>

        <ul v-if="project.highlights?.length" class="project__highlights">
            <li v-for="h in project.highlights" :key="h"><AppIcon name="check" :size="14" /> {{ h }}</li>
        </ul>

        <footer class="project__footer">
            <ul class="tags">
                <li v-for="t in project.tech" :key="t" class="tag">{{ t }}</li>
            </ul>
            <div v-if="project.live_url || project.repo_url" class="project__actions">
                <a
                    v-if="project.live_url"
                    :href="project.live_url"
                    target="_blank"
                    rel="noopener"
                    class="btn btn--primary btn--sm"
                >
                    <AppIcon name="external" :size="14" /> Live Demo
                </a>
                <a
                    v-if="project.repo_url"
                    :href="project.repo_url"
                    target="_blank"
                    rel="noopener"
                    class="btn btn--ghost btn--sm"
                >
                    <AppIcon name="github" :size="14" /> Source Code
                </a>
            </div>
        </footer>
    </article>
</template>
