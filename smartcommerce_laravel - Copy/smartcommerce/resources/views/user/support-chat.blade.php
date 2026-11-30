@extends('layouts.user')

@section('title', 'Live support')

@section('content')
    <section class="section container support-customer">
        <h1 class="support-title">Live support</h1>
        @include('components.support-conversation', ['endpoint' => route('support-chat'), 'admin' => false, 'heading' => 'Store support'])
    </section>
@endsection
