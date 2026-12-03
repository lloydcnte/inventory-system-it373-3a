<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'School Supplies Inventory')</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
</head>
<body>
    <header class="topbar">
        <nav class="container">
            <ul>
                <li><strong>✏️ School Supplies Inventory</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('items.index') }}">Items</a></li>
                <li><a href="{{ route('items.create') }}">Add Item</a></li>
            </ul>
        </nav>
    </header>
    <main class="container">
        @if (session('success'))
            <article class="notice">{{ session('success') }}</article>
        @endif
        @yield('content')
    </main>
</body>
</html>
