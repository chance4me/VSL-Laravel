<!doctype html>
<html lang="{{ $language ?? 'en' }}">
<head>

    @hasSection('SEO')
        @yield('SEO')
    @else
        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="{{ $texts->meta_author ?? ''  }}">
        <meta name="keywords" content="{{ $texts->meta_keywords ?? '' }}">
        <meta name="title" content="{{ $texts->meta_title ?? '' }}">
        <meta name="description" content="{{ $texts->meta_description ?? '' }}">

        <meta property="og:url" content="{{ $texts->og_url ?? '' }}"/>
        <meta property="og:image" content="@yield('meta-icon')"/>
        <meta property="og:title" content="{{ $texts->og_title ?? '' }}"/>
        <meta property="og:type" content="{{ $texts->og_type ?? 'website' }}"/>
        <meta property="og:image:width" content="37"/>
        <meta property="og:image:height" content="37"/>
        <meta property="og:site_name" content="{{ $texts->og_site_name ?? '' }}"/>
        <meta property="og:description" content="{{ $texts->og_description ?? '' }}"/>
        <link rel="shortcut icon" href="@yield('shortcut-icon')"/>
    @endif

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    @if(isset($agent) && $agent->isMobile())
        <link rel="stylesheet" href="{{ asset('assets') }}/css/datePicker.css"/>
    @endif

    @yield('header-css')
    <link rel="stylesheet" href="{{ asset('assets') }}/css/common-style.css"/>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA8ukcsqEp0kqUjnhq7ZBlNhl4RZkL3Ecw&libraries=places"></script>


    @if(!empty($gtmContainerId))
        @include('google.gtmcontainer')
    @endif

    @include('scripts.microsoft.clarity')

    @include('scripts.hotjar.hotjar-v2')

    @yield('pre-script')

    <title> @yield('title', $texts->title ?? '')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body class="@yield('body-class')">

<style>
    #particles-js {
        position: fixed;
        width: 100%;
        height: 100%;
        z-index: -1;
        top: 0 !important;
        left: 0 !important;
    }
</style>
<div id="particles-js"></div>

@yield('header')

@yield('before-form')

@yield('form-content')

@yield('after-form')

@yield('disclaimer-section')

@yield('footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" defer></script>
{{-- Only load landing page scripts if we're on a landing page (check for nameForm) --}}
@if(isset($texts) && isset($design_id))
<script src="{{ asset('assets') }}/js/compositions/consentComposition.js"></script>
<script src="{{ asset('assets') }}/js/compositions/propertyComposition.js"></script>
<script src="{{ asset('assets') }}/js/compositions/leadComposition.js"></script>
<script src="{{ asset('assets') }}/js/landerDynamic.js" type="module"></script>
<script src="/astro_assets/common/js/cityAutofillHelper.js" ></script>
@endif

<script>
    let isMobile = '{{ isset($agent) && $agent->isMobile() ? 1 : 0 }}';
</script>

@yield('scripts')

{{-- Only load date picker scripts if we're on a landing page --}}
@if(isset($texts) && isset($design_id))
    @if(isset($agent) && $agent->isMobile())
        <script src="{{ asset('assets') }}/js/date.js"  crossorigin="anonymous"></script>
    @else
        <script src="/astro_assets/common/js/keyPressJS/keyPressWithArrowKey.js" ></script>
        <script src="/astro_assets/common/js/dateHelperFunction.js" ></script>
    @endif
@endif

</body>
</html>
