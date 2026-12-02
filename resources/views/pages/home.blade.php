@extends('layouts.app')

@section('title', 'Purse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Purse</h1>
        <p>Purse records money moving in or out, the pot it touched, and the balance you believe.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Money</a>
        </div>
        <ul><li><strong>Direction</strong> — stored on each Money Tracker record.</li><li><strong>Amount</strong> — stored on each Money Tracker record.</li><li><strong>Pot</strong> — stored on each Money Tracker record.</li><li><strong>Date</strong> — stored on each Money Tracker record.</li><li><strong>Balance you believe</strong> — stored on each Money Tracker record.</li></ul>
    </div>
</section>
@endsection
