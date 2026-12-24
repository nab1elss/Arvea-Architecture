@extends('layouts.app')

@section('title', 'ARVÉA — Contemporary Architectural Studio')

@section('content')
    @include('sections.hero')
    @include('sections.projects')
    @include('sections.news')
    @include('sections.store')
    @include('sections.contact')
    @include('partials.modals')
@endsection

@push('scripts')
    <script>
        window.__STUDIO_DATA__ = {
            assetBase: @json(rtrim(asset(''), '/')),
            inquiryUrl: @json(route('inquiries.store')),
            adminUrl: @json(route('admin.dashboard')),
            projects: @json($projects),
            news: @json($news),
            storeItems: @json($storeItems),
        };
    </script>
@endpush
