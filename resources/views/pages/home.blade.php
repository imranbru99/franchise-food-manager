@extends('layouts.app')
@section('title', 'Kindreddesk')
@section('meta_description', 'Addis Ababa is where Kindreddesk put Franchise Food Manager. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Restaurant</p>
<h1>Franchise Food Manager</h1>
<p>Addis Ababa is where Kindreddesk put Franchise Food Manager. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindreddesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindreddesk keeps</h2>
<p class="lede">These six books are the operating record for Franchise Food Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Franchise Food Manager</h3><p>Ticket, Table, Covers, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Franchise Food Manager</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindreddesk</h3><p>Money record, Net, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Person, Phone, Skill, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Franchise Food Manager</h3><p>Supplier, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindreddesk</h3><p>Entry, Closed, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindreddesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@franchise-food-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@franchise-food-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
