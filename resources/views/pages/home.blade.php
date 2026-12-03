@extends('layouts.app')
@section('title', 'Junipermill')
@section('meta_description', 'In Addis Ababa, Junipermill runs Audit Log Hotel as the daily book of the hotel, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Hospitality</p>
<h1>Audit Log Hotel</h1>
<p>In Addis Ababa, Junipermill runs Audit Log Hotel as the daily book of the hotel, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Junipermill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Junipermill keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Hotel</h3><p>Folio, Room, Checked in, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Hotel</h3><p>Guest, Folio, Nights, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Junipermill</h3><p>Money record, Due, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Person, Phone, Hired, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Hotel</h3><p>Supplier, Last cost, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Junipermill</h3><p>Entry, Follow up, Closed, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Junipermill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
