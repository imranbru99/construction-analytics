@extends('layouts.app')
@section('title', 'Sableforge')
@section('meta_description', 'Open Sableforge when the site in Berlin needs Construction Analytics handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Construction</p>
<h1>Construction Analytics</h1>
<p>Open Sableforge when the site in Berlin needs Construction Analytics handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sableforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sableforge keeps</h2>
<p class="lede">These six books are the operating record for Construction Analytics. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Analytics</h3><p>Job code, Site, Percent done, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Analytics</h3><p>Account, Contact, City, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sableforge</h3><p>Payer, Net, Paid, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Role title, Phone, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Analytics</h3><p>Item, Lead days, Preferred, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sableforge</h3><p>Witness, File reference, Cost impact, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sableforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-analytics.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-analytics.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
