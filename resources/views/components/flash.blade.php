{{-- resources/views/components/flash.blade.php --}}
@php
    // Récupérer les messages en session
    $success = session('success');
    $error   = session('error') ?? session('danger');
    $info    = session('info');
@endphp

<div class="space-y-3 mb-4">
    {{-- Message de succès --}}
    @if ($success)
        <div class="rounded-md border border-emerald-300/60 bg-emerald-50 text-emerald-900 px-4 py-3">
            <div class="font-medium">✅ Succès</div>
            <div class="text-sm">{{ $success }}</div>
        </div>
    @endif

    {{-- Message d’erreur --}}
    @if ($error)
        <div class="rounded-md border border-red-300/60 bg-red-50 text-red-900 px-4 py-3">
            <div class="font-medium">❌ Erreur</div>
            <div class="text-sm">{{ $error }}</div>
        </div>
    @endif

    {{-- Message d’info --}}
    @if ($info)
        <div class="rounded-md border border-sky-300/60 bg-sky-50 text-sky-900 px-4 py-3">
            <div class="font-medium">ℹ️ Info</div>
            <div class="text-sm">{{ $info }}</div>
        </div>
    @endif

    {{-- Erreurs de validation (formulaires) --}}
    @if ($errors->any())
        <div class="rounded-md border border-amber-300/60 bg-amber-50 text-amber-900 px-4 py-3">
            <div class="font-medium">⚠️ Corrige les erreurs suivantes :</div>
            <ul class="mt-2 list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
