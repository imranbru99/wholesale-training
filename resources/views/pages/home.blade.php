@extends('layouts.app')
@section('title', 'Silverdock')
@section('meta_description', 'Penang is where Silverdock put Wholesale Training. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Wholesale</p>
<h1>Wholesale Training</h1>
<p>Penang is where Silverdock put Wholesale Training. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Training. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Training</h3><p>Order number, Account, Location, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Training</h3><p>Account, Contact, Location, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverdock</h3><p>Reference, Receipt sent, Currency, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Phone, Hired, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Training</h3><p>Tax number, Pack quantity, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverdock</h3><p>Owner, Location, Witness, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-training.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-training.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
