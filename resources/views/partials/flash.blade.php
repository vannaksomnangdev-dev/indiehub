@if (session('success'))
    <div class="mx-auto mt-4 max-w-6xl px-4">
        <div class="rounded-lg border border-emerald-700 bg-emerald-900/40 px-4 py-3 text-sm text-emerald-200">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="mx-auto mt-4 max-w-6xl px-4">
        <div class="rounded-lg border border-red-700 bg-red-900/40 px-4 py-3 text-sm text-red-200">
            {{ session('error') }}
        </div>
    </div>
@endif
