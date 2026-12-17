<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ResellerCart;
use App\Models\ResellerTransaction;
use App\Models\ResellerTransactionDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;

class ResellerTransactionController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index()
    {
        //get cart
        $carts = ResellerCart::with("product")
            ->where("cashier_id", auth()->user()->id)
            ->latest()
            ->get();

        // get all product
        $products = Product::latest()->get();

        //get all customers
        $customers = Customer::latest()->get();

        return Inertia::render("Apps/ResellerTransactions/Index", [
            "products" => $products,
            "carts" => $carts,
            "carts_total" => $carts->sum("price"),
            "customers" => $customers,
        ]);
    }

    /**
     * searchProduct
     *
     * @param  mixed $request
     * @return void
     */
    public function searchProduct(Request $request)
    {
        //find product by barcode
        $product = Product::where("id", $request->barcode)->first();

        if ($product) {
            return response()->json([
                "success" => true,
                "data" => $product,
            ]);
        }

        return response()->json([
            "success" => false,
            "data" => null,
        ]);
    }

    /**
     * addToCart
     *
     * @param  mixed $request
     * @return void
     */
    public function addToCart(Request $request)
    {
        //check stock product
        if (Product::whereId($request->product_id)->first()->stock < $request->qty) {
            //redirect
            return redirect()->back()->with("error", "Out of Stock Product!.");
        }

        //check cart
        $cart = ResellerCart::with("product")
            ->where("product_id", $request->product_id)
            ->where("cashier_id", auth()->user()->id)
            ->first();

        if ($cart) {
            //increment qty
            $cart->increment("qty", $request->qty);

            //sum price * quantity
            $cart->price = $cart->product->sell_price_reseller * $cart->qty;

            $cart->save();
        } else {
            //insert cart
            ResellerCart::create([
                "cashier_id" => auth()->user()->id,
                "product_id" => $request->product_id,
                "price_per_qty" => $request->sell_price,
                "qty" => $request->qty,
                "price" => $request->sell_price * $request->qty,
            ]);
        }

        return redirect()
            ->route("apps.reseller_transactions.index")
            ->with("success", "Product Added Successfully!.");
    }

    /**
     * destroyCart
     *
     * @param  mixed $request
     * @return void
     */
    public function destroyCart(Request $request)
    {
        //find cart by ID
        $cart = ResellerCart::with("product")->whereId($request->cart_id)->first();

        //delete cart
        $cart->delete();

        return redirect()->back()->with("success", "Product Removed Successfully!.");
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return void
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            //code...
            /**
             * algorithm generate no invoice
             */
            $length = 10;
            $random = "";
            for ($i = 0; $i < $length; $i++) {
                $random .= rand(0, 1) ? rand(0, 9) : chr(rand(ord("a"), ord("z")));
            }

            //generate no invoice
            $invoice = "RESELLER-TRX-" . Str::upper($random);

            //insert transaction
            $transaction = ResellerTransaction::create([
                "cashier_id" => auth()->user()->id,
                "customer_id" => $request->customer_id,
                "invoice" => $invoice,
                "cash" => $request->cash,
                "change" => $request->change,
                "discount" => $request->discount,
                "grand_total" => $request->grand_total,
            ]);

            //get carts
            $carts = ResellerCart::where("cashier_id", auth()->user()->id)->get();

            //insert transaction detail
            foreach ($carts as $cart) {
                //insert transaction detail
                $transaction->reseller_transaction_details()->create([
                    "reseller_transaction_id" => $transaction->id,
                    "product_id" => $cart->product_id,
                    "price_per_qty" => $cart->price_per_qty,
                    "qty" => $cart->qty,
                    "price" => $cart->price,
                ]);

                //get price
                $total_buy_price = $cart->product->buy_price * $cart->qty;
                $total_sell_price = $cart->product->sell_price_reseller * $cart->qty;

                //get profits
                $profits = $total_sell_price - $total_buy_price;

                //insert provits
                $transaction->profits()->create([
                    "reseller_transaction_id" => $transaction->id,
                    "total" => $profits,
                ]);

                //update stock product
                $product = Product::find($cart->product_id);
                $product->stock = $product->stock - $cart->qty;
                $product->save();
            }

            //delete carts
            ResellerCart::where("cashier_id", auth()->user()->id)->delete();

            DB::commit();

            return response()->json([
                "success" => true,
                "data" => $transaction,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                [
                    "success" => false,
                    "message" => "Transaction failed",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * returIndex
     *
     * @return void
     */
    public function returIndex(Request $request)
    {
        $transaction = null;

        if ($request->filled("invoice")) {
            $transaction = ResellerTransaction::with([
                "reseller_transaction_details.product",
                "customer",
                "cashier",
            ])
                ->where("invoice", $request->invoice)
                ->where("is_retur", false)
                ->first();

            if ($transaction) {
                foreach ($transaction->reseller_transaction_details as $detail) {
                    $alreadyReturned = ResellerTransactionDetail::whereHas(
                        "reseller_transaction",
                        function ($q) use ($request) {
                            $q->where("original_invoice", $request->invoice)->where(
                                "is_retur",
                                true,
                            );
                        },
                    )
                        ->where("product_id", $detail->product_id)
                        ->sum("qty");

                    $detail->setAttribute("qty_remaining", $detail->qty + $alreadyReturned);
                }
            }
        }

        return Inertia::render("Apps/ResellerTransactions/Retur", [
            "transaction" => $transaction,
            "errors" => [],
        ]);
    }

    /**
     * returFindInvoice
     *
     * @param  mixed $request
     * @return void
     */
    public function returFindInvoice(Request $request)
    {
        $request->validate(["invoice" => "required|string"]);

        $transaction = ResellerTransaction::with([
            "reseller_transaction_details.product",
            "customer",
            "cashier",
        ])
            ->where("invoice", $request->invoice)
            ->where("is_retur", false)
            ->first();

        if (!$transaction) {
            return response()->json(
                [
                    "success" => false,
                    "message" => "Invoice tidak ditemukan atau merupakan transaksi retur.",
                ],
                404,
            );
        }

        return response()->json([
            "success" => true,
            "data" => $transaction,
        ]);
    }

    /**
     * returStore
     *
     * @param  mixed $request
     * @return void
     */
    public function returStore(Request $request)
    {
        $request->validate([
            "original_invoice" => "required|string",
            "items" => "required|array|min:1",
            "items.*.product_id" => "required|integer|exists:products,id",
            "items.*.qty" => "required|integer|min:1",
            "items.*.price_per_qty" => "required|numeric|min:0",
            "items.*.price" => "required|numeric|min:0",
            "grand_total" => "required|numeric|min:0",
        ]);

        // Cari transaksi original untuk validasi qty
        $originalTransaction = ResellerTransaction::with("reseller_transaction_details")
            ->where("invoice", $request->original_invoice)
            ->where("is_retur", false)
            ->firstOrFail();

        // Validasi qty retur tidak melebihi sisa yang bisa diretur
        foreach ($request->items as $item) {
            $originalDetail = $originalTransaction->reseller_transaction_details
                ->where("product_id", $item["product_id"])
                ->first();

            if (!$originalDetail) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Produk tidak ditemukan dalam transaksi original.",
                    ],
                    422,
                );
            }

            $alreadyReturned = ResellerTransactionDetail::whereHas(
                "reseller_transaction",
                function ($q) use ($request) {
                    $q->where("original_invoice", $request->original_invoice)->where(
                        "is_retur",
                        true,
                    );
                },
            )
                ->where("product_id", $item["product_id"])
                ->sum("qty");

            $remainingQty = $originalDetail->qty + $alreadyReturned;

            if ($item["qty"] > $remainingQty) {
                return response()->json(
                    [
                        "success" => false,
                        "message" => "Qty retur melebihi sisa yang bisa diretur untuk produk: {$originalDetail->product->title}. Sisa: {$remainingQty}",
                    ],
                    422,
                );
            }
        }

        DB::beginTransaction();
        try {
            // Generate invoice retur
            $length = 8;
            $random = "";
            for ($i = 0; $i < $length; $i++) {
                $random .= rand(0, 1) ? rand(0, 9) : chr(rand(ord("a"), ord("z")));
            }
            $invoice = "RTR-RESELLER-" . Str::upper($random);

            // Buat transaksi retur
            $transaction = ResellerTransaction::create([
                "cashier_id" => auth()->user()->id,
                "customer_id" => $originalTransaction->customer_id,
                "invoice" => $invoice,
                "cash" => -$request->grand_total,
                "change" => 0,
                "discount" => 0,
                "grand_total" => -$request->grand_total,
                "is_retur" => true,
                "original_invoice" => $request->original_invoice,
            ]);

            // Loop items retur
            foreach ($request->items as $item) {
                // Buat detail transaksi retur — qty & price negatif
                $transaction->reseller_transaction_details()->create([
                    "reseller_transaction_id" => $transaction->id,
                    "product_id" => $item["product_id"],
                    "price_per_qty" => $item["price_per_qty"],
                    "qty" => -$item["qty"],
                    "price" => -$item["price"],
                ]);

                // Tambah stock (barang dikembalikan dari customer)
                $product = Product::find($item["product_id"]);
                $product->stock += $item["qty"];
                $product->save();

                // Buat profit negatif
                $profitNegatif =
                    -1 * ($product->sell_price_reseller - $product->buy_price) * $item["qty"];
                $transaction->profits()->create([
                    "reseller_transaction_id" => $transaction->id,
                    "total" => $profitNegatif,
                ]);
            }

            DB::commit();

            return response()->json([
                "success" => true,
                "data" => $transaction,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(
                [
                    "success" => false,
                    "message" => "Retur transaction failed",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * print
     *
     * @param  mixed $request
     * @return void
     */
    public function print(Request $request)
    {
        //get transaction
        $transaction = ResellerTransaction::with([
            "reseller_transaction_details.product",
            "cashier",
            "customer",
        ])
            ->where("invoice", $request->invoice)
            ->firstOrFail();

        //return view
        return view("print.nota_reseller", compact("transaction"));
    }
}
