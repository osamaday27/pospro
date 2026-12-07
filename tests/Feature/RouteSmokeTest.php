<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Tests\Concerns\BuildsPosFixtures;
use Tests\TestCase;

/**
 * يفتح كل صفحة GET بدون باراميترات إجبارية كمدير نظام ويتأكد أنها لا تنهار.
 * يلتقط أخطاء الـ views (متغيرات/مسارات/أعمدة غير موجودة) قبل أن يراها المستخدم.
 */
class RouteSmokeTest extends TestCase
{
    use BuildsPosFixtures;
    use RefreshDatabase;

    public function test_every_parameterless_page_renders_for_super_admin(): void
    {
        $this->seedSecurity();
        $this->actingAs($this->userWithRole('super_admin'));

        $skip = ['logout', 'login', 'password.request', 'password.reset', 'password.confirm', 'password.email', 'password.update'];

        $routes = collect(app('router')->getRoutes()->getRoutes())
            ->filter(fn (Route $r) => in_array('GET', $r->methods(), true))
            ->filter(fn (Route $r) => $r->getName() && ! in_array($r->getName(), $skip, true))
            ->filter(fn (Route $r) => ! str_starts_with($r->getName(), 'livewire.') && ! str_starts_with($r->getName(), 'ignition.') && ! str_starts_with($r->getName(), 'sanctum.'))
            ->filter(fn (Route $r) => ! preg_match('/\{(?!locale)[a-z_]+\}/', $r->uri()));

        $this->assertNotEmpty($routes);

        $failures = [];
        $redirector = app('redirect');
        foreach ($routes as $route) {
            // Livewire يستبدل الـ redirector أثناء الطلب؛ في الاختبار نعيده لأن الحاوية مشتركة بين الطلبات
            app()->instance('redirect', $redirector);
            \Livewire\Features\SupportRedirects::$redirectorCacheStack = [];

            $status = $this->get('/' . ltrim(str_replace('{locale}', 'ar', $route->uri()), '/'))->getStatusCode();
            if ($status >= 500) {
                $failures[] = "{$route->getName()} ({$route->uri()}) => {$status}";
            }
        }

        $this->assertSame([], $failures, "Pages that crashed:\n" . implode("\n", $failures));
    }
}
