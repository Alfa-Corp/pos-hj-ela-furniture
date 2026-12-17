<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Permission dashboard
        Permission::firstOrCreate(['name' => 'dashboard.index', 'guard_name' => 'web']);

        // Dashboard Reseller
        Permission::firstOrCreate(['name' => 'dashboard.sales_chart_reseller', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.sales_today_reseller', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.sales_month_reseller', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profits_today_reseller', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profits_month_reseller', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.best_reseller_selling_product', 'guard_name' => 'web']);

        // Dashboard Umum
        Permission::firstOrCreate(['name' => 'dashboard.sales_chart_umum', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.sales_today_umum', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.sales_month_umum', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profits_today_umum', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profits_month_umum', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.best_umum_selling_product', 'guard_name' => 'web']);

        // Dashboard
        Permission::firstOrCreate(['name' => 'dashboard.sales_all_transaction_month', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profit_all_transaction_month', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.assets', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.profit_net_month', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.cost_month', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'dashboard.product_stock', 'guard_name' => 'web']);

        // Permission users
        Permission::firstOrCreate(['name' => 'users.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'users.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'users.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'users.delete', 'guard_name' => 'web']);

        // Permission roles
        Permission::firstOrCreate(['name' => 'roles.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'roles.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'roles.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'roles.delete', 'guard_name' => 'web']);

        // Permission permissions
        Permission::firstOrCreate(['name' => 'permissions.index', 'guard_name' => 'web']);

        // Permission Unit of Measurement (UoM)
        Permission::firstOrCreate(['name' => 'unit_of_measurement.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'unit_of_measurement.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'unit_of_measurement.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'unit_of_measurement.delete', 'guard_name' => 'web']);

        // Permission products
        Permission::firstOrCreate(['name' => 'products.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.delete', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.in', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.out', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'products.buy_price', 'guard_name' => 'web']);

        // Permission Suppliers
        Permission::firstOrCreate(['name' => 'suppliers.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'suppliers.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'suppliers.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'suppliers.delete', 'guard_name' => 'web']);

        // Permission customers
        Permission::firstOrCreate(['name' => 'customers.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'customers.create', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'customers.edit', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'customers.delete', 'guard_name' => 'web']);

        // Permissions Purchase
        Permission::firstOrCreate(['name' => 'purchase_transactions.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'purchase_transactions.order', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'purchase_transactions.retur', 'guard_name' => 'web']);

        // Permissions Cost Report
        Permission::firstOrCreate(['name' => 'purchase_report.index', 'guard_name' => 'web']);

        // Permission Cost transactions
        Permission::firstOrCreate(['name' => 'cost_transactions.index', 'guard_name' => 'web']);

        // Permissions Cost Report
        Permission::firstOrCreate(['name' => 'cost_report.index', 'guard_name' => 'web']);

        // Permission reseller transactions
        Permission::firstOrCreate(['name' => 'reseller_transactions.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'reseller_transactions.order', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'reseller_transactions.retur', 'guard_name' => 'web']);

        // Permissions transaction sales
        Permission::firstOrCreate(['name' => 'reseller_sales.index', 'guard_name' => 'web']);

        // Permissions profites
        Permission::firstOrCreate(['name' => 'reseller_profits.index', 'guard_name' => 'web']);

        // Permission umum transactions
        Permission::firstOrCreate(['name' => 'umum_transactions.index', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'umum_transactions.order', 'guard_name' => 'web']);
        Permission::firstOrCreate(['name' => 'umum_transactions.retur', 'guard_name' => 'web']);

        // Permissions transaction sales
        Permission::firstOrCreate(['name' => 'umum_sales.index', 'guard_name' => 'web']);

        // Permissions profites
        Permission::firstOrCreate(['name' => 'umum_profits.index', 'guard_name' => 'web']);

    }
}
