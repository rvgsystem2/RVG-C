<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin ke pages par login aur permission, dono zaroori.
 *
 * Permission ke naam wahi hain jo admin menu (layouts/navigation.blade.php) mein hain,
 * isliye jise menu mein link dikhta hai uska kaam pehle jaisa chalta hai. Super Admin ko sab khula hai.
 */
class ProtectAdminArea
{
    /** route ka naam => permission. Pehla match lagta hai. */
    private const RULES = [
        'contact.index' => 'view contact',
        'contact.delete' => 'view contact',
        'purchases.*' => 'view payment',
        'paylink.index' => 'view payment',
        'paylink.create' => 'view payment',
        'paylink.store' => 'view payment',
        'paylink.edit' => 'view payment',
        'paylink.update' => 'view payment',
        'paylink.destroy' => 'view payment',
        'leads.*' => 'view leads',
        'admin.leads.*' => 'view leads',
        'applications.*' => 'view careers',
        'careers.*' => 'view careers',
        'product.*' => 'view products',
        'blog-category.*' => 'view blogcategory',
        'blog.*' => 'view blog',
        'seo.*' => 'view seo',
        'package-categories.*' => 'view packagecategory',
        'package_media.*' => 'view packages',
        'package_faqs.*' => 'view packages',
        'package.*' => 'view packages',
        'packageshow' => 'view packages',
        'banner.*' => 'view banners',
        'about.*' => 'view about',
        'service-category.*' => 'view ServiceCategory',
        'service-detail.*' => 'view serviceDetails',
        'projects.*' => 'view projects',
        'team.*' => 'view teams',
        'testimonials.*' => 'view testimonials',
        'permission.create' => 'create permission',
        'permission.store' => 'create permission',
        'permission.edit' => 'edit permission',
        'permission.update' => 'edit permission',
        'permission.delete' => 'delete permission',
        'role.create' => 'create roles',
        'role.store' => 'create roles',
        'role.edit' => 'edit roles',
        'role.update' => 'edit roles',
        'role.delete' => 'delete roles',
        'user.create' => 'create users',
        'user.store' => 'create users',
        'user.edit' => 'edit users',
        'user.update' => 'edit users',
        'user.delete' => 'delete users',
        'user.permission.form' => 'assign permissions user',
        'user.assign-permission' => 'assign permissions user',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        foreach (self::RULES as $name => $permission) {
            if (! $request->routeIs($name)) {
                continue;
            }

            if (! $request->user()) {
                return $request->expectsJson()
                    ? response()->json(['message' => 'Unauthenticated.'], 401)
                    : redirect()->guest(route('login'));
            }

            abort_unless($request->user()->can($permission), 403);
            break;
        }

        return $next($request);
    }
}
