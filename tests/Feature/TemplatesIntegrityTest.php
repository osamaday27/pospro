<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Livewire\Component;
use ReflectionClass;
use ReflectionMethod;
use ReflectionProperty;
use Tests\TestCase;

/**
 * فحوص ثابتة للواجهات (بدون قاعدة بيانات):
 * - كل قالب Blade يتحول إلى PHP صالح (يلتقط @if/@can/@else غير المغلقة التي لا تظهر إلا وقت التشغيل).
 * - كل زر wire:click وكل حقل wire:model في مكوّنات Livewire مربوط بدالة/خاصية موجودة فعلاً.
 */
class TemplatesIntegrityTest extends TestCase
{
    private const LIVEWIRE_BUILTINS = ['$refresh', '$set', '$toggle', '$emit', '$emitSelf', '$emitUp', '$emitTo', '$event',
        'gotoPage', 'nextPage', 'previousPage', 'setPage', 'resetPage'];

    public function test_every_blade_template_compiles_to_valid_php(): void
    {
        $broken = [];

        foreach ($this->bladeFiles() as $path) {
            $source = file_get_contents($path);
            $this->assertTrue(mb_check_encoding($source, 'UTF-8'), "Invalid UTF-8 in {$path}");

            try {
                token_get_all(Blade::compileString($source), TOKEN_PARSE);
            } catch (\ParseError $e) {
                $broken[] = $this->relative($path).': '.$e->getMessage();
            }
        }

        $this->assertSame([], $broken, "Templates with invalid PHP:\n".implode("\n", $broken));
    }

    /**
     * Livewire 2 يربط المكوّن بأول عنصر في الـ view؛ لو فيه أكثر من عنصر جذري
     * فكل الأزرار الموجودة خارج الأول لا تعمل (wire:click بلا تأثير).
     */
    public function test_every_livewire_view_has_a_single_root_element(): void
    {
        $void = ['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'source', 'track', 'wbr'];
        $broken = [];

        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views/livewire'), \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $s = file_get_contents($file->getPathname());
            $s = preg_replace(['/\{\{--.*?--\}\}/s', '/@php\b.*?@endphp/s', '/<!--.*?-->/s', '/\{\{.*?\}\}|\{!!.*?!!\}/s'], ['', '', '', 'x'], $s);
            $s = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#si', '<$1></$1>', $s);

            $depth = 0;
            $roots = 0;
            preg_match_all('#<(/?)([a-zA-Z][a-zA-Z0-9-]*)\b[^>]*?(/?)>#s', $s, $tags, PREG_SET_ORDER);
            foreach ($tags as [, $close, $tag, $self]) {
                if ($close) {
                    $depth--;

                    continue;
                }
                if ($depth === 0) {
                    $roots++;
                }
                if (! $self && ! in_array(strtolower($tag), $void, true)) {
                    $depth++;
                }
            }

            if ($roots !== 1) {
                $broken[] = $this->relative($file->getPathname())." ($roots roots)";
            }
        }

        $this->assertSame([], $broken, "Livewire views must have exactly one root element:\n".implode("\n", $broken));
    }

    /** `__('key') ?? 'نص'` لا يعمل (__() تعيد المفتاح نفسه) ⇒ يظهر للمستخدم "pos.key". استخدم trans_or() */
    public function test_no_dead_translation_fallbacks(): void
    {
        $offenders = [];
        $re = '/(?:\btrans|__)\(\s*\'[^\']+\'\s*(?:,[^)]*)?\)\s*(?:\?\?|\?:)\s*[\'"]/s';

        foreach ([app_path(), resource_path('views')] as $dir) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (str_ends_with($file->getFilename(), '.php') && $file->getFilename() !== 'helpers.php'
                    && preg_match($re, file_get_contents($file->getPathname()))) {
                    $offenders[] = $this->relative($file->getPathname());
                }
            }
        }

        $this->assertSame([], $offenders, "Use trans_or('key', 'fallback') instead of __('key') ?? 'fallback' in:\n".implode("\n", $offenders));
    }

    public function test_livewire_actions_and_models_are_wired(): void
    {
        $problems = [];

        foreach ($this->livewireComponents() as $class) {
            $view = $this->componentView($class);
            if ($view === null) {
                continue;
            }

            $rc = new ReflectionClass($class);
            $methods = array_map(fn ($m) => $m->getName(), $rc->getMethods(ReflectionMethod::IS_PUBLIC));
            $props = array_map(fn ($p) => $p->getName(), $rc->getProperties(ReflectionProperty::IS_PUBLIC));

            preg_match_all('/wire:(?:click|submit|change|keydown|keyup|blur)(?:\.[a-z.]+)?="\s*([A-Za-z_$][\w$]*)/', $view, $actions);
            foreach (array_unique($actions[1]) as $action) {
                if (! in_array($action, self::LIVEWIRE_BUILTINS, true) && ! in_array($action, $methods, true)) {
                    $problems[] = class_basename($class)." → missing method {$action}()";
                }
            }

            preg_match_all('/wire:model(?:\.[a-z0-9.]+)?="\s*([A-Za-z_]\w*)/', $view, $models);
            foreach (array_unique($models[1]) as $prop) {
                if (! in_array($prop, $props, true)) {
                    $problems[] = class_basename($class)." → missing property \${$prop}";
                }
            }
        }

        $this->assertSame([], $problems, "Broken Livewire wiring:\n".implode("\n", $problems));
    }

    /* ===================================================================== */

    private function bladeFiles(): iterable
    {
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (str_ends_with($file->getFilename(), '.blade.php')) {
                yield $file->getPathname();
            }
        }
    }

    private function livewireComponents(): iterable
    {
        $base = app_path('Http/Livewire');
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($base, \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            $class = 'App\\Http\\Livewire\\'.str_replace(['/', '.php'], ['\\', ''], str_replace('\\', '/', substr($file->getPathname(), strlen($base) + 1)));
            if (class_exists($class) && is_subclass_of($class, Component::class) && ! (new ReflectionClass($class))->isAbstract()) {
                yield $class;
            }
        }
    }

    /** محتوى الـ view الذي يعرضه المكوّن (من render() في الكلاس أو الكلاس الأب) */
    private function componentView(string $class): ?string
    {
        for ($rc = new ReflectionClass($class); $rc && $rc->getName() !== Component::class; $rc = $rc->getParentClass()) {
            if (preg_match("/view\(\s*'([^']+)'/", file_get_contents($rc->getFileName()), $m)) {
                $path = resource_path('views/'.str_replace('.', '/', $m[1]).'.blade.php');

                return is_file($path) ? file_get_contents($path) : null;
            }
        }

        return null;
    }

    private function relative(string $path): string
    {
        return str_replace([base_path().DIRECTORY_SEPARATOR, '\\'], ['', '/'], $path);
    }
}
