<template>
    <div class="pos-layout" :class="{ 'sidebar-open': sidebarOpen }">
        <!-- ① Tablet sidebar backdrop -->
        <transition name="fade">
            <div
                v-if="sidebarOpen && !isMobile"
                class="sidebar-backdrop"
                @click="toggleSidebar"
            ></div>
        </transition>

        <!-- ② Mobile bottom-sheet backdrop -->
        <transition name="fade">
            <div
                v-if="mobileMenuOpen"
                class="sidebar-backdrop mobile-sheet-backdrop"
                @click="closeMobileMenu"
            ></div>
        </transition>

        <!-- Sidebar — only on tablet / desktop -->
        <aside v-if="!isMobile" class="pos-sidebar">
            <div class="sidebar-brand">
                <img
                    src="/images/cash-machine.png"
                    class="sidebar-brand-logo"
                    width="34"
                    height="34"
                    alt="Logo"
                />
                <span class="sidebar-brand-text">Sistem Kasir</span>
            </div>
            <div class="sidebar-nav-wrapper">
                <Sidebar />
            </div>
        </aside>

        <!-- Main area -->
        <div class="pos-main">
            <Header @toggle-sidebar="toggleSidebar" :show-toggle="!isMobile" />

            <main class="pos-content">
                <slot />
            </main>

            <footer class="pos-footer">
                <span>
                    <strong>Sistem Kasir Hj Ela Furniture</strong>
                    &copy; {{ currentYear }} &mdash; Hj Ela Furniture
                </span>
            </footer>
        </div>

        <!-- ③ Mobile bottom nav (Home | Menu) -->
        <BottomNav :menu-open="mobileMenuOpen" @open-menu="openMobileMenu" />

        <!-- ④ Mobile bottom sheet (full nav) -->
        <transition name="slide-up">
            <div v-if="mobileMenuOpen" class="mobile-menu-sheet">
                <!-- Drag handle -->
                <div class="mobile-sheet-handle">
                    <span class="mobile-sheet-handle-bar"></span>
                </div>
                <!-- Sheet header -->
                <div class="mobile-sheet-header">
                    <div class="mobile-sheet-brand">
                        <img src="/images/cash-machine.png" width="26" height="26" alt="Logo" />
                        <span>Sistem Kasir</span>
                    </div>
                    <button class="mobile-sheet-close" @click="closeMobileMenu" type="button">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="18"
                            height="18"
                            fill="currentColor"
                            viewBox="0 0 16 16"
                        >
                            <path
                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708z"
                            />
                        </svg>
                    </button>
                </div>
                <!-- Navigation list -->
                <div class="mobile-sheet-body">
                    <Sidebar />
                </div>
            </div>
        </transition>
    </div>
</template>

<script>
import Header from "../Components/Header.vue";
import Sidebar from "../Components/Sidebar.vue";
import BottomNav from "../Components/BottomNav.vue";

export default {
    components: { Header, Sidebar, BottomNav },

    data() {
        return {
            sidebarOpen: window.innerWidth >= 992,
            mobileMenuOpen: false,
            isMobile: window.innerWidth < 768,
        };
    },

    computed: {
        currentYear() {
            return new Date().getFullYear();
        },
    },

    watch: {
        // Close mobile sheet & tablet sidebar on page navigation
        "$page.url"() {
            this.mobileMenuOpen = false;
            if (window.innerWidth < 992) {
                this.sidebarOpen = false;
            }
        },
    },

    mounted() {
        this._resizeHandler = () => {
            const w = window.innerWidth;
            this.isMobile = w < 768;
            this.sidebarOpen = w >= 992;
            if (this.isMobile) this.mobileMenuOpen = false;
        };
        window.addEventListener("resize", this._resizeHandler);
    },

    beforeUnmount() {
        window.removeEventListener("resize", this._resizeHandler);
    },

    methods: {
        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
        },
        openMobileMenu() {
            this.mobileMenuOpen = true;
        },
        closeMobileMenu() {
            this.mobileMenuOpen = false;
        },
    },
};
</script>

<style></style>
