@extends('layouts.app')
@section('title', 'Riverroom')
@section('meta_description', 'Training Tracker Education is the operating desk Riverroom uses in Singapore for education work: customers, stock, money, and the people on the campus.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Education</p>
<h1>Training Tracker Education</h1>
<p>Training Tracker Education is the operating desk Riverroom uses in Singapore for education work: customers, stock, money, and the people on the campus.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Riverroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Riverroom keeps</h2>
<p class="lede">These six books are the operating record for Training Tracker Education. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Training Tracker Education</h3><p>Learner code, Course, Session date, Present</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Training Tracker Education</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Riverroom</h3><p>Reference, Receipt sent, Currency, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Phone, Active, Station, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Training Tracker Education</h3><p>Ships from, Supply note, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Riverroom</h3><p>Owner, Follow up, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Riverroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@training-tracker-education.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@training-tracker-education.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
