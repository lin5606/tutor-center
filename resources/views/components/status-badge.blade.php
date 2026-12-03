@props(['status'])

@if ($status && method_exists($status, 'label') && method_exists($status, 'badgeClass'))
    <span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
@else
    <span class="badge bg-secondary">{{ $status }}</span>
@endif