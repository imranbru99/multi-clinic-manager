@extends('layouts.app')
@section('title', 'Multi Clinic Manager')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Willowyard keeps Multi Clinic Manager on one screen so a healthcare team in Warsaw can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Clinic Manager</h3><p>Chart, Clinician, Fee, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Clinic Manager</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowyard</h3><p>Currency, Money note, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Station, Overtime ok, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Clinic Manager</h3><p>Supplier SKU, Last cost, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowyard</h3><p>Location, What happened, Severity, Cost impact</p></div></a></div>
</div></section>
@endsection
