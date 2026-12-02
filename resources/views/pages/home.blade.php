@extends('layouts.app')

@section('title', 'Easydo')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Easydo</h1>
        <p>Easydo is a short list of tasks small enough to finish without a plan.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Easy</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Easy To-Do record.</li><li><strong>Minutes</strong> — stored on each Easy To-Do record.</li><li><strong>Tiny</strong> — stored on each Easy To-Do record.</li><li><strong>Done note</strong> — stored on each Easy To-Do record.</li></ul>
    </div>
</section>
@endsection
