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
        @yield('post-meta')
    @endif

    @yield('header-css')

    @include('scripts.microsoft.claritycc')

    @if($gtmContainerId)
        @include('google.ab-datalayer')
        @stack('pre-gtm')
        @include('google.gtmcontainer')
    @endif
    @include('scripts.facebook.pixel')

    @yield('pre-script')

    <title> @yield('title', $texts->title ?? '')</title>

</head>

<body class="@yield('body-class')">
@if($gtmContainerId)
    @include('google.gtmcontainerbody')
@endif

@yield('content')

@yield('scripts')

</body>
</html>
