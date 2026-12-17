<template>
    <Head><title>Retur Reseller - Sistem Kasir</title></Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold">
                                    <i class="fa fa-undo"></i> RETUR RESELLER
                                </span>
                            </div>
                            <div class="card-body">
                                <!-- Form cari invoice -->
                                <form @submit.prevent="findInvoice">
                                    <div class="row mb-3">
                                        <div class="col-md-10">
                                            <label class="form-label fw-bold">Nomor Invoice</label>
                                            <input
                                                type="text"
                                                v-model="invoiceInput"
                                                class="form-control"
                                                placeholder="Masukkan nomor invoice reseller..."
                                            />
                                            <div
                                                v-if="errors.invoice"
                                                class="text-danger mt-1 small"
                                            >
                                                {{ errors.invoice }}
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold text-white">*</label>
                                            <button class="btn btn-primary w-100" type="submit">
                                                <i class="fa fa-search me-1"></i> Cari
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Hasil pencarian: transaksi ditemukan -->
                                <div v-if="transaction">
                                    <!-- Info transaksi -->
                                    <div class="alert alert-info border-0 rounded-3 mb-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <tr>
                                                        <td class="fw-bold" style="width: 140px">
                                                            Invoice
                                                        </td>
                                                        <td>: {{ transaction.invoice }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Tanggal</td>
                                                        <td>: {{ transaction.created_at }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Kasir</td>
                                                        <td>
                                                            :
                                                            {{
                                                                transaction.cashier
                                                                    ? transaction.cashier.name
                                                                    : "-"
                                                            }}
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-sm table-borderless mb-0">
                                                    <tr>
                                                        <td class="fw-bold" style="width: 140px">
                                                            Customer
                                                        </td>
                                                        <td>
                                                            :
                                                            {{
                                                                transaction.customer
                                                                    ? transaction.customer.name
                                                                    : "Tanpa Customer"
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Diskon</td>
                                                        <td>
                                                            : Rp.
                                                            {{
                                                                formatPrice(
                                                                    transaction.discount || 0,
                                                                )
                                                            }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Total Original</td>
                                                        <td>
                                                            : Rp.
                                                            {{
                                                                formatPrice(transaction.grand_total)
                                                            }}
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tabel items retur -->
                                    <div class="table-responsive mb-3">
                                        <table class="table table-bordered">
                                            <thead style="background-color: #e6e6e7">
                                                <tr>
                                                    <th
                                                        scope="col"
                                                        class="text-center"
                                                        style="width: 50px"
                                                    >
                                                        No
                                                    </th>
                                                    <th scope="col">Produk</th>
                                                    <th scope="col" class="text-center">
                                                        Qty Beli
                                                    </th>
                                                    <th scope="col" class="text-center">Tersisa</th>
                                                    <th scope="col" class="text-end">
                                                        Harga Satuan
                                                    </th>
                                                    <th
                                                        scope="col"
                                                        class="text-center"
                                                        style="width: 130px"
                                                    >
                                                        Qty Retur
                                                    </th>
                                                    <th scope="col" class="text-end">
                                                        Subtotal Retur
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr
                                                    v-for="(item, index) in returItems"
                                                    :key="item.id"
                                                    :class="{
                                                        'table-secondary': item.qty_remaining <= 0,
                                                    }"
                                                >
                                                    <td class="text-center">{{ index + 1 }}</td>
                                                    <td>{{ item.product.title }}</td>
                                                    <td class="text-center">{{ item.qty }}</td>
                                                    <td class="text-center">
                                                        <span
                                                            :class="
                                                                item.qty_remaining > 0
                                                                    ? 'text-success fw-bold'
                                                                    : 'text-danger fw-bold'
                                                            "
                                                        >
                                                            {{ item.qty_remaining }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        Rp. {{ formatPrice(item.price_per_qty) }}
                                                    </td>
                                                    <td class="text-center">
                                                        <input
                                                            type="number"
                                                            v-model.number="item.qty_retur"
                                                            class="form-control form-control-sm text-center"
                                                            :class="{
                                                                'is-invalid':
                                                                    item.qty_retur >
                                                                    item.qty_remaining,
                                                            }"
                                                            min="0"
                                                            :max="item.qty_remaining"
                                                            :disabled="item.qty_remaining <= 0"
                                                            @input="clampQty(item, $event)"
                                                            @change="clampQty(item, $event)"
                                                        />
                                                        <div class="invalid-feedback">
                                                            Maks. {{ item.qty_remaining }}
                                                        </div>
                                                        <small
                                                            v-if="item.qty_remaining > 0"
                                                            class="text-muted"
                                                            >Maks: {{ item.qty_remaining }}</small
                                                        >
                                                        <small v-else class="text-danger"
                                                            >Sudah diretur semua</small
                                                        >
                                                    </td>
                                                    <td class="text-end">
                                                        Rp.
                                                        {{
                                                            formatPrice(
                                                                item.qty_retur * item.price_per_qty,
                                                            )
                                                        }}
                                                    </td>
                                                </tr>
                                                <tr v-if="returItems.length === 0">
                                                    <td colspan="6" class="text-center text-muted">
                                                        Tidak ada item
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Grand total retur -->
                                    <div class="card border-0 shadow border-top-success mb-3">
                                        <div class="card-body">
                                            <div
                                                class="d-flex justify-content-between align-items-center"
                                            >
                                                <h5 class="fw-bold mb-0">TOTAL RETUR</h5>
                                                <h5 class="fw-bold mb-0">
                                                    Rp. {{ formatPrice(grandTotalRetur) }}
                                                </h5>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tombol aksi -->
                                    <div class="text-end">
                                        <button @click="resetForm" class="btn btn-warning me-2">
                                            <i class="fa fa-times me-1"></i> Reset
                                        </button>
                                        <button
                                            @click.prevent="confirmRetur"
                                            class="btn btn-danger"
                                            :disabled="grandTotalRetur <= 0"
                                        >
                                            <i class="fa fa-undo me-1"></i> Proses Retur
                                        </button>
                                    </div>
                                </div>

                                <!-- Invoice tidak ditemukan -->
                                <div
                                    v-else-if="searched"
                                    class="alert alert-warning border-0 rounded-3"
                                >
                                    <i class="fa fa-exclamation-triangle me-1"></i>
                                    Invoice tidak ditemukan. Pastikan nomor invoice yang Anda
                                    masukkan benar.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import { Head, Link } from "@inertiajs/inertia-vue3";
import { Inertia } from "@inertiajs/inertia";
import { ref, computed } from "vue";
import axios from "axios";
import Swal from "sweetalert2";
import LayoutApp from "../../../Layouts/App.vue";

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        transaction: {
            type: Object,
            default: null,
        },
        errors: {
            type: Object,
            default: () => ({}),
        },
    },

    setup(props) {
        const invoiceInput = ref(new URL(document.location).searchParams.get("invoice") || "");

        const searched = ref(false);
        const returItems = ref([]);

        if (props.transaction) {
            returItems.value = props.transaction.reseller_transaction_details.map((item) => ({
                ...item,
                qty_retur: 0,
            }));
            searched.value = true;
        }

        const grandTotalRetur = computed(() =>
            returItems.value.reduce((sum, item) => sum + item.qty_retur * item.price_per_qty, 0),
        );

        const findInvoice = () => {
            searched.value = true;
            Inertia.get("/apps/reseller_transactions/retur", { invoice: invoiceInput.value });
        };

        const clampQty = (item, event) => {
            let val = parseInt(event.target.value);
            if (isNaN(val) || val < 0) val = 0;
            if (val > item.qty_remaining) val = item.qty_remaining;
            item.qty_retur = val;
            event.target.value = val;
        };

        const resetForm = () => {
            returItems.value = returItems.value.map((item) => ({ ...item, qty_retur: 0 }));
        };

        const processRetur = () => {
            const items = returItems.value
                .filter((item) => item.qty_retur > 0)
                .map((item) => ({
                    product_id: item.product.id,
                    qty: item.qty_retur,
                    price_per_qty: item.price_per_qty,
                    price: item.qty_retur * item.price_per_qty,
                }));

            axios
                .post("/apps/reseller_transactions/retur/store", {
                    original_invoice: props.transaction.invoice,
                    items: items,
                    grand_total: grandTotalRetur.value,
                })
                .then((response) => {
                    if (response.data.success) {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Retur berhasil diproses.",
                            icon: "success",
                            showConfirmButton: false,
                            timer: 2000,
                        }).then(() => {
                            setTimeout(() => {
                                window.open(
                                    `/apps/reseller_transactions/print?invoice=${response.data.data.invoice}`,
                                    "_blank",
                                );
                                location.reload();
                            }, 50);
                        });
                    }
                })
                .catch((error) => {
                    const message =
                        error.response?.data?.message || "Terjadi kesalahan saat memproses retur.";
                    Swal.fire({
                        title: "Gagal!",
                        text: message,
                        icon: "error",
                        confirmButtonText: "Tutup",
                    });
                });
        };

        const confirmRetur = () => {
            Swal.fire({
                title: "Konfirmasi Retur",
                text: "Apakah Anda yakin ingin memproses retur ini?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc3545",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Ya, Proses Retur",
                cancelButtonText: "Batal",
            }).then((result) => {
                if (result.isConfirmed) {
                    processRetur();
                }
            });
        };

        return {
            invoiceInput,
            searched,
            returItems,
            grandTotalRetur,
            findInvoice,
            clampQty,
            resetForm,
            confirmRetur,
        };
    },
};
</script>
