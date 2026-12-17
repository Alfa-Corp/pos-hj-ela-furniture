<template>
    <div class="auth-layout">
        <!-- LEFT PANEL: Branding (desktop only) -->
        <div class="auth-left">
            <!-- Decorative blobs -->
            <div class="auth-blob auth-blob-1"></div>
            <div class="auth-blob auth-blob-2"></div>
            <div class="auth-blob auth-blob-3"></div>

            <div class="auth-left-content">
                <!-- Logo -->
                <div class="auth-left-logo">
                    <img src="/images/cash-machine.png" width="64" height="64" alt="Logo" />
                </div>

                <!-- Headline -->
                <h1 class="auth-left-title">Hj Ela Furniture</h1>
                <p class="auth-left-subtitle">Point of Sale System</p>

                <!-- Decorative separator -->
                <div class="auth-left-divider"></div>

                <!-- Feature highlights -->
                <ul class="auth-features">
                    <li>
                        <span class="auth-feature-icon">
                            <i class="fa fa-chart-line"></i>
                        </span>
                        <span>Pantau penjualan secara real-time</span>
                    </li>
                    <li>
                        <span class="auth-feature-icon">
                            <i class="fa fa-boxes"></i>
                        </span>
                        <span>Manajemen stok produk mudah</span>
                    </li>
                    <li>
                        <span class="auth-feature-icon">
                            <i class="fa fa-file-invoice-dollar"></i>
                        </span>
                        <span>Laporan keuangan lengkap</span>
                    </li>
                </ul>
            </div>

            <!-- Bottom credit -->
            <p class="auth-left-footer">&copy; {{ currentYear }} Hj Ela Furniture</p>
        </div>

        <!-- RIGHT PANEL: Form -->
        <div class="auth-right">
            <!-- Brand for tablet/mobile (hidden on desktop) -->
            <div class="auth-mobile-brand">
                <img
                    src="/images/cash-machine.png"
                    class="auth-mobile-logo"
                    width="48"
                    height="48"
                    alt="Logo"
                />
                <div>
                    <h2 class="auth-mobile-title">Hj Ela Furniture</h2>
                    <p class="auth-mobile-subtitle">Point of Sale System</p>
                </div>
            </div>

            <!-- Form card -->
            <div class="auth-card">
                <slot />
            </div>

            <!-- Footer for tablet/mobile -->
            <p class="auth-right-footer">
                &copy; {{ currentYear }} Hj Ela Furniture. All rights reserved.
            </p>
        </div>
    </div>
</template>

<script>
export default {
    computed: {
        currentYear() {
            return new Date().getFullYear();
        },
    },
};
</script>

<style></style>
