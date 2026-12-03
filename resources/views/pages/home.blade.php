@extends('layouts.app')
@section('title', 'Harborpoint')
@section('meta_description', 'Cairo is where Harborpoint put Retail Chain Extra. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Cairo · Local business</p>
<h1>Retail Chain Extra</h1>
<p>Cairo is where Harborpoint put Retail Chain Extra. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborpoint keeps</h2>
<p class="lede">These six books are the operating record for Retail Chain Extra. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Chain Extra</h3><p>Job title, Booked for, Charge, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Chain Extra</h3><p>Account, Phone, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborpoint</h3><p>Reference, Chase on, Money note, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Station, Overtime ok, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Chain Extra</h3><p>Ships from, Next delivery, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborpoint</h3><p>Witness, File reference, Minutes, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-chain-extra.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-chain-extra.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
