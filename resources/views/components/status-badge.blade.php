# Hiện nhãn màu cho các Enum trạng thái
@props(['status'])

<span {{ $attributes->class(['badge', $status->badgeClass()]) }}>
    {{ $status->label() }}
</span>