<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    profile: { type: Object, required: true },
    stats: { type: Object, required: true },
});
</script>

<template>
    <section id="top" class="hero">
        <div class="hero__bg" aria-hidden="true"></div>
        <div class="container hero__inner">
            <div class="hero__text">
                <span v-if="profile.open_to_work" v-reveal class="badge badge--success">
                    <span class="pulse"></span> Open to new opportunities
                </span>

                <h1 v-reveal="80" class="hero__title">
                    Hi, I'm <span class="text-accent">{{ profile.name?.split(' ')[0] }}</span>.<br>
                    {{ profile.headline }}.
                </h1>

                <p v-reveal="160" class="hero__tagline">{{ profile.tagline }}</p>

                <div v-reveal="240" class="hero__actions">
                    <a href="#projects" class="btn btn--primary">
                        View my work <AppIcon name="arrowRight" :size="16" />
                    </a>
                    <a v-if="profile.github_url" :href="profile.github_url" target="_blank" rel="noopener" class="btn btn--ghost">
                        <AppIcon name="github" :size="16" /> GitHub
                    </a>
                    <a v-if="profile.linkedin_url" :href="profile.linkedin_url" target="_blank" rel="noopener" class="btn btn--ghost">
                        <AppIcon name="linkedin" :size="16" /> LinkedIn
                    </a>
                </div>

                <dl v-reveal="320" class="hero__stats">
                    <div><dt>{{ stats.projects }}</dt><dd>Projects shipped</dd></div>
                    <div><dt>{{ stats.technologies }}+</dt><dd>Technologies used</dd></div>
                    <div v-if="Number.isFinite(stats.since)"><dt>{{ stats.since }}</dt><dd>Building since</dd></div>
                </dl>
            </div>

            <div v-reveal="200" class="hero__visual">
                <div class="avatar-card">
                    <img :src="profile.avatar_url" :alt="profile.name" class="avatar-card__img">
                    <div class="avatar-card__meta">
                        <strong>{{ profile.name }}</strong>
                        <span v-if="profile.location"><AppIcon name="mapPin" :size="14" /> {{ profile.location }}</span>
                    </div>
                </div>
                <div class="code-card" aria-hidden="true">
                    <div class="code-card__dots"><i></i><i></i><i></i></div>
<pre><span class="c-k">Route</span>::<span class="c-f">get</span>(<span class="c-s">'/api/portfolio'</span>, ...);
<span class="c-k">&lt;template&gt;</span> &lt;<span class="c-f">ProjectCard</span> /&gt; <span class="c-k">&lt;/template&gt;</span>
<span class="c-c">$</span> docker compose up -d <span class="c-s">✔</span></pre>
                </div>
            </div>
        </div>

        <a href="#about" class="hero__scroll" aria-label="Scroll to about">
            <AppIcon name="arrowDown" :size="18" />
        </a>
    </section>
</template>
