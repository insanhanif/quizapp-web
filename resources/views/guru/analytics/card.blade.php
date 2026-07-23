<div class="card shadow-sm border-0 h-100">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <p class="text-muted mb-2">{{ $title }}</p>
            <h2 class="fw-bold mb-0">{{ $value }}</h2>
        </div>

        <div
            class="rounded-4 bg-{{ $color }} text-white d-flex justify-content-center align-items-center"
            style="width: 70px; height: 70px;">
            <i class="bi {{ $icon }} fs-2"></i>
        </div>
    </div>
</div>