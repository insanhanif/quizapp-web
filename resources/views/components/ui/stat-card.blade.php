@props([
'title',
'value',
'icon',
'color' => 'primary'
])

<div class="col-lg-6 col-md-6">
    <div class="card stat-card dashboard-hover h-100 shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-semibold text-muted mb-3">
                        {{ $title }}
                    </h5>
                    <h1 class="display-4 fw-bold text-{{ $color }} stat-value mb-0">
                        {{ $value }}
                    </h1>
                </div>

                <div class="stat-icon bg-{{ $color }} d-flex align-items-center justify-content-center rounded-4">
                    <i class="bi {{ $icon }} fs-1 text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>