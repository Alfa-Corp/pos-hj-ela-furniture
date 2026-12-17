<template>
    <Head>
        <title>Detail Penjualan Reseller - Sistem Kasir</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <!-- Action Bar -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fa fa-file-invoice me-2 text-primary"></i>
                        Detail Penjualan Reseller
                    </h5>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-secondary btn-sm" @click="goBack">
                            <i class="fa fa-arrow-left me-1"></i> Kembali
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" @click="printInvoice">
                            <i class="fa fa-print me-1"></i> Print
                        </button>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <!-- Card Header -->
                            <div
                                class="card-header d-flex justify-content-between align-items-center"
                            >
                                <span class="fw-bold">
                                    <i class="fa fa-file-alt me-2"></i>
                                    {{ transaction.invoice }}
                                </span>
                                <span
                                    class="badge"
                                    :class="transaction.is_retur ? 'bg-danger' : 'bg-primary'"
                                >
                                    {{ transaction.is_retur ? "RETUR" : "ORDER" }}
                                </span>
                            </div>

                            <div class="card-body">
                                <!-- Info Section -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="detail-info-item">
                                            <span class="detail-info-label">No. Faktur</span>
                                            <span class="detail-info-value">{{
                                                transaction.invoice
                                            }}</span>
                                        </div>
                                        <div class="detail-info-item">
                                            <span class="detail-info-label">Tanggal</span>
                                            <span class="detail-info-value">{{
                                                transaction.created_at
                                            }}</span>
                                        </div>
                                        <div class="detail-info-item">
                                            <span class="detail-info-label">Kasir</span>
                                            <span class="detail-info-value">{{
                                                transaction.cashier ? transaction.cashier.name : "-"
                                            }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="detail-info-item">
                                            <span class="detail-info-label">Pelanggan</span>
                                            <span class="detail-info-value">{{
                                                transaction.customer
                                                    ? transaction.customer.name
                                                    : "Umum"
                                            }}</span>
                                        </div>
                                        <div
                                            class="detail-info-item"
                                            v-if="
                                                transaction.is_retur && transaction.original_invoice
                                            "
                                        >
                                            <span class="detail-info-label">Invoice Asal</span>
                                            <span class="detail-info-value text-danger">{{
                                                transaction.original_invoice
                                            }}</span>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-3" />

                                <!-- Items Table -->
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered align-middle">
                                        <thead>
                                            <tr>
                                                <th class="text-center" style="width: 50px">#</th>
                                                <th>Produk</th>
                                                <th class="text-end">Harga Satuan</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Sub Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="(
                                                    item, index
                                                ) in transaction.reseller_transaction_details"
                                                :key="index"
                                            >
                                                <td class="text-center">{{ index + 1 }}</td>
                                                <td>
                                                    {{ item.product ? item.product.title : "-" }}
                                                </td>
                                                <td class="text-end">
                                                    Rp. {{ formatPrice(item.price_per_qty) }}
                                                </td>
                                                <td
                                                    class="text-center"
                                                    :class="
                                                        item.qty < 0 ? 'text-danger fw-bold' : ''
                                                    "
                                                >
                                                    {{ item.qty }}
                                                </td>
                                                <td
                                                    class="text-end"
                                                    :class="item.price < 0 ? 'text-danger' : ''"
                                                >
                                                    Rp. {{ formatPrice(item.price) }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Summary -->
                                <div class="detail-summary mt-3">
                                    <div class="detail-summary-row">
                                        <span>Sub Total</span>
                                        <span
                                            >Rp.
                                            {{
                                                formatPrice(
                                                    transaction.grand_total +
                                                        (transaction.discount || 0),
                                                )
                                            }}</span
                                        >
                                    </div>
                                    <div class="detail-summary-row" v-if="transaction.discount > 0">
                                        <span>Diskon</span>
                                        <span class="text-danger"
                                            >- Rp. {{ formatPrice(transaction.discount) }}</span
                                        >
                                    </div>
                                    <div class="detail-summary-row">
                                        <span>Grand Total</span>
                                        <span
                                            :class="
                                                transaction.grand_total < 0 ? 'text-danger' : ''
                                            "
                                        >
                                            Rp. {{ formatPrice(transaction.grand_total) }}
                                        </span>
                                    </div>
                                    <div class="detail-summary-row">
                                        <span>Tunai</span>
                                        <span>Rp. {{ formatPrice(transaction.cash) }}</span>
                                    </div>
                                    <div class="detail-summary-row detail-summary-total">
                                        <span>Kembali</span>
                                        <span>Rp. {{ formatPrice(transaction.change) }}</span>
                                    </div>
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
import LayoutApp from "../../../Layouts/App.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";

export default {
    layout: LayoutApp,
    components: { Head, Link },
    props: {
        transaction: Object,
    },
    methods: {
        goBack() {
            window.history.back();
        },
        printInvoice() {
            window.open(
                `/apps/reseller_transactions/print?invoice=${this.transaction.invoice}`,
                "_blank",
            );
        },
    },
};
</script>

<style></style>
