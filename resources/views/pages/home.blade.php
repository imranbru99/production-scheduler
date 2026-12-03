@extends('layouts.app')
@section('title', 'Summithouse')
@section('meta_description', 'For manufacturing in Oslo, Summithouse uses Production Scheduler instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Manufacturing</p>
<h1>Production Scheduler</h1>
<p>For manufacturing in Oslo, Summithouse uses Production Scheduler instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Summithouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Summithouse keeps</h2>
<p class="lede">These six books are the operating record for Production Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Scheduler</h3><p>Work order, Batch, Good quantity, Unit cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Scheduler</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summithouse</h3><p>Money record, Money state, Reference, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Role title, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Scheduler</h3><p>Item, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summithouse</h3><p>Location, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Summithouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@production-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@production-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
