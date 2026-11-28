@extends('layouts.app')

@section('title', 'Home')
@section('page', 'coffeehouse')

@section('content')
<section class="coffee-hero">
    <div class="shell coffee-hero__grid">
        <div class="coffee-hero__copy">
            <p class="context-line">Philippine coffee, served like home</p>
            <h1>Rooted in tradition. Ready for the day.</h1>
            <p class="hero-lede">Tahanan brings locally grown coffee, generous service, and the quiet warmth of a Filipino home to one shared table.</p>
            <div class="hero-actions"><a class="button button--primary" href="{{ route('about') }}">Read our story</a><a class="text-link" href="{{ route('customers.index') }}">Open our guest book</a></div>
            <dl class="coffee-facts" aria-label="Coffee House highlights">
                <div><dt>24</dt><dd>local growers</dd></div><div><dt>2019</dt><dd>doors opened</dd></div><div><dt>100%</dt><dd>Philippine beans</dd></div>
            </dl>
        </div>
    </div>
</section>
<section class="welcome-section">
    <div class="shell welcome-grid">
        <div class="welcome-copy"><p class="context-line">One house, many stories</p><h2>Come for the coffee. Stay for the people.</h2><p>Discover how Tahanan began and meet the guests and team who make the house feel alive.</p></div>
        <div class="portal-list">
            <a href="{{ route('about') }}"><span>Our story</span><strong>How Tahanan came home</strong></a>
            <a href="{{ route('customers.index') }}"><span>Our guests</span><strong>Meet the people around our table</strong></a>
            <a href="{{ route('users.index') }}"><span>House team</span><strong>Know the people behind the counter</strong></a>
        </div>
    </div>
</section>
@endsection
