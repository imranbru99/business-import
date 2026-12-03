@extends('layouts.app')
@section('title', 'Business Import')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Swiftwest\'s Business Import is the local business record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Import</h3><p>Job title, Booked for, Due, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Import</h3><p>Account, Phone, City, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swiftwest</h3><p>Money record, Payer, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Person, Role title, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Import</h3><p>Supplier, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swiftwest</h3><p>Entry, Time, Owner, Witness</p></div></a></div>
</div></section>
@endsection
