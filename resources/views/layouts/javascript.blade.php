{{-- jQuery أولاً ومرة واحدة فقط: تحميله مرتين كان يمسح أي إضافات مسجّلة عليه --}}
<script src="{{ asset('assets/js/datatable/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ asset('assets/js/plugins.js') }}?v={{ filemtime(public_path('assets/js/plugins.js')) }}"></script>
<script src="{{ asset('assets/plugins/notify/js/notifIt.js') }}"></script>
<script src="{{ asset('assets/libs/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>

@php
    // رسائل الجلسة القديمة (add / error_system / warning_system)
    $legacyFlashes = array_filter([
        'success' => session('add'),
        'error' => session('error_system'),
        'warning' => session('warning_system'),
    ]);
@endphp
<script>
    (function () {
        const flashes = @json($legacyFlashes);
        Object.entries(flashes).forEach(([type, msg]) => {
            if (window.notif) notif({ msg, type });
        });

        // إشعار عام قابل للاستدعاء من أي مكوّن Livewire: dispatchBrowserEvent('toast', {type, text})
        window.addEventListener('toast', (e) => {
            const { type = 'success', text = '' } = e.detail || {};
            if (window.Swal) {
                Swal.fire({ toast: true, position: 'top-end', icon: type, title: text, timer: 2500, showConfirmButton: false });
            }
        });
    })();
</script>
