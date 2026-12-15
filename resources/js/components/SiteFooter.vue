<script setup>
import AppIcon from './AppIcon.vue';

defineProps({ profile: { type: Object, required: true } });

const year = new Date().getFullYear();
</script>

<template>
    <footer id="contact" class="footer">
        <div class="container">
            <div class="cta card" v-reveal>
                <div>
                    <span class="eyebrow">Get in touch</span>
                    <h2 class="cta__title">Let's build something together.</h2>
                    <p class="cta__text">Have a project in mind or an opportunity to share? My inbox is always open.</p>
                </div>
                <div class="cta__actions">
                    <a v-if="profile.email" :href="`mailto:${profile.email}`" class="btn btn--primary">
                        <AppIcon name="mail" :size="16" /> {{ profile.email }}
                    </a>
                    <a v-if="profile.github_url" :href="profile.github_url" target="_blank" rel="noopener" class="btn" :class="profile.email ? 'btn--ghost' : 'btn--primary'">
                        <AppIcon name="github" :size="16" /> Find me on GitHub
                    </a>
                    <a v-if="profile.linkedin_url" :href="profile.linkedin_url" target="_blank" rel="noopener" class="btn btn--ghost">
                        <AppIcon name="linkedin" :size="16" /> LinkedIn
                    </a>
                </div>
            </div>

            <div class="footer__bottom">
                <span>© {{ year }} {{ profile.name }}</span>
                <span>Built with Laravel, Vue.js, MySQL &amp; Docker</span>
            </div>
        </div>
    </footer>
</template>
