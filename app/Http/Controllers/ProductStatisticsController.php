<?php

namespace App\Http\Controllers;

use App\Models\DealStage;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductStatisticsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductStatisticsController extends Controller
{
    public function index(Request $request, ProductStatisticsService $service): InertiaResponse
    {
        $filters = $request->only(['owner_id', 'stage_id', 'date_from', 'date_to']);
        $stats = $service->aggregate($request->user()->tenant_id, $filters);

        return Inertia::render('Products/Statistics', [
            'stats' => $stats,
            'filters' => $filters,
            'owners' => User::where('tenant_id', $request->user()->tenant_id)->get(['id', 'name']),
            'stages' => DealStage::orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function show(Product $product, Request $request, ProductStatisticsService $service): InertiaResponse
    {
        $this->authorize('view', $product);

        return Inertia::render('Products/Show', [
            'product' => $product,
            'deals' => $service->dealsForProduct($product, $request->only(['owner_id', 'stage_id'])),
        ]);
    }

    public function export(Request $request, ProductStatisticsService $service): StreamedResponse
    {
        $stats = $service->aggregate($request->user()->tenant_id, $request->only(['owner_id', 'stage_id', 'date_from', 'date_to']));

        return Response::streamDownload(function () use ($stats) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Produto', 'SKU', 'Unidades', 'Valor Total']);
            foreach ($stats as $row) {
                fputcsv($out, [$row->name, $row->sku, $row->total_units, $row->total_value]);
            }
            fclose($out);
        }, 'estatisticas-produtos.csv');
    }
}
