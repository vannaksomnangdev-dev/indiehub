@php $filled = (int) round($rating); @endphp
<span class="text-amber-400" aria-label="{{ $filled }} out of 5 stars">{{ str_repeat('★', $filled) }}{{ str_repeat('☆', 5 - $filled) }}</span>
