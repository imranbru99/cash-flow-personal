@extends('layouts.app')

@section('title', 'Weekcash')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Weekcash</h1>
        <p>Weekcash is the cash you expect in and out for one week, plus what actually happened.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Cash week</a>
        </div>
        <ul><li><strong>Week of</strong> — stored on each Cash Flow Personal record.</li><li><strong>Expected in</strong> — stored on each Cash Flow Personal record.</li><li><strong>Expected out</strong> — stored on each Cash Flow Personal record.</li><li><strong>What happened</strong> — stored on each Cash Flow Personal record.</li></ul>
    </div>
</section>
@endsection
