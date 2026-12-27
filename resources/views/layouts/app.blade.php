<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Restaurant') | Restaurant</title>
    <style>
        :root { color-scheme: light; font-family: system-ui, sans-serif; color: #24231f; background: #f7f5f0; }
        * { box-sizing: border-box; }
        body { margin: 0; }
        header { background: #263b32; color: #fff; }
        nav, main { width: min(1100px, calc(100% - 32px)); margin: auto; }
        nav { min-height: 64px; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
        nav a { color: #fff; text-decoration: none; }
        nav .brand { font-size: 1.15rem; font-weight: 700; margin-right: auto; }
        nav form { display: inline; }
        nav button { color: #fff; background: transparent; border: 0; padding: 0; font: inherit; cursor: pointer; }
        main { padding: 32px 0 56px; }
        h1, h2 { color: #263b32; }
        a { color: #28614b; }
        .card, table { background: #fff; border: 1px solid #e6e1d7; border-radius: 10px; }
        .card { padding: 20px; margin: 16px 0; }
        table { width: 100%; border-collapse: collapse; overflow: hidden; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #ece8e0; vertical-align: top; }
        th { background: #efede7; }
        tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .button, button { display: inline-block; border: 0; border-radius: 6px; padding: 9px 13px; background: #28614b; color: white; text-decoration: none; cursor: pointer; font: inherit; }
        .button.secondary { background: #68746d; }
        .button.danger, button.danger { background: #a63c32; }
        input, select, textarea { width: 100%; max-width: 520px; padding: 9px; border: 1px solid #c9c4b8; border-radius: 5px; font: inherit; }
        label { display: block; margin: 14px 0 5px; font-weight: 600; }
        .inline { display: inline; }
        .notice { padding: 12px 15px; border-radius: 6px; margin-bottom: 16px; background: #e5f4e9; }
        .notice.error { background: #fce9e6; color: #76281f; }
        .field-error { color: #a63c32; font-size: .9rem; }
        .muted { color: #68675f; }
        .price { font-weight: 700; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 14px; }
        .narrow { max-width: 600px; }
        @media (max-width: 600px) { nav { padding: 12px 0; gap: 12px; } th, td { padding: 9px 7px; } }
    </style>
</head>
<body>
<header>
    <nav>
        <a class="brand" href="{{ route('home') }}">Restaurant</a>
        <a href="{{ route('menuitems.index') }}">Menu</a>
        <a href="{{ route('sections.index') }}">Sections</a>
        @auth('customer')
            <a href="{{ route('cart.index') }}">Cart</a>
            <a href="{{ route('orders.customer.index') }}">My orders</a>
            <a href="{{ route('customers.me') }}">Account</a>
            <form method="POST" action="{{ route('customers.logout') }}">@csrf<button>Log out</button></form>
        @else
            <a href="{{ route('customers.login') }}">Customer login</a>
            <a href="{{ route('customers.register') }}">Register</a>
        @endauth
        @auth('employee')
            @if (auth('employee')->user()->role === 'admin')
                <a href="{{ route('employees.index') }}">Employees</a>
            @endif
            <a href="{{ route('orders.employee.index') }}">Orders</a>
            <form method="POST" action="{{ route('employee.logout') }}">@csrf<button>Staff log out</button></form>
        @else
            <a href="{{ route('employee.login') }}">Staff login</a>
        @endauth
    </nav>
</header>
<main>
    @if (session('success'))<div class="notice">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="notice error">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="notice error">
            <strong>Please correct the following:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
