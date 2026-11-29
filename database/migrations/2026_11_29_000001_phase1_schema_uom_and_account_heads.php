<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('warehouse_stocks', 'variant_key')) {
            Schema::table('warehouse_stocks', function (Blueprint $table) {
                $table->string('variant_key', 191)->nullable()->after('product_id')->index();
                $table->string('variant_name', 255)->nullable()->after('variant_key');
                $table->index(['warehouse_id', 'product_id', 'variant_key'], 'ws_wh_prod_var_idx');
            });
        }

        if (!Schema::hasColumn('cycle_count_items', 'variant_key')) {
            Schema::table('cycle_count_items', function (Blueprint $table) {
                $table->string('variant_key', 191)->nullable()->after('product_id')->index();
                $table->integer('variant_index')->nullable()->after('variant_key');
            });
        }

        if (!Schema::hasColumn('stock_movements', 'variant_key')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->string('variant_key', 191)->nullable()->after('product_id')->index();
                $table->string('variant_name', 255)->nullable()->after('variant_key');
            });
        }

        // 1. Seed default AccountHeads and link existing accounts
        $heads = [
            ['id' => 1, 'code' => 'CASH', 'name' => 'Cash', 'type' => 'Asset', 'level' => 2],
            ['id' => 2, 'code' => 'BANK', 'name' => 'Bank', 'type' => 'Asset', 'level' => 2],
            ['id' => 3, 'code' => 'EXP',  'name' => 'Expense', 'type' => 'Expense', 'level' => 2],
            ['id' => 4, 'code' => 'INC',  'name' => 'Income', 'type' => 'Revenue', 'level' => 2],
            ['id' => 5, 'code' => 'AR',   'name' => 'Accounts Receivable', 'type' => 'Asset', 'level' => 2],
            ['id' => 6, 'code' => 'AP',   'name' => 'Accounts Payable', 'type' => 'Liability', 'level' => 2],
        ];

        $headIds = [];
        foreach ($heads as $h) {
            $existing = DB::table('account_heads')->whereRaw('LOWER(name) = ?', [strtolower($h['name'])])->first();
            if ($existing) {
                $headIds[$h['code']] = $existing->id;
            } else {
                $insertData = [
                    'code' => $h['code'],
                    'name' => $h['name'],
                    'type' => $h['type'],
                    'level' => $h['level'],
                    'opening_balance' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (!DB::table('account_heads')->where('id', $h['id'])->exists()) {
                    $insertData['id'] = $h['id'];
                }
                $id = DB::table('account_heads')->insertGetId($insertData);
                $headIds[$h['code']] = $id;
            }
        }

        // Link existing accounts whose head_id is NULL
        foreach (DB::table('accounts')->get() as $acc) {
            if (!empty($acc->head_id)) {
                continue;
            }
            $code = strtoupper((string) ($acc->account_code ?? ''));
            $title = strtolower((string) ($acc->title ?? ''));
            $targetHeadId = null;

            if ($code === 'CASH' || str_contains($title, 'cash')) {
                $targetHeadId = $headIds['CASH'] ?? null;
            } elseif ($code === 'UBL' || str_contains($title, 'bank') || str_contains($title, 'meezan') || str_contains($title, 'hbl')) {
                $targetHeadId = $headIds['BANK'] ?? null;
            } elseif ($code === 'AP' || str_contains($title, 'payable')) {
                $targetHeadId = $headIds['AP'] ?? null;
            } elseif ($code === 'AR' || str_contains($title, 'receivable') || $code === 'GIFT' || str_contains($title, 'gift')) {
                $targetHeadId = $headIds['AR'] ?? null;
            } elseif ($code === 'SALES' || str_contains($title, 'sales')) {
                $targetHeadId = $headIds['INC'] ?? null;
            } elseif ($code === 'PURCHASE' || $code === 'COGS' || str_contains($title, 'purchase') || str_contains($title, 'expense')) {
                $targetHeadId = $headIds['EXP'] ?? null;
            }

            if ($targetHeadId) {
                DB::table('accounts')->where('id', $acc->id)->update(['head_id' => $targetHeadId, 'updated_at' => now()]);
            }
        }

        // Ensure at least one Bank account exists under Bank head so Split Payment / Purchase dropdowns work out of the box
        $bankHeadId = $headIds['BANK'] ?? null;
        if ($bankHeadId && !DB::table('accounts')->where('head_id', $bankHeadId)->exists()) {
            DB::table('accounts')->insert([
                'head_id' => $bankHeadId,
                'title' => 'Bank Account',
                'account_code' => 'BANK',
                'opening_balance' => 0,
                'current_balance' => 0,
                'type' => 'Debit',
                'status' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 2. Fix double-encoded uom_data and literal string unit_id on existing products
        $unitsMap = DB::table('units')->pluck('id', 'name')->mapWithKeys(fn ($id, $name) => [strtolower(trim($name)) => $id]);
        foreach (DB::table('products')->select('id', 'unit_id', 'uom_data')->get() as $prod) {
            $updates = [];
            if (!empty($prod->uom_data)) {
                $decoded = json_decode($prod->uom_data, true);
                if (is_string($decoded)) {
                    $decoded2 = json_decode($decoded, true);
                    if (is_array($decoded2)) {
                        $updates['uom_data'] = json_encode($decoded2);
                    }
                }
            }
            if (!empty($prod->unit_id) && !is_numeric($prod->unit_id)) {
                $mappedId = $unitsMap[strtolower(trim((string) $prod->unit_id))] ?? null;
                if ($mappedId) {
                    $updates['unit_id'] = (string) $mappedId;
                }
            }
            if (!empty($updates)) {
                DB::table('products')->where('id', $prod->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('warehouse_stocks', 'variant_key')) {
            Schema::table('warehouse_stocks', function (Blueprint $table) {
                $table->dropIndex('ws_wh_prod_var_idx');
                $table->dropColumn(['variant_key', 'variant_name']);
            });
        }
        if (Schema::hasColumn('cycle_count_items', 'variant_key')) {
            Schema::table('cycle_count_items', function (Blueprint $table) {
                $table->dropColumn(['variant_key', 'variant_index']);
            });
        }
        if (Schema::hasColumn('stock_movements', 'variant_key')) {
            Schema::table('stock_movements', function (Blueprint $table) {
                $table->dropColumn(['variant_key', 'variant_name']);
            });
        }
    }
};
