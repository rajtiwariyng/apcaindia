<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin roles & permissions (custom, 2026-12-07).
 *
 * Permissions are "module.action" strings (e.g. blogs.edit, enquiries.download) stored per role in
 * admin_role_permissions; users.role_id points at admin_roles. The Super Admin role (is_system = 1)
 * always has every permission. Schema: database/schema/2026-12-07_admin_roles.sql.
 *
 * Every authenticated admin request is mapped to one permission by its path (ROUTES below) in the
 * admin.can middleware, so a missing check cannot be forgotten in a controller. An admin path that
 * matches nothing is refused for everyone except Super Admin (tests/Feature/Admin/AdminRolesTest
 * fails when a route is not mapped).
 *
 * If the roles schema is not installed yet, everyone keeps full access (the behaviour before roles).
 */
class AdminAccess
{
    /** module key => [label, actions] (order = order on the role screen) */
    public const MODULES = [
        'enquiries' => ['Enquiries / Leads', ['view', 'download']],
        'home' => ['Home page (slider, programs, banners, student section)', ['view', 'edit', 'delete']],
        'blogs' => ['Blogs & categories', ['view', 'edit', 'delete']],
        'news' => ['News & Events', ['view', 'edit', 'delete']],
        'gallery' => ['Gallery', ['view', 'edit', 'delete']],
        'faqs' => ['FAQs', ['view', 'edit', 'delete']],
        'pages' => ['Pages', ['view', 'edit', 'delete']],
        'courses' => ['Courses (pages, modules, flyers, intake calendar)', ['view', 'edit', 'delete']],
        'people' => ['People & partners (chefs, alumni, testimonials, partners, brands)', ['view', 'edit', 'delete']],
        'international' => ['International (programs, content, pages)', ['view', 'edit', 'delete']],
        'seo' => ['SEO (titles & descriptions)', ['view', 'edit']],
        'users' => ['Users & roles', ['view', 'edit', 'delete']],
    ];

    public const ACTION_LABELS = ['view' => 'View', 'edit' => 'Add / Edit', 'delete' => 'Delete', 'download' => 'Download'];

    /**
     * Path (without the leading "admin/") => module. First match wins. The action is derived from the
     * path in actionFor(). Every route in routes/admin.php inside the auth group must match one line.
     */
    private const ROUTES = [
        '#^dashboard$#' => '*',
        '#^account(/save)?$#' => '*',
        '#^contact-download#' => 'enquiries:download',
        '#^contactus#' => 'enquiries',
        '#^(users|roles)(/|$)#' => 'users',
        '#^(blog|blogcategory)(/|_status|$)#' => 'blogs',
        '#^(addbloginfo|deleteblogdata|deleteblog)$#' => 'blogs',
        '#^news(/|_status|$)|^deletenews$#' => 'news',
        '#^gallery(/|_status|$)|^deletephotogallery$#' => 'gallery',
        '#^faqs(/|_status|$)|^deletefaqs$#' => 'faqs',
        '#^pages(/|_status|$)|^deletepages$#' => 'pages',
        '#^seo(/|$)#' => 'seo',
        '#^(homeslider|homeslidercontent|homeprogram|bannervideo|studentsection)(/|_status|$)#' => 'home',
        '#^delete(homeslider|homeprogram|bannervideo|studentsection)$#' => 'home',
        '#^(coursepage|coursemodule|pdf|intakecalender)(/|_status|$)|^deletepdf$#' => 'courses',
        '#^(testimonial|placementpartners|supportingbrands|alumni|chefeducators)(/|_status|$)#' => 'people',
        '#^delete(testimonialdata|placementpartnersdata|supportingbrands|alumni|chefeducators)$#' => 'people',
        '#^(intprogram|intcontent|intprogrampage)(/|_status|$)|^delete(intprogram|intprogrampage)$#' => 'international',
    ];

    private static ?object $user = null;

    private static bool $userLoaded = false;

    private static ?array $permissions = null;

    private static ?bool $installed = null;

    /** Permission needed for an admin path ("admin/blog/bloglisting" or "blog/bloglisting"); '*' = any admin; null = unmapped. */
    public static function permissionForPath(string $path): ?string
    {
        $p = preg_replace('#^/?admin/#', '', trim($path, '/'));
        foreach (self::ROUTES as $re => $target) {
            if (preg_match($re, $p)) {
                if ($target === '*') {
                    return '*';
                }
                [$module, $action] = array_pad(explode(':', $target), 2, null);

                return $module.'.'.($action ?? self::actionFor($p));
            }
        }

        return null;
    }

    private static function actionFor(string $p): string
    {
        if (str_starts_with($p, 'delete') || preg_match('#/delete$#', $p)) {
            return 'delete';
        }
        if (str_contains($p, 'status') || preg_match('#(create|addupdate|addbloginfo|/save|/store|/update)#', $p)) {
            return 'edit';
        }

        return 'view';
    }

    /** Roles schema present on this database? */
    public static function installed(): bool
    {
        return self::$installed ??= Schema::hasTable('admin_roles') && Schema::hasColumn('users', 'role_id');
    }

    /** The logged-in admin (users row + role_slug, role_name, role_system), or null. */
    public static function user(): ?object
    {
        if (! self::$userLoaded) {
            self::$userLoaded = true;
            $id = session('sessionadmin')['userid'] ?? null;
            if ($id !== null) {
                $q = DB::table('users')->where('users.id', $id);
                if (self::installed()) {
                    $q->leftJoin('admin_roles', 'admin_roles.id', '=', 'users.role_id')
                        ->select('users.*', 'admin_roles.slug as role_slug', 'admin_roles.name as role_name', 'admin_roles.is_system as role_system');
                }
                self::$user = $q->first();
            }
        }

        return self::$user;
    }

    public static function isSuperAdmin(): bool
    {
        if (! self::installed()) {
            return true;
        }
        $u = self::user();

        return $u !== null && (int) ($u->role_system ?? 0) === 1;
    }

    /** Can the logged-in admin do $permission ("blogs.edit")? '*' = any logged-in admin. */
    public static function can(string $permission): bool
    {
        if ($permission === '*' || self::isSuperAdmin()) {
            return self::user() !== null || ! self::installed();
        }
        if (self::$permissions === null) {
            $u = self::user();
            self::$permissions = ($u && $u->role_id)
                ? DB::table('admin_role_permissions')->where('role_id', $u->role_id)->pluck('permission')->all()
                : [];
        }

        return in_array($permission, self::$permissions, true);
    }

    /** Can the admin see at least one module (for section headers etc.). */
    public static function canAny(array $permissions): bool
    {
        foreach ($permissions as $p) {
            if (self::can($p)) {
                return true;
            }
        }

        return false;
    }

    /** All permission keys in screen order. */
    public static function allPermissions(): array
    {
        $out = [];
        foreach (self::MODULES as $module => [, $actions]) {
            foreach ($actions as $a) {
                $out[] = $module.'.'.$a;
            }
        }

        return $out;
    }

    /** Body classes that hide add/edit/delete controls on the current page when not allowed. */
    public static function bodyClassFor(string $permission): string
    {
        if ($permission === '*' || ! str_contains($permission, '.')) {
            return '';
        }
        $module = explode('.', $permission)[0];
        $classes = [];
        if (! self::can($module.'.edit')) {
            $classes[] = 'admin-no-edit';
        }
        if (! self::can($module.'.delete')) {
            $classes[] = 'admin-no-delete';
        }

        return implode(' ', $classes);
    }

    /** For tests: forget the per-request cache. */
    public static function flush(): void
    {
        self::$user = null;
        self::$userLoaded = false;
        self::$permissions = null;
        self::$installed = null;
    }

    public static function isAjax(Request $request): bool
    {
        return $request->ajax() || $request->isMethod('post') || $request->wantsJson();
    }
}
