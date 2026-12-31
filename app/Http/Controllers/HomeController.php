<?php

namespace App\Http\Controllers;

use App\Mail\InterestedLeadMail;
use App\Models\About;
use App\Models\Banner;
use App\Models\Blog;
use App\Models\Career;
use App\Models\InterestedLead;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Product;
use App\Models\Project;
use App\Models\Seo;
use App\Models\ServiceCategory;
use App\Models\ServiceDetail;
use App\Models\Team;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PHPUnit\Event\Code\Test;

class HomeController extends Controller
{
/** Static marketing pages can be viewed before the database/CMS is connected. */
private function agencyView(string $page)
{
    $data = array_fill_keys([
        'projects', 'categories', 'serviceCategories', 'abouts', 'banners',
        'products', 'testimonials', 'teams', 'packages',
    ], collect());
    $data['seos'] = \App\Support\PageSeo::forPage($page);
    $data['blogs'] = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 6, 1, [
        'path' => request()->url(),
    ]);

    $data = array_replace($data, app(\App\Services\AgencyCatalog::class)->load($page));
    return view('front.' . $page, $data);
}

public function software()
{
    return $this->agencyView('software');
}

public function index()
{
    if (config('rvg.new_design')) {
        return app(SiteController::class)->home();
    }

    if (config('agency.static_mode')) {
        return $this->agencyView('index');
    }

    $projects = Project::latest()->get();
    $categories = $projects->pluck('project_category_name')->unique();

    $serviceCategories = ServiceCategory::with('serviceDetails')->where('status', 'active')->get();
    // dd($serviceCategories);
   $abouts=About::where('status', 'active')->get();
   $banners =Banner::where('status', 'active')->get();
   $products = Product::where('status', 'active')->get();
   $testimonials = Testimonial::where('status', 'active')->get();
   $seos = Seo::where('page_type', 'home')->first();
    return view('front.index', compact('projects', 'categories', 'serviceCategories', 'abouts', 'banners', 'products', 'testimonials', 'seos'));
}

    public function about(){
    if (config('rvg.new_design')) {
        return app(SiteController::class)->about();
    }

    if (config('agency.static_mode')) {
        return $this->agencyView('about');
    }

         $abouts=About::where('status', 'active')->get();
          $products = Product::where('status', 'active')->get();
          $teams=Team::where('status', 'active')->get();
          $seos = Seo::where('page_type', 'about')->first();
        return view('front.about', compact('abouts', 'products','teams', 'seos'));
    }




    public function service(){
    if (config('rvg.new_design')) {
        return app(SiteController::class)->services();
    }

    if (config('agency.static_mode')) {
        return $this->agencyView('service');
    }

        $serviceCategories = ServiceCategory::with('serviceDetails')->where('status', 'active')->get();
          $projects = Project::latest()->get();
    $categories = $projects->pluck('project_category_name')->unique();
    $testimonials = Testimonial::where('status', 'active')->get();
       $seos = Seo::where('page_type', 'service')->first();
        return view('front.service' , compact('serviceCategories', 'projects', 'categories', 'testimonials', 'seos'));
    }

public function servicedetail($slug)
{
    if (config('rvg.new_design') && $page = app(SiteController::class)->service($slug)) {
        return $page;
    }

    $category = ServiceCategory::with('serviceDetails')->where('slug', $slug)->firstOrFail();

    $firstService = $category->serviceDetails->first();
    $seos = $firstService
        ? Seo::where('service_id', $firstService->id)->first()
        : null;

    return view('front.servicedetail', [
        'service' => $category,
        'firstService' => $firstService,
        'seos' => $seos,
    ]);
}



    // public function team(){
    //     return view('front.team');
    // }

    // public function testimonial(){
    //     return view('front.testimonial');
    // }

    public function contact(){
    if (config('rvg.new_design')) {
        return app(SiteController::class)->contact();
    }

    if (config('agency.static_mode')) {
        return $this->agencyView('contact');
    }

        $seos = Seo::where('page_type', 'contact')->first();
        return view('front.contact', compact('seos'));
    }

    public function notFound(){
        return view('front.404');
    }
    public function project(){
    if (config('agency.static_mode')) {
        return $this->agencyView('project');
    }

        $projects = Project::latest()->get();

    // Extract unique categories for filters
    $categories = $projects->pluck('project_category_name')->unique();
        $seos = Seo::where('page_type', 'project')->first();
        return view('front.project' , compact('projects', 'categories', 'seos'));

    }

public function blog()
{
    if (config('agency.static_mode')) {
        return $this->agencyView('blog');
    }

    $blogs = Blog::with('category')->latest()->paginate(6); // pagination added
    $seos = Seo::where('page_type', 'blog')->first();
    return view('front.blog', compact('blogs', 'seos'));
}

public function blogdetail($slug)
{
    $blog = Blog::with('category')->where('slug', $slug)->firstOrFail();
    $seos = Seo::where('blog_id', $blog->id)->first();
    return view('front.blogdetail', compact('blog', 'seos'));
}



    public function privacy(){
        $seos = Seo::where('page_type', 'privacy_policy')->first();
        return view('front.privacy', compact('seos'));
    }




    


     public function privacyPolicy(){
        $seos = Seo::where('page_type', 'privacy_policy')->first();
        return view('front.privacy_policy', compact('seos'));
    }


    public function term(){
        $seos = Seo::where('page_type', 'term_and_condition')->first();
        return view('front.term', compact('seos'));
    }

    public function refund_policy(){
        $seos = Seo::where('page_type', 'refund_policy')->first();
        return view('front.refund_policy', compact('seos'));
    }

    public function cancellation_policy(){
        $seos = Seo::where('page_type', 'cancellation_policy')->first();
        return view('front.cancellation_policy', compact('seos'));
    }

    public function career(){
        $seos = Seo::where('page_type', 'career')->first();
         $jobs = Career::where('status', 'active')->orderBy('valid_through', 'desc')->get();
        return view('front.carrer', compact('seos', 'jobs'));
    }


     public function packages(){
    if (config('agency.static_mode')) {
        return $this->agencyView('packages');
    }

        $seos = Seo::where('page_type', 'packages')->first();
        $packages = Package::where('status', 'active')->get();
        return view('front.packages', compact('seos', 'packages'));
    }



   public function packagesByCategory(PackageCategory $category)
{
    $seos = Seo::where('page_type', 'packagesCategory')->first();

    $packages = Package::with('category')
        ->where('status', 'active')
        ->where('package_category_id', $category->id)
        ->latest()
        ->paginate(12)
        ->withQueryString(); // keep ?page etc.

    return view('front.packagescategory', [
        'seos'       => $seos,
        'packages'   => $packages,
        'categories' => PackageCategory::where('status','active')->orderBy('name')->get(),
        'activeCat'  => $category,
        'packages_from_database' => true,
    ]);
}


public function packagesDetails($name)
{
    $needle = Str::slug($name);

    $found = Package::where('status','active')
        ->get(['id','name'])
        ->first(fn($p) => Str::slug($p->name) === $needle);

    abort_if(!$found, 404);

    $package = Package::with([
        'media' => fn($q) => $q->where('status','active')->orderBy('created_at','desc'),
        'faqs'  => fn($q) => $q->where('status','active')->orderBy('created_at','desc'),
        'seo', // <-- seo relation bhi aayega
    ])->findOrFail($found->id);

    // agar seo specific package ka nahi mila to fallback lo
    $seos = $package->seo ?? Seo::where('page_type', 'packages')->first();

    return view('front.packages_details', compact('seos', 'package'));
}




    // public function packagesDetails($package){
    //     $package = Package::with([
    //         'media' => fn($q) => $q->where('status','active')->orderBy('created_at','desc'),
    //         'faqs'  => fn($q) => $q->where('status','active')->orderBy('created_at','desc'),
    //     ])
    //     ->where('status','active')
    //     ->findOrFail($package);
    //     $seos = Seo::where('page_type', 'packages')->first();
    //     return view('front.packages_details', compact('seos', 'package'));
    // }

   
    public function application(){
        return view('front.application');
    }


// public function interestStore(Request $r) {
//     $data = $r->validate([
//         'package_id' => 'required|exists:packages,id',
//         'phone'      => ['required','regex:/^(\+?91[6-9]\d{9}|[6-9]\d{9})$/'],
//     ]);

//     \App\Models\InterestedLead::create([
//         'package_id' => $data['package_id'],
//         'phone'      => $data['phone'],
//         'source'     => 'package-details',
//     ]);

//     return back()->with('success','Thanks! We will contact you shortly.');
// }




public function interestStore(Request $r) {
    $data = $r->validate([
        'package_id' => 'required|exists:packages,id',
        'phone'      => ['required','regex:/^(\+?91[6-9]\d{9}|[6-9]\d{9})$/'],
    ]);

    $lead = InterestedLead::create([
        'package_id' => $data['package_id'],
        'phone'      => $data['phone'],
        'source'     => 'package-details',
    ]);

    // Admin ko email
    try {
        $to = array_filter(array_map('trim', explode(',', config('rvg.enquiry_email'))));
        Mail::to($to)->send(new InterestedLeadMail($lead));
        // Agar queue use karna ho: Mail::to($to)->queue(new InterestedLeadMail($lead));
    } catch (\Throwable $e) {
        Log::error('Lead email failed', ['error' => $e->getMessage()]);
        // Email fail ho jaye to bhi user ko generic success de sakte ho,
        // ya niche error dikhana hai to yahan se 500 json bhej do.
    }

    if ($r->expectsJson()) {
        return response()->json([
            'ok' => true,
            'message' => 'Thanks! Our team will call/WhatsApp you shortly.',
        ]);
    }

    return back()->with('success','Thanks! Our team will call/WhatsApp you shortly.');
}


public function leadIndex()
{
    $leads = InterestedLead::with('package')->latest()->paginate(20);
    return view('admin.leads.index', compact('leads'));

}

public function destroy(InterestedLead $lead)
{
    $lead->delete();
    return back()->with('success', 'Lead deleted.');
}

}