@php
    $resolvedLayout = 'layouts.public';
    if (auth()->check()) {
        $resolvedLayout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.pemohon';
    }
@endphp

@extends($resolvedLayout)
