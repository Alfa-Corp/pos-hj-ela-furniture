<template>
    <Head>
        <title>Lupa Password - Hj Ela Furniture</title>
    </Head>

    <div class="auth-form-wrapper">
        <div class="auth-form-title">
            <h5>Reset Password</h5>
            <p>Masukkan email Anda untuk menerima link reset password</p>
        </div>

        <div v-if="session.status" class="alert alert-success mb-3" role="alert">
            {{ session.status }}
        </div>

        <form @submit.prevent="submit" novalidate>
            <div class="mb-4">
                <label class="form-label">Email</label>
                <div class="input-with-icon">
                    <span class="input-icon">
                        <i class="fa fa-envelope"></i>
                    </span>
                    <input
                        v-model="form.email"
                        :class="{ 'is-invalid': errors.email }"
                        type="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        autocomplete="email"
                    />
                </div>
                <div v-if="errors.email" class="invalid-feedback d-block mt-1">
                    {{ errors.email }}
                </div>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit" :disabled="loading">
                <span v-if="loading">
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                    Mengirim...
                </span>
                <span v-else>
                    <i class="fa fa-paper-plane me-2"></i>
                    Kirim Link Reset
                </span>
            </button>
        </form>

        <div class="auth-form-links mt-3 text-center">
            <Link href="/login" class="auth-link">
                <i class="fa fa-arrow-left me-1"></i> Kembali ke Login
            </Link>
        </div>
    </div>
</template>

<script>
import LayoutAuth from "../../Layouts/Auth.vue";
import { reactive, ref } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Head, Link } from "@inertiajs/inertia-vue3";

export default {
    layout: LayoutAuth,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        session: Object,
    },

    setup() {
        const form = reactive({ email: "" });
        const loading = ref(false);

        const submit = () => {
            loading.value = true;
            Inertia.post(
                "/forgot-password",
                {
                    email: form.email,
                },
                {
                    onFinish: () => {
                        loading.value = false;
                    },
                },
            );
        };

        return { form, loading, submit };
    },
};
</script>

<style></style>
