<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CatalogFeedController extends Controller
{
    public function csv(): StreamedResponse
    {
        $currency = config('services.meta.currency', 'EGP');
        $products = Product::with('collection')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="meta-catalog.csv"',
            'Cache-Control' => 'public, max-age=3600',
        ];

        return response()->stream(function () use ($products, $currency) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'id',
                'title',
                'description',
                'availability',
                'condition',
                'price',
                'link',
                'image_link',
                'brand',
            ]);

            foreach ($products as $product) {
                $imagePath = $product->image;
                if ($imagePath && !str_starts_with($imagePath, 'http')) {
                    $imagePath = asset(ltrim($imagePath, '/'));
                }

                $collectionName = optional($product->collection)->name;
                $description = $collectionName
                    ? "{$product->name} - {$collectionName} by NAY Brand"
                    : "{$product->name} by NAY Brand";

                fputcsv($handle, [
                    (string) $product->id,
                    $product->name,
                    $description,
                    $product->sold_out ? 'out of stock' : 'in stock',
                    'new',
                    number_format((float) $product->price, 2, '.', '') . ' ' . $currency,
                    route('product.show', $product->id),
                    $imagePath ?: asset('nay_logo.jpg'),
                    'NAY Brand',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
