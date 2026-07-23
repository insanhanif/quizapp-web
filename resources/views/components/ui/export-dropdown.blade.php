@props([
'excelRoute',
'pdfRoute',
'routeParams' => [],
])

<div class="dropdown">
    <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-download me-2"></i> Export
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 user-menu">
        <li>
            <a class="dropdown-item" href="{{ route($excelRoute, $routeParams ?? []) }}">
                <i class="bi bi-file-earmark-excel text-success me-2"></i> Export Excel
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ route($pdfRoute, $routeParams ?? []) }}">
                <i class="bi bi-file-earmark-pdf text-danger me-2"></i> Export PDF
            </a>
        </li>
    </ul>
</div>