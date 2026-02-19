@if(request()->has('thirdparty_partners'))
        <?php $thirdpartyPartnersValue = request()->input('thirdparty_partners'); ?>
        <?php $newData = [] ?>
    @if(request()->has('thirdparty_partner'))
        @foreach ($allTexts as $key => $follower)
            @if($allTexts[$key]['value'] === $thirdpartyPartnersValue)
                @unset($allTexts[$key])
                <div class="form-check ml-4 mt-2 pl-3">
                    <input class="form-check-input" type="checkbox" name="thirdparty_partners"
                           value="{{$allTexts[0]['value']}}" id="flexCheckDefault">
                    <input name="thirdparty_partner_id" type="hidden" value="{{$allTexts[0]['id']}}">
                    <label class="form-check-label text-white" for="flexCheckDefault">
                        {{$allTexts[0]['title']}}
                        <br/>
                        <small> {{$allTexts[0]['description']}}</small>
                    </label>
                </div>
                @break
            @else
                <div class="form-check ml-4 mt-2 pl-3">
                    <input class="form-check-input" type="checkbox" name="thirdparty_partners"
                           value="{{$allTexts[0]['value']}}" id="flexCheckDefault">
                    <input name="thirdparty_partner_id" type="hidden" value="{{$allTexts[0]['id']}}">
                    <label class="form-check-label text-white" for="flexCheckDefault">
                        {{$allTexts[0]['title']}}
                        <br/>
                        <small> {{$allTexts[0]['description']}}</small>
                    </label>
                </div>
                @break
            @endif
        @endforeach
    @else
        <div class="form-check ml-4 mt-2 pl-3">
            <input class="form-check-input" type="checkbox" name="thirdparty_partners" value="{{$text['value']}}"
                   id="flexCheckDefault">
            <input name="thirdparty_partner_id" type="hidden" value="{{$text['id']}}">
            <label class="form-check-label text-white" for="flexCheckDefault">
                {{$text['title']}}
                <br/>
                <small> {{$text['description']}}</small>
            </label>
        </div>
    @endif
@else
    <div class="form-check ml-4 mt-2 pl-3">
        <input class="form-check-input" type="checkbox" name="thirdparty_partners" value="{{$text['value']}}"
               id="flexCheckDefault">
        <input name="thirdparty_partner_id" type="hidden" value="{{$text['id']}}">
        <label class="form-check-label text-white" for="flexCheckDefault">
            {{$text['title']}}
            <br/>
            <small> {{$text['description']}}</small>
        </label>
    </div>
@endif
<input name="is_checkbox_checked" class="is_checkbox_checked" type="hidden" value="false">

<script>
    $("#flexCheckDefault").click(function () {
        $(".is_checkbox_checked").val(true)
    });
</script>
