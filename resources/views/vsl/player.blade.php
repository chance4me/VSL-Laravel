@extends('layouts.faster-mobileFirst')

@section('header-css')
<link href="{{ mix('css/vsl.css') }}" rel="stylesheet">
@endsection

@section('body-class', 'vsl-player')

@section('form-content')
<div class="vsl-player-container">
    <div id="vsl-player-root"></div>
</div>
@endsection

@section('scripts')
<script src="{{ mix('js/vsl-player.js') }}"></script>
@endsection
