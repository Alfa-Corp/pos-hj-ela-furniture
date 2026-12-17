<template>
    <Head>
        <title>Update Password - Hj Ela Furniture</title>
    </Head>

    <div class="auth-form-wrapper">
        <div class="auth-form-title">
            <h5>Buat Password Baru</h5>
            <p>Masukkan password baru Anda di bawah ini</p>
        </div>

        <div v-if="session.status" class="alert alert-success mb-3" role="alert">
            {{ session.status }}
        </div>

        <form @submit.prevent="submit" novalidate>
            <!-- Email -->
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-with-icon">
                    <span class="input-icon">
                        <i class="fa fa-envelope"></i>
                    </span>
                    <input
                        class="form-control"
                        :class="{ 'is-invalid': errors.email }"
                        type="email"
                        v-model="form.email"
                        placeholder="nama@email.com"
                        autocomplete="email"
                    />
                </div>
                <div v-if="errors.email" class="invalid-feedback d-block mt-1">
                    {{ errors.email }}
                </div>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <div class="input-with-icon">
                    <span class="input-icon">
                        <i class="fa fa-lock"></i>
                    </span>
                    <input
                        class="form-control"
                        :class="{ 'is-invalid': errors.password }"
                        :type="showPassword ? 'text' : 'password'"
                        v-model="form.password"
                        placeholder="••••••••"
                        autocomplete="new-password"
                    />
                    <button
                        type="button"
                        class="input-icon-right"
                        @click="showPassword = !showPassword"
                        tabindex="-1"
                    >
                        <i :class="showPassword ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                    </button>
                </div>
                <div v-if="errors.password" class="invalid-feedback d-block mt-1">
                    {{ errors.password }}
                </div>
            </div>

            <!-- Confirm Password -->
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <div class="input-with-icon">
                    <span class="input-icon">
                        <i class="fa fa-lock"></i>
                    </span>
                    <input
                        class="form-control"
                        :class="{ 'is-invalid': errors.password_confirmation }"
                        :type="showPasswordConfirm ? 'text' : 'password'"
                        v-model="form.password_confirmation"
                        placeholder="••••••••"
                        autocomplete="new-password"
                    />
                    <button
                        type="button"
                        class="input-icon-right"
                        @click="showPasswordConfirm = !showPasswordConfirm"
                        tabindex="-1"
                    >
                        <i :class="showPasswordConfirm ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                    </button>
                </div>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit" :disabled="loading">
                <span v-if="loading">
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                    Memproses...
                </span>
                <span v-else>
                    <i class="fa fa-check me-2"></i>
                    Update Password
                </span>
            </button>
        </form>
    </div>
</template>

<script>
import LayoutAuth from "../../Layouts/Auth.vue";
import { reactive, ref } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Head, Link } from "@inertiajs/inertia-vue3";

export default {
    layout: LayoutAuth,

    components: { Head, Link },

    props: {
        errors: Object,
        route: Object,
        session: Object,
    },

    setup(props) {
        const form = reactive({
            email: props.route?.query?.email ?? "",
            password: "",
            password_confirmation: "",
            token: props.route?.params?.token ?? "",
        });

        const loading = ref(false);
        const showPassword = ref(false);
        const showPasswordConfirm = ref(false);

        const submit = () => {
            loading.value = true;
            Inertia.post(
                "/reset-password",
                {
                    email: form.email,
                    password: form.password,
                    password_confirmation: form.password_confirmation,
                    token: form.token,
                },
                {
                    onFinish: () => {
                        loading.value = false;
                    },
                },
            );
        };

        return { form, loading, showPassword, showPasswordConfirm, submit };
    },
};
</script>

<style></style>
