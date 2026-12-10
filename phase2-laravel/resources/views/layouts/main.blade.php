<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Inventory') · Stockroom</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"><script src="{{ asset('js/inventory.js') }}" defer></script></head>
<body><header class="site-header"><a class="brand" href="{{ route('products.index') }}"><span class="brand-icon">S</span> Stockroom <small>Inventory Manager</small></a>
<nav aria-label="Main navigation"><a href="{{ route('products.index') }}" @class(['active'=>request()->routeIs('products.*')])>Products</a><a href="{{ route('suppliers.index') }}" @class(['active'=>request()->routeIs('suppliers.*')])>Suppliers</a>
<a href="{{ route('profile.edit') }}" class="user-name">{{ auth()->user()->name }}</a><span class="badge">{{ auth()->user()->role }}</span>
<form method="POST" action="{{ route('logout') }}">@csrf<button class="button secondary">Log out</button></form></nav></header>
<main class="container"><x-flash/>@yield('content')</main><footer class="site-footer">Stockroom · SENG 494 <span>Laravel / Phase 2</span></footer></body></html>