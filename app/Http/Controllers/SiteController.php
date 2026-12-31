<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Package;
use App\Models\ServiceCategory;
use App\Support\PageSeo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Naye design ke pages. Inki files: resources/views/rvg */
class SiteController extends Controller
{
    /** pata => view. routes/web.php isi list se routes banata hai. */
    public const PAGES = [
        'free-tools' => 'free-tools',
        'google-review-qr-card' => 'google-review-qr-card',
        'solar-calculator' => 'solar-calculator',
        'qr-menu-maker' => 'qr-menu-maker',
        'gst-bill-maker' => 'gst-bill-maker',
        'dental-appointment-assistant' => 'dental-appointment-assistant',
        'meri-website' => 'meri-website',
        'festival-poster-maker' => 'festival-poster-maker',
        'jewellery-try-on' => 'jewellery-try-on',
        'meri-dukaan' => 'meri-dukaan',
        'solar-marketing' => 'solar-marketing',
        'dental-marketing' => 'dental-marketing',
        'restaurant-marketing' => 'restaurant-marketing',
        'jewellery-marketing' => 'jewellery-marketing',
    ];

    public function home(): Response
    {
        return $this->show('home', PageSeo::forPage('home'), ['plans' => $this->plans()]);
    }

    public function about(): Response
    {
        return $this->show('about', PageSeo::forPage('about'));
    }

    public function services(): Response
    {
        return $this->show('service', PageSeo::forPage('service'));
    }

    public function contact(): Response
    {
        return $this->show('contact', PageSeo::forPage('contact'));
    }

    /** Naye design ka service page. Na ho to null, taaki admin panel wala page khule. */
    public function service(string $slug): ?Response
    {
        $view = 'service-'.$slug;

        return preg_match('/^[a-z0-9-]+$/', $slug) && view()->exists('rvg.'.$view)
            ? $this->show($view, PageSeo::forService($slug))
            : null;
    }

    public function page(string $page): Response
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        return $this->show(self::PAGES[$page], PageSeo::forPage($page));
    }

    /** Page der tak khula rahe to form naya token yahan se leta hai. */
    public function token(): JsonResponse
    {
        return response()->json(['token' => csrf_token()])->header('Cache-Control', 'no-store');
    }

    public function sitemap(): Response
    {
        $rows = [];
        $add = function (string $path, $date = null) use (&$rows) {
            $rows[$path] = $date ? $date->toDateString() : null;
        };

        foreach (['', 'service', 'about', 'contact', 'packages', 'project', 'software', 'blogs', 'application', 'career',
            'privacy-policy', 'terms-and-conditions', 'cancellation-refund-policy', 'cancellation-policy'] as $path) {
            $add($path);
        }
        if (config('rvg.new_design')) {
            foreach (array_keys(self::PAGES) as $path) {
                $add($path);
            }
            foreach (glob(resource_path('views/rvg/service-*.blade.php')) as $file) {
                $add('services/'.Str::between(basename($file), 'service-', '.blade.php'));
            }
        }

        try {
            ServiceCategory::where('status', 'active')->get(['slug', 'updated_at'])
                ->each(fn ($s) => $s->slug && $add('services/'.$s->slug, $s->updated_at));
            Package::where('status', 'active')->get(['name', 'updated_at'])
                ->each(fn ($p) => $add('packages/details/'.Str::slug($p->name), $p->updated_at));
        } catch (\Throwable $e) {
            Log::warning('Sitemap without database records', ['error' => $e->getMessage()]);
        }

        return $this->xml($rows);
    }

    public function blogSitemap(): Response
    {
        return $this->xml(Blog::latest()->get(['slug', 'updated_at'])
            ->mapWithKeys(fn ($b) => ['blogdetail/'.$b->slug => $b->updated_at?->toDateString()])->all());
    }

    private function xml(array $rows): Response
    {
        return response()->view('rvg.sitemap', ['rows' => $rows, 'base' => config('rvg.site_url').'/'])
            ->header('Content-Type', 'application/xml');
    }

    private function show(string $view, $seo = null, array $data = []): Response
    {
        return response()->view('rvg.'.$view, $data + [
            'seoTitle' => $seo?->title ?: $seo?->meta_title,
            'seoDescription' => $seo?->meta_description,
        ]);
    }

    /**
     * Homepage ke teen package card: naam, kimat aur link admin panel ke Packages se.
     * Admin mein band kiya hua package homepage par nahi dikhta. Database na mile to page mein likhi kimat dikhti hai.
     */
    private function plans(): ?array
    {
        try {
            $packages = Package::where('status', 'active')->get();
        } catch (\Throwable $e) {
            Log::warning('Homepage packages not loaded', ['error' => $e->getMessage()]);

            return null;
        }

        return $packages->isEmpty() ? null : $packages->mapWithKeys(function (Package $p) {
            $base = (float) preg_replace('/[^\d.]/', '', (string) $p->price);
            $sale = $p->sale_price !== null ? (float) $p->sale_price : null;
            $now = $sale !== null && $sale >= 0 && $sale < $base ? $sale : $base;

            return [Str::slug($p->name) => [
                'name' => $p->name,
                'text' => $p->short_description,
                'price' => '₹'.number_format($now),
                'was' => $now < $base ? '₹'.number_format($base) : null,
                'buy' => route('packages.buy', $p->id, false),
                'details' => route('packages.details', Str::slug($p->name), false),
            ]];
        })->all();
    }
}
