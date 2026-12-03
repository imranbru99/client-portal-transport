@extends('layouts.app')
@section('title', 'Goldenline')
@section('meta_description', 'Client Portal Transport is the operating desk Goldenline uses in London for transport work: customers, stock, money, and the people on the fleet.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Transport</p>
<h1>Client Portal Transport</h1>
<p>Client Portal Transport is the operating desk Goldenline uses in London for transport work: customers, stock, money, and the people on the fleet.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenline keeps</h2>
<p class="lede">These six books are the operating record for Client Portal Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Client Portal Transport</h3><p>Unit, Plate, Delivered, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Client Portal Transport</h3><p>Account, Contact, Credit ok, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenline</h3><p>Money record, Payer, Issued, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Role title, Hourly rate, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Client Portal Transport</h3><p>Supplier, Item, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenline</h3><p>Entry, Happened, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@client-portal-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@client-portal-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
