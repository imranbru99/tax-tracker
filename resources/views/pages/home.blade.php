@extends('layouts.app')

@section('title', 'Taxpot')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Taxpot</h1>
        <p>Taxpot records money set aside for tax, the period, and whether it has been paid in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Tax</a>
        </div>
        <ul><li><strong>Period</strong> — stored on each Tax Tracker record.</li><li><strong>Set aside</strong> — stored on each Tax Tracker record.</li><li><strong>Paid in</strong> — stored on each Tax Tracker record.</li><li><strong>Note</strong> — stored on each Tax Tracker record.</li></ul>
    </div>
</section>
@endsection
