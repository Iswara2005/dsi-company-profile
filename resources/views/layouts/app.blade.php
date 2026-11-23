<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head')
</head>
<body class="bg-neutral-200 font-sans text-neutral-800 antialiased">

    <x-ui.flash-message />

    <x-admin.sidebar :menu="config('admin.menu')" :company-name="config('company.name')" />

    <div class="lg:pl-64">
        <x-admin.topbar :company-name="config('company.name')" />

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-10 lg:py-10">
            @yield('content')
        </main>
    </div>

</body>
</html>