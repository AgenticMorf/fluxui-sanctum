<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Test' }}</title>
</head>
<body>
@livewireScripts
@fluxScripts
{{ $slot }}
</body>
</html>
