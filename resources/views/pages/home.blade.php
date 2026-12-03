@extends('layouts.app')
@section('title', 'Elmbarn')
@section('meta_description', 'Open Elmbarn when the warehouse in Sydney needs Wholesale Order Manager handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sydney · Wholesale</p>
<h1>Wholesale Order Manager</h1>
<p>Open Elmbarn when the warehouse in Sydney needs Wholesale Order Manager handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmbarn keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Order Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Order Manager</h3><p>Order number, Account, Priority, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Order Manager</h3><p>Account, Contact, Priority, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmbarn</h3><p>Reference, Late fee, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sydney</h3><p>Phone, Hours this week, Active, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Order Manager</h3><p>Supplier SKU, Last cost, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmbarn</h3><p>Next step, Time, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-order-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-order-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
