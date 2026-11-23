<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('company.name'))</title>
    <meta name="description" content="{{ config('company.description') }}">
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://images.unsplash.com">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-neutral-800 antialiased">
    <x-web.navbar
        :menu="config('company.menu')"
        :business-lines="$businessGroups"
        :company-name="config('company.name')" />
    <main>
        @yield('content')
    </main>
    <x-web.footer
        :company-name="config('company.name')"
        :tagline="config('company.tagline')"
        :menu="config('company.footer_menu')"
        :address="$contact['address']"
        :maps-url="$contact['maps_url']"
        :phone="$contact['phone']"
        :phone-link="$contact['phone_link']"
        :email="$contact['email']" />
</body>
</html>