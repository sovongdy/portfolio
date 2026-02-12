@extends('layouts.public')

@section('title', $post->title . ' | Blog')
@section('meta_description', $post->excerpt ?: $post->title)

@section('content')
    <article class="mx-auto max-w-3xl rounded-3xl border border-white/80 bg-white/75 p-8 shadow-[0_10px_35px_rgba(15,23,42,0.1)] backdrop-blur-xl">
        <a href="{{ route('blog.index') }}" class="text-sm text-slate-500 hover:text-slate-800">Back to blog</a>
        <h1 class="mt-4 text-4xl font-extrabold tracking-tight">{{ $post->title }}</h1>
        <p class="mt-3 text-sm text-slate-500">{{ optional($post->published_at)->format('F d, Y') }}</p>
        @if($post->excerpt)
            <p class="mt-6 text-lg text-slate-700">{{ $post->excerpt }}</p>
        @endif
        <div class="prose prose-slate mt-8 max-w-none">
            {!! nl2br(e($post->content)) !!}
        </div>
    </article>
@endsection
