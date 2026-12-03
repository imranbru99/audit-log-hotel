@extends('layouts.app')
@section('title', 'Audit Log Hotel')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Addis Ababa, Junipermill runs Audit Log Hotel as the daily book of the hotel, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Hotel</h3><p>Folio, Room, Checked in, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Hotel</h3><p>Guest, Folio, Nights, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Junipermill</h3><p>Money record, Due, Chase on, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Person, Phone, Hired, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Hotel</h3><p>Supplier, Last cost, Preferred, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Junipermill</h3><p>Entry, Follow up, Closed, Witness</p></div></a></div>
</div></section>
@endsection
