<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'PUSDIG') : config('app.name', 'PUSDIG - Puskesmas Digital Rawajitu Timur') }}
</title>

@include('partials.meta-tags')

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
