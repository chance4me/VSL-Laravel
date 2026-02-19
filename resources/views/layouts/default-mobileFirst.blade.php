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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    @if($agent->isMobile())
        <link rel="stylesheet" href="{{ asset('assets') }}/css/datePicker.css"/>
    @endif

    @yield('header-css')
    <link rel="stylesheet" href="{{ asset('assets') }}/css/common-style.css"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js" ></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA8ukcsqEp0kqUjnhq7ZBlNhl4RZkL3Ecw&libraries=places"></script>

    @if($gtmContainerId)
        @include('google.ab-datalayer')
        @stack('pre-gtm')
        @include('google.gtmcontainer')
    @endif

    @if(request()->getHost() == "lp.zodiac-whisperers.com")
        @include('scripts.microsoft.clarity-zodiac-whisperers')
    @else
        @include('scripts.microsoft.clarity')
    @endif

    @include('scripts.hotjar.hotjar-v2')

    @yield('pre-script')

    <title> @yield('title', $texts->title ?? '')</title>

</head>

<body class="@yield('body-class')">
@if($gtmContainerId)
    @include('google.gtmcontainerbody')
@endif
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
    <script src="{{ asset('assets') }}/js/compositions/consentComposition.js"></script>
    <script src="{{ asset('assets') }}/js/compositions/propertyComposition.js"></script>
    <script src="{{ asset('assets') }}/js/compositions/leadComposition.js"></script>
    <script src="/astro_assets/common/js/helperFunction.js" ></script>
    <script src="/astro_assets/common/js/cityAutofillHelper.js" ></script>
    @if(isset($isPhoneScreen))
    <script>
        var isPhoneScreen = '{{$isPhoneScreen}}';
    </script>
    <script src="{{ asset('assets') }}/js/landerDynamicWithPhoneScreen.js" type="module"></script>
    @else
    <script src="{{ asset('assets') }}/js/landerDynamic.js" type="module"></script>
    @endif

    <script>
        let isMobile = '{{ $agent->isMobile() ? 1 : 0 }}';
    </script>

    @yield('scripts')

    @if($agent->isMobile())
        <script src="{{ asset('assets') }}/js/date.js" ></script>
    @else
        <script src="/astro_assets/common/js/keyPressJS/keyPressWithArrowKey.js" ></script>
        <script src="/astro_assets/common/js/dateHelperFunction.js" ></script>
    @endif

</body>
</html>
