<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title inertia>UrbanRide - Smart City Transit Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
      rel="stylesheet"
    />
    @viteReactRefresh
    @vite(['frontend/app.css', 'frontend/app.tsx'])
    @inertiaHead
  </head>
  <body class="min-h-full flex flex-col font-sans">
    @inertia
  </body>
</html>
