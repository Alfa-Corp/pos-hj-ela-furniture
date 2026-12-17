<template>
    <header class="pos-header">
        <!-- Left: Hamburger toggle -->
        <div class="header-left">
            <button
                v-if="showToggle"
                class="sidebar-toggle-btn"
                type="button"
                @click="$emit('toggle-sidebar')"
                aria-label="Toggle sidebar"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    fill="currentColor"
                    viewBox="0 0 16 16"
                >
                    <path
                        fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"
                    />
                </svg>
            </button>
            <span class="breadcrumb-label d-none d-md-inline">Sistem Kasir</span>
        </div>

        <!-- Right: User dropdown -->
        <div class="header-right">
            <div class="user-dropdown-wrapper" ref="dropdownRef">
                <!-- Trigger -->
                <button
                    class="user-trigger"
                    :class="{ 'user-trigger--open': open }"
                    type="button"
                    @click="toggle"
                >
                    <img
                        :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(userName)}&background=2181ad&color=ffffff&size=80&bold=true`"
                        class="user-trigger-avatar"
                        :alt="userName"
                    />
                    <span class="user-trigger-name d-none d-sm-inline">{{ userName }}</span>
                    <svg
                        class="user-trigger-chevron"
                        :class="{ rotated: open }"
                        xmlns="http://www.w3.org/2000/svg"
                        width="13"
                        height="13"
                        fill="currentColor"
                        viewBox="0 0 16 16"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"
                        />
                    </svg>
                </button>

                <!-- Dropdown panel -->
                <transition name="dropdown-fade">
                    <div v-if="open" class="user-dropdown-panel">
                        <!-- User info -->
                        <div class="udp-user">
                            <img
                                :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(userName)}&background=2181ad&color=ffffff&size=80&bold=true`"
                                class="udp-avatar"
                                :alt="userName"
                            />
                            <div class="udp-info">
                                <span class="udp-name">{{ userName }}</span>
                                <span class="udp-role">Administrator</span>
                            </div>
                        </div>

                        <div class="udp-divider"></div>

                        <!-- Logout -->
                        <Link
                            href="/logout"
                            method="POST"
                            as="button"
                            class="udp-item udp-item--danger"
                            @click="open = false"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="15"
                                height="15"
                                fill="currentColor"
                                viewBox="0 0 16 16"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"
                                />
                                <path
                                    fill-rule="evenodd"
                                    d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"
                                />
                            </svg>
                            Logout
                        </Link>
                    </div>
                </transition>
            </div>
        </div>
    </header>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue3";

export default {
    components: { Link },

    emits: ["toggle-sidebar"],

    props: {
        showToggle: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return { open: false };
    },

    computed: {
        userName() {
            return this.$page.props.auth?.user?.name ?? "User";
        },
    },

    mounted() {
        this._onOutsideClick = (e) => {
            if (this.$refs.dropdownRef && !this.$refs.dropdownRef.contains(e.target)) {
                this.open = false;
            }
        };
        document.addEventListener("click", this._onOutsideClick);
    },

    beforeUnmount() {
        document.removeEventListener("click", this._onOutsideClick);
    },

    methods: {
        toggle() {
            this.open = !this.open;
        },
    },
};
</script>

<style></style>
