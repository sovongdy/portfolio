@extends('layouts.public')

@section('title', ($profile->name ?? 'Profile') . ' | Home')
@section('meta_description', $profile->headline ?? 'Personal profile')

@section('content')
<div
    x-data="{ globalPulse: document.readyState !== 'complete' }"
    x-init="if (globalPulse) { window.addEventListener('load', () => { globalPulse = false }, { once: true }); setTimeout(() => { globalPulse = false }, 8000); }"
>
    @include('home.sections.profile')
    @include('home.sections.timeline')
    @include('home.sections.achievements')
    @include('home.sections.blog')
</div>
@endsection

