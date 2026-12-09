@php
    $badgeClasses = match ($status) {
        'approved', 'published' => 'border-emerald-700 bg-emerald-900/40 text-emerald-200',
        'rejected' => 'border-red-700 bg-red-900/40 text-red-200',
        default => 'border-amber-700 bg-amber-900/40 text-amber-200',
    };
@endphp
<span class="inline-block rounded-full border px-2 py-0.5 text-xs font-semibold {{ $badgeClasses }}">{{ ucfirst($status) }}</span>
