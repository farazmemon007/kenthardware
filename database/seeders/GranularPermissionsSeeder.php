<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class GranularPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // Sale List & Sales History
            'sale.list.view',
            'sales_history.view',
            'sales_history.print',
            'sales_history.export',

            // Fine-grained Sales / POS controls
            'sales.print_receipt',
            'sales.print_invoice',
            'sales.print_market_slip',
            'sales.hold_receipt',
            'sales.edit_price',
            'sales.update_inventory_price',
            'sales.apply_discount',
            'sales.sell_below_root',

            // Fine-grained Purchases & Put-Away controls
            'purchases.save_draft',
            'purchases.approve',
            'purchases.putaway',
            'purchases.print',
            'purchases.bulk_discount',

            // Variant Locations (Racks & Shelves Manager)
            'variant_locations.view',
            'variant_locations.assign',
            'variant_locations.bulk_move',
            'variant_locations.quick_create',

            // Variant Images Manager
            'variant_images.view',
            'variant_images.create',
            'variant_images.edit',
            'variant_images.delete',

            // Carpenters & Commissions
            'carpenters.view',
            'carpenters.create',
            'carpenters.edit',
            'carpenters.delete',
            'carpenters.commissions.view',
            'carpenters.commissions.pay',

            // Cycle Count Audit
            'cycle_count.assign',
            'cycle_count.count',
            'cycle_count.approve',
            'cycle_count.view_all',

            // Employee Portal
            'employee_portal.view',
            'employee_portal.cycle_count',
            'employee_portal.variant_images',

            // Fine-grained Product & Pricing controls
            'products.manage_variants',
            'products.manage_uom',
            'products.view_pcode',
            'products.edit_pcode',
            'products.print_barcode',
            'products.import_export',

            // P-Code Cipher Settings
            'pcode.view',
            'pcode.edit',

            // Transport
            'transport.view',
            'transport.edit',
            'transport.delete',

            // Vendor Payments
            'vendor.payments.view',
            'vendor.payments.create',
            'vendor.payments.delete',

            // System Notifications
            'notifications.view',
            'notifications.manage',
        ];

        $createdCount = 0;
        foreach ($permissions as $name) {
            $perm = Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
            if ($perm->wasRecentlyCreated) {
                $createdCount++;
            }
        }

        // Keep Super Admin synced with every permission
        $superAdmin = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions(Permission::where('guard_name', 'web')->pluck('name')->all());
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        if ($this->command) {
            $total = Permission::where('guard_name', 'web')->count();
            $this->command->info("GranularPermissionsSeeder: {$createdCount} new permission(s) added. Total: {$total}.");
        }
    }
}
