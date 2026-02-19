<!doctype html>
<html lang="{{ $language ?? 'en' }}">
<head>
    {{--     *\ this is about the sec we if the page need other things we can add this so we can use this one the value of this
    meta_author ones will come from the language.json
    --}}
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
        <meta property="og:type" content="{{ $texts->og_type ?? '' }}"/>
        <meta property="og:image:width" content="37"/>
        <meta property="og:image:height" content="37"/>
        <meta property="og:site_name" content="{{ $texts->og_site_name ?? '' }}"/>
        <meta property="og:description" content="{{ $texts->og_description ?? '' }}"/>
        <link rel="shortcut icon" href="@yield('shortcut-icon')"/>
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
          integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
{{--     this is about include the css here--}}
    @yield('header-css')
    @yield('styles')

    {{--     this is about include the scripts here please make sure we add the right script for the ids for example

    @if($gtmContainerId)
        @include('google.gtmcontainer')
    @endif




    --}}
    @yield('pre-script')
    {{-- make sure to add the title --}}
    <title> @yield('title', $texts->title ?? '')</title>
</head>
{{-- if you need to add class to the body of the page --}}
<body class="@yield('body-class')">

@yield('header')

@yield('before-form')
<form name="g" id="nameForm" class="main_form col-12 col-md-12 pt-3 col-lg-12 col-xl-12 col-xxl-12 position-relative sign_show row justify-content-center" method="post" action="{{request()->url()}}/insertlead">
    @csrf
    <input name="uuid" type="hidden" value="{{$uuid}}">
    <input name="design_id" type="hidden" value="{{$design_id}}">
    <input name="placement" type="hidden" value="{{$placement}}">
    <input id="gtm_ap_country" name="country" type="hidden" value="{{$country}}">
    <input name="language" type="hidden" value="{{$language}}">
    <input name="visit" type="hidden" value="{{$visit_id}}">
    <input name="binom_click_id" type="hidden" value="{{$binom_click_id}}">
    <input name="queryString" type="hidden" value="{{$querystring}}">
    <input name="googleClientId" type="hidden" value="">
    <input name="sign" type="hidden" value="sign">
@yield('form-content')

</form>

@yield('after-form')

@yield('footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
@yield('scripts')
</body>
</html>
