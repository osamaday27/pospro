/**
 * تحميل مكتبات القالب عند الحاجة فقط.
 *
 * النسخة الأصلية كانت:
 *  - تختبر NodeList (دائماً truthy) فتحمّل المكتبات في كل صفحة.
 *  - تستخدم مسارات نسبية (assets/libs/...) فتتحول تحت بادئة اللغة إلى /ar/assets/... وتعطي 404.
 * الآن: المسار مبني على موقع هذا الملف نفسه، وكل مكتبة تُحمّل فقط لو الصفحة تستخدمها.
 * (document.write مطلوب هنا لأن app.js يعتمد على وجود المكتبات قبل تنفيذه.)
 */
(function () {
    var self = document.currentScript && document.currentScript.src;
    var base = self ? self.replace(/js\/plugins\.js(\?.*)?$/, '') : '/assets/';

    var libs = [
        { selector: '[toast-list]', src: 'libs/toastify-js/src/toastify.js' },
        { selector: '[data-choices]', src: 'libs/choices.js/public/assets/scripts/choices.min.js' },
        { selector: '[data-provider]', src: 'libs/flatpickr/flatpickr.min.js' },
    ];

    libs.forEach(function (lib) {
        if (document.querySelectorAll(lib.selector).length > 0) {
            document.write('<script src="' + base + lib.src + '"><\/script>');
        }
    });
})();
