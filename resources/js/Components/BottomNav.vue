<template>
    <!-- Only rendered on mobile via CSS, hidden on tablet+ -->
    <nav class="mobile-bottom-nav">
        <!-- Home -->
        <Link
            href="/apps/dashboard"
            class="bottom-nav-btn"
            :class="{ 'bottom-nav-btn--active': $page.url.startsWith('/apps/dashboard') }"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/>
            </svg>
            <span>Home</span>
        </Link>

        <!-- Menu -->
        <button
            class="bottom-nav-btn"
            :class="{ 'bottom-nav-btn--active': menuOpen }"
            @click="$emit('open-menu')"
            type="button"
        >
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
            </svg>
            <span>Menu</span>
        </button>
    </nav>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue3";

export default {
    components: { Link },

    props: {
        menuOpen: {
            type: Boolean,
            default: false,
        },
    },

    emits: ["open-menu"],
};
</script>

<style></style>
