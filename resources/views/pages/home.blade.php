@extends('layouts.app')
@section('title', 'Willowyard')
@section('meta_description', 'Willowyard keeps Multi Clinic Manager on one screen so a healthcare team in Warsaw can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Healthcare</p>
<h1>Multi Clinic Manager</h1>
<p>Willowyard keeps Multi Clinic Manager on one screen so a healthcare team in Warsaw can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Willowyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Willowyard keeps</h2>
<p class="lede">These six books are the operating record for Multi Clinic Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Clinic Manager</h3><p>Chart, Clinician, Fee, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Clinic Manager</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Willowyard</h3><p>Currency, Money note, Issued, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Station, Overtime ok, Crew note, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Clinic Manager</h3><p>Supplier SKU, Last cost, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Willowyard</h3><p>Location, What happened, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Willowyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-clinic-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-clinic-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
