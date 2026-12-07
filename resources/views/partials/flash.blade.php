{{-- رسائل النجاح / الخطأ القادمة من الخادم (session flash) --}}
@foreach (['success' => ['success', 'mdi-check-circle-outline'], 'error' => ['danger', 'mdi-alert-circle-outline']] as $key => [$type, $icon])
    @if (session()->has($key))
        <div class="alert alert-{{ $type }} alert-dismissible fade show mb-3" role="alert">
            <i class="mdi {{ $icon }} me-2"></i>{{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@endforeach
