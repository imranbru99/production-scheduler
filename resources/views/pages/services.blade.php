@extends('layouts.app')
@section('title', 'Production Scheduler')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For manufacturing in Oslo, Summithouse uses Production Scheduler instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Production Scheduler</h3><p>Work order, Batch, Good quantity, Unit cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Production Scheduler</h3><p>Account, Contact, City, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Summithouse</h3><p>Money record, Money state, Reference, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Role title, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Production Scheduler</h3><p>Item, Supplier SKU, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Summithouse</h3><p>Location, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
@endsection
