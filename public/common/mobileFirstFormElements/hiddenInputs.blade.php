@csrf
<input name="uuid" type="hidden" value="{{$uuid}}">
<input name="design_id" type="hidden" value="{{$design_id}}">
<input name="placement" type="hidden" value="{{$placement}}">
<input id="{{ getDynamicVariables('gtm_country_id') }}" name="country" type="hidden" value="{{$country}}">
<input name="language" type="hidden" value="{{$language}}">
<input name="visit" type="hidden" value="{{$visit_id}}">
<input name="binom_click_id" type="hidden" value="{{$binom_click_id}}">
<input name="queryString" type="hidden" value="{{$querystring}}">
<input name="googleClientId" type="hidden" value="">
<input name="sign" type="hidden" value="sign">
<input type="hidden" name="abtest_design_id" value="{{$abtest_design_id??''}}">