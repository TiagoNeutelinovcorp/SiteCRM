<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\DealStage;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductStatisticsService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return \Illuminate\Support\Collection<int, object>
     */
    public function aggregate(int $tenantId, array $filters = [])
    {
        $query = DB::table('deal_product')
            ->join('products', 'products.id', '=', 'deal_product.product_id')
            ->join('deals', 'deals.id', '=', 'deal_product.deal_id')
            ->where('products.tenant_id', $tenantId)
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                DB::raw('SUM(deal_product.quantity) as total_units'),
                DB::raw('SUM(deal_product.quantity * deal_product.unit_price) as total_value'),
            )
            ->groupBy('products.id', 'products.name', 'products.sku');

        if (! empty($filters['owner_id'])) {
            $query->where('deals.owner_id', $filters['owner_id']);
        }
        if (! empty($filters['stage_id'])) {
            $query->where('deals.deal_stage_id', $filters['stage_id']);
        }
        if (! empty($filters['date_from'])) {
            $query->whereDate('deals.created_at', '>=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $query->whereDate('deals.created_at', '<=', $filters['date_to']);
        }

        return $query->orderByDesc('total_value')->get();
    }

    /**
     * @return \Illuminate\Support\Collection<int, Deal>
     */
    public function dealsForProduct(Product $product, array $filters = [])
    {
        return Deal::query()
            ->whereHas('products', fn ($q) => $q->where('products.id', $product->id))
            ->when($filters['owner_id'] ?? null, fn ($q, $id) => $q->where('owner_id', $id))
            ->when($filters['stage_id'] ?? null, fn ($q, $id) => $q->where('deal_stage_id', $id))
            ->with(['stage', 'entity', 'owner'])
            ->get();
    }
}
