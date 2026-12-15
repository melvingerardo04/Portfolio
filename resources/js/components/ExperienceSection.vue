<script setup>
import AppIcon from './AppIcon.vue';

defineProps({ experiences: { type: Array, required: true } });

const fmt = (d) => (d ? new Date(d).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) : 'Present');

function duration(start, end) {
    const s = new Date(start);
    const e = end ? new Date(end) : new Date();
    const months = Math.max(1, (e.getFullYear() - s.getFullYear()) * 12 + e.getMonth() - s.getMonth() + 1);
    const y = Math.floor(months / 12);
    const m = months % 12;
    return [y && `${y} yr${y > 1 ? 's' : ''}`, m && `${m} mo${m > 1 ? 's' : ''}`].filter(Boolean).join(' ');
}
</script>

<template>
    <section id="experience" class="section section--tinted">
        <div class="container container--narrow">
            <div class="section__head" v-reveal>
                <span class="eyebrow">Journey</span>
                <h2 class="section__title">Experience &amp; education</h2>
            </div>

            <ol class="timeline">
                <li v-for="(item, i) in experiences" :key="item.id" v-reveal="i * 100" class="timeline__item">
                    <span class="timeline__dot" :class="`timeline__dot--${item.type}`">
                        <AppIcon :name="item.type === 'education' ? 'graduation' : 'briefcase'" :size="16" />
                    </span>
                    <div class="card timeline__card">
                        <div class="timeline__top">
                            <div>
                                <h3>{{ item.role }}</h3>
                                <p class="timeline__org">
                                    {{ item.organization }}<template v-if="item.location"> · {{ item.location }}</template>
                                </p>
                            </div>
                            <div class="timeline__date">
                                <span>{{ fmt(item.start_date) }} to {{ fmt(item.end_date) }}</span>
                                <small>{{ duration(item.start_date, item.end_date) }}</small>
                            </div>
                        </div>
                        <p v-if="item.description" class="timeline__desc">{{ item.description }}</p>
                        <ul v-if="item.highlights?.length" class="timeline__list">
                            <li v-for="h in item.highlights" :key="h">{{ h }}</li>
                        </ul>
                    </div>
                </li>
            </ol>
        </div>
    </section>
</template>
