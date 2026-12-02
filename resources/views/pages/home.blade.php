@extends('layouts.app')

@section('title', 'Flashnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Flashnote</h1>
        <p>Flashnote stores a note you wrote in one breath, with a device word and a scratch flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Quick</a>
        </div>
        <ul><li><strong>Line</strong> — stored on each Quick Note App record.</li><li><strong>Rest</strong> — stored on each Quick Note App record.</li><li><strong>Device</strong> — stored on each Quick Note App record.</li><li><strong>Scratch</strong> — stored on each Quick Note App record.</li></ul>
    </div>
</section>
@endsection
