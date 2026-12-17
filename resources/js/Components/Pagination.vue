<template>
    <nav aria-label="Page navigation" v-if="links && links.length > 3">
        <ul :class="`pagination pagination-modern justify-content-${align} mb-0 flex-wrap gap-1`">
            <li
                v-for="(link, index) in links"
                :key="index"
                :class="[
                    'page-item',
                    link.url === null ? 'disabled' : '',
                    link.active ? 'active' : '',
                ]"
            >
                <Link
                    class="page-link"
                    :href="link.url === null ? '#' : link.url"
                    v-html="link.label"
                    :aria-disabled="link.url === null ? 'true' : 'false'"
                ></Link>
            </li>
        </ul>
    </nav>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue3";

export default {
    components: {
        Link,
    },

    props: {
        links: {
            type: Array,
            default: () => [],
        },
        align: {
            type: String,
            default: "start",
        },
    },
};
</script>

<style></style>
