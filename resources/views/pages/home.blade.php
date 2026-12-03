@extends('layouts.app')
@section('title', 'Swiftwest')
@section('meta_description', 'Swiftwest\'s Business Import is the local business record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Local business</p>
<h1>Business Import</h1>
<p>Swiftwest\'s Business Import is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swiftwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swiftwest keeps</h2>
<p class="lede">These six books are the operating record for Business Import. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Import</h3><p>Job title, Booked for, Due, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Import</h3><p>Account, Phone, City, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftwest</h3><p>Money record, Payer, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Role title, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Import</h3><p>Supplier, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftwest</h3><p>Entry, Time, Owner, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swiftwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-import.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-import.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
