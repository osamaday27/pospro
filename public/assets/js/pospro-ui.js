/**
 * PosPro UI helpers
 *
 * ensureReadableTitles(): يضمن أن عناوين الصفحات مقروءة دائماً —
 * يقيس لون الخلفية الفعلية خلف كل عنوان (بما فيها الـ gradients) ويجعل العنوان
 * أبيض على الخلفيات الداكنة أو داكناً على الفاتحة، وذلك فقط عندما يكون التباين الحالي غير كافٍ.
 */
(function () {
    'use strict';

    var DARK_TEXT = '#0f172a';
    var LIGHT_TEXT = '#ffffff';
    var MIN_CONTRAST = 3; // WCAG للنصوص الكبيرة / العناوين
    var SELECTOR = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        '[class*="title"]', '[class*="subtitle"]', '[class$="-sub"]', '[class*="-sub "]',
    ].join(',');

    function parseColors(str) {
        var out = [];
        var re = /rgba?\(([^)]+)\)/g;
        var m;
        while ((m = re.exec(str || '')) !== null) {
            var p = m[1].split(',').map(function (v) { return parseFloat(v); });
            out.push({ r: p[0], g: p[1], b: p[2], a: p.length > 3 ? p[3] : 1 });
        }
        return out;
    }

    function luminance(c) {
        var ch = [c.r, c.g, c.b].map(function (v) {
            v /= 255;
            return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * ch[0] + 0.7152 * ch[1] + 0.0722 * ch[2];
    }

    function contrast(l1, l2) {
        var a = Math.max(l1, l2), b = Math.min(l1, l2);
        return (a + 0.05) / (b + 0.05);
    }

    function blend(top, under) {
        return {
            r: top.r * top.a + under.r * (1 - top.a),
            g: top.g * top.a + under.g * (1 - top.a),
            b: top.b * top.a + under.b * (1 - top.a),
            a: 1,
        };
    }

    /**
     * لون الخلفية الفعلي خلف العنصر: نجمع طبقات كل الأسلاف (لون الخلفية + متوسط ألوان التدرّج الخطي)
     * ثم ندمجها بالشفافية بدءاً من خلفية الصفحة. التدرّجات الدائرية (radial) زخرفية فنتجاهلها.
     */
    function backgroundLuminance(el) {
        var layers = [];
        for (var node = el; node && node !== document.documentElement; node = node.parentElement) {
            var cs = getComputedStyle(node);
            var linear = (cs.backgroundImage.match(/linear-gradient\([^)]*(\([^)]*\)[^)]*)*\)/g) || []).join(' ');
            var stops = parseColors(linear);
            if (stops.length) {
                var avg = stops.reduce(function (s, c) {
                    return { r: s.r + c.r / stops.length, g: s.g + c.g / stops.length, b: s.b + c.b / stops.length, a: s.a + c.a / stops.length };
                }, { r: 0, g: 0, b: 0, a: 0 });
                layers.push(avg);
            }
            var bg = parseColors(cs.backgroundColor)[0];
            if (bg && bg.a > 0) layers.push(bg);
            if ((bg && bg.a >= 1) || (stops.length && layers[layers.length - 1].a >= 1)) break; // طبقة معتمة: ما تحتها لا يظهر
        }

        var color = { r: 255, g: 255, b: 255, a: 1 }; // خلفية الصفحة
        for (var i = layers.length - 1; i >= 0; i--) color = blend(layers[i], color);
        return luminance(color);
    }

    function ensureReadableTitles(root) {
        var scope = (root && root.querySelectorAll) ? root : document.querySelector('.page-content');
        if (!scope) return;

        scope.querySelectorAll(SELECTOR).forEach(function (el) {
            if (!el.offsetParent || el.closest('.btn, .badge, .dropdown-menu, .modal, .form-label, label, th, td')) return;

            var text = parseColors(getComputedStyle(el).color)[0];
            if (!text) return;

            var bgL = backgroundLuminance(el);
            if (contrast(luminance(text), bgL) >= MIN_CONTRAST) return;

            var white = contrast(1, bgL);
            var dark = contrast(luminance({ r: 15, g: 23, b: 42 }), bgL);
            el.style.setProperty('color', white >= dark ? LIGHT_TEXT : DARK_TEXT, 'important');
        });
    }

    /** نسبة تباين لون نص العنصر مع خلفيته الفعلية (للفحص والتشخيص) */
    function contrastOf(el) {
        var text = parseColors(getComputedStyle(el).color)[0];
        return text ? contrast(luminance(text), backgroundLuminance(el)) : null;
    }

    window.PosProUI = { ensureReadableTitles: ensureReadableTitles, contrastOf: contrastOf };

    document.addEventListener('DOMContentLoaded', function () { ensureReadableTitles(); });

    // بعد كل تحديث من Livewire (الهيدرات داخل المكوّنات يُعاد رسمها)
    document.addEventListener('livewire:load', function () {
        if (window.Livewire && window.Livewire.hook) {
            window.Livewire.hook('message.processed', function (message, component) {
                ensureReadableTitles(component && component.el ? component.el : null);
            });
        }
    });
})();
