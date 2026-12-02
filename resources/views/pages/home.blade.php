@extends('layouts.app')

@section('title', 'Worldfaithquiz')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Multi-faith</p>
        <h1>Worldfaithquiz</h1>
        <p>Worldfaithquiz asks one fair question about a named tradition, stores the answer, and the source a teacher can verify.</p>
        <p>The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition\'s own calendar beside the Gregorian date.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Quiz</a></div>
        <ul><li><strong>Question</strong> — recorded on each quiz row.</li><li><strong>Tradition</strong> — recorded on each quiz row.</li><li><strong>Answer</strong> — recorded on each quiz row.</li><li><strong>Source</strong> — recorded on each quiz row.</li><li><strong>Age</strong> — recorded on each quiz row.</li><li><strong>Checked</strong> — recorded on each quiz row.</li><li><strong>Explanation</strong> — recorded on each quiz row.</li></ul>
    </div>
</section>
@endsection
