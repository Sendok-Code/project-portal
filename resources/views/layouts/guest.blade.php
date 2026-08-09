<!DOCTYPE html>
<html lang="id" class="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'SIAKAD')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">try{
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "secondary": "#4338ca",
                    "on-surface": "#101827",
                    "on-surface-variant": "#4b5468",
                    "outline-variant": "#c3cadb",
                    "surface-container-lowest": "#ffffff",
                    "surface-container-low": "#e6ebf8",
                    "background": "#eef1f8",
                    "error": "#ba1a1a",
                    "error-container": "#ffdad6",
                    "on-error-container": "#93000a",
                    "primary-container": "#131b2e"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "label-md": ["Inter"],
                    "headline-lg": ["Inter"],
                    "headline-sm": ["Inter"],
                    "body-sm": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                    "label-md": ["12.5px", {"lineHeight": "1.2", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "headline-lg": ["23px", {"lineHeight": "1.25", "letterSpacing": "-0.01em", "fontWeight": "600"}],
                    "headline-sm": ["15px", {"lineHeight": "1.4", "fontWeight": "600"}],
                    "body-sm": ["12.5px", {"lineHeight": "1.5", "fontWeight": "400"}]
            }
          },
        },
      }
    }catch(_e){}</script>
</head>
<body class="min-h-screen flex items-center justify-center bg-background px-4">
<div class="w-full max-w-md">
<div class="text-center mb-8">
<h1 class="font-headline-lg text-headline-lg text-on-surface">{{ $portalName ?? 'SIAKAD' }}</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">@yield('subtitle')</p>
</div>
<div class="bg-white rounded-xl border border-outline-variant shadow-sm p-8">
@if ($errors->any())
<div class="mb-6 p-4 rounded-lg bg-error-container border border-error text-on-error-container font-body-sm text-body-sm">
    <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@yield('content')
</div>
</div>
</body>
</html>
