<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class OptimizePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $beforeCount = Permission::where('guard_name', 'web')->count();

        $toDelete = [];

        // 1. 39 fake CRUD actions (.create, .edit, .delete) on read-only reports/ledgers
        $readOnlyReports = [
            'aging.report',
            'balance.sheet.report',
            'customer.ledger',
            'executive.report',
            'inventory.onhand',
            'item.stock.report',
            'parties.balance.report',
            'payable.report',
            'profit.loss.report',
            'purchase.report',
            'recovery.report',
            'sale.report',
            'vendor.ledger',
        ];
        foreach ($readOnlyReports as $mod) {
            foreach (['create', 'edit', 'delete'] as $action) {
                $toDelete[] = "{$mod}.{$action}";
            }
        }

        // 2. 14 unreferenced .add / .read duplicates (keeping active route-referenced ones untouched)
        $duplicates = [
            'brands.read',
            'categories.add',
            'categories.read',
            'customers.add',
            'customers.read',
            'products.add',
            'purchases.add',
            'purchases.read',
            'sales.add',
            'sales.read',
            'subcategories.read',
            'units.read',
            'vendors.add',
            'vendors.read',
        ];
        $toDelete = array_merge($toDelete, $duplicates);

        // 3. 16 unused module permissions
        $unusedModules = [
            'package.types',
            'product.bookings',
            'stocks',
            'reporting',
        ];
        foreach ($unusedModules as $mod) {
            foreach (['view', 'create', 'edit', 'delete'] as $action) {
                $toDelete[] = "{$mod}.{$action}";
            }
        }

        $deletedCount = 0;
        $perms = Permission::where('guard_name', 'web')->whereIn('name', $toDelete)->get();
        foreach ($perms as $perm) {
            $perm->roles()->detach();
            $perm->users()->detach();
            $perm->delete();
            $deletedCount++;
        }

        // Re-sync Super Admin with all remaining permissions
        $superAdmin = Role::where('name', 'Super Admin')->where('guard_name', 'web')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions(Permission::where('guard_name', 'web')->pluck('name')->all());
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $afterCount = Permission::where('guard_name', 'web')->count();

        if ($this->command) {
            $this->command->info("OptimizePermissionsSeeder: Removed {$deletedCount} unused/redundant permission(s). Before: {$beforeCount}, After: {$afterCount}.");
        }
    }
}
