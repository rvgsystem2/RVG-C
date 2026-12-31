<?php

namespace App\Support;

use App\Models\Seo;
use Illuminate\Support\Facades\Log;

/** Admin panel ke SEO records. Database na mile to page phir bhi khulta hai. */
class PageSeo
{
    public static function forPage(string $type): ?Seo
    {
        return self::find(fn ($q) => $q->where('page_type', $type));
    }

    public static function forService(string $slug): ?Seo
    {
        return self::find(fn ($q) => $q->whereIn('service_id', fn ($s) => $s->select('service_details.id')
            ->from('service_details')
            ->join('service_categories', 'service_categories.id', '=', 'service_details.category_id')
            ->where('service_categories.slug', $slug)));
    }

    private static function find(callable $where): ?Seo
    {
        try {
            return $where(Seo::query())->where('updated_at', '>', config('rvg.seo_from'))->latest('updated_at')->first();
        } catch (\Throwable $e) {
            Log::warning('SEO record not loaded', ['error' => $e->getMessage()]);

            return null;
        }
    }
}
