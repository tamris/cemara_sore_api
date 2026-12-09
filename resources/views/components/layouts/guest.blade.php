<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $shopName = \App\Models\Setting::first()?->shop_name ?? 'Cemara Sore';
    @endphp
    <title>{{ $title ?? 'Masuk — ' . $shopName }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/cemara-sore-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <script>
        (function() {
            try {
                document.documentElement.classList.toggle('dark', localStorage.getItem('darkMode') === 'true');
            } catch (e) {}
        })();
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
    </style>

    @livewireStyles
</head>

<body class="h-full bg-[#F7F7F5] dark:bg-[#0D1110] text-stone-900 dark:text-stone-100 antialiased transition-colors duration-200"
      x-data="{
          darkMode: localStorage.getItem('darkMode') === 'true',
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('darkMode', this.darkMode);
              document.documentElement.classList.toggle('dark', this.darkMode);
          }
      }"
      x-init="
          document.documentElement.classList.toggle('dark', darkMode);
          $watch('darkMode', val => document.documentElement.classList.toggle('dark', val));
      ">

    {{ $slot }}

    @livewireScripts
</body>

</html>
