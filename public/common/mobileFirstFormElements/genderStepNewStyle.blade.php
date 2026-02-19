@php($asset_path = '/common/')
<div class="{{ $divClasses }} pt-3">
    <p class="style_text__5JYBx style_text__SCTrB step_title mb-2">{{ $texts->gender_title?? '' }}</p>
    <p class="style_text__5JYBx style_birth__text__ki59P pb-4">{{ $texts->gender_subtitle }}</p>
    <div class="{{ $innerDivClasses }}">
        <label class="{{ $labelClasses }}">
            @if(isset($maleSVG))
                {!! $maleSVG !!}
            @else
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="56" viewBox="0 0 56 56" fill="none">
                <path d="M7.15265 49.2129C16.0971 58.1573 30.5988 58.1573 39.5432 49.2129C48.4876 40.2685 48.4876 25.7667 39.5432 16.8223C30.5988 7.87791 16.0971 7.87791 7.15265 16.8223C-1.79177 25.7675 -1.79177 40.2685 7.15265 49.2129ZM33.4644 22.9012C39.0516 28.4883 39.0516 37.5469 33.4644 43.1348C27.8772 48.722 18.8187 48.722 13.2307 43.1348C7.64355 37.5476 7.64355 28.4891 13.2307 22.9019C18.8179 17.314 27.8772 17.314 33.4644 22.9012Z" fill="{{ $pathFillColor_1 }}"/>
                <path d="M31.2499 19.0388L37.3281 25.1171L50.9833 11.4619L44.9051 5.38364L31.2499 19.0388Z" fill="{{ $pathFillColor_2 }}"/>
                <path d="M37.1133 0.976929V9.57294H46.7926V19.2522H55.3886V0.976929H37.1133Z" fill="{{ $pathFillColor_3 }}"/>
                <path d="M41.9887 20.3571C41.1942 19.1903 40.2825 18.0906 39.2783 17.0872C38.7374 16.5455 38.1615 16.0248 37.5669 15.5406L38.0384 14.9624C38.6531 15.4637 39.2477 16.0017 39.8065 16.5604C40.8428 17.5967 41.7851 18.733 42.6057 19.9378L41.9887 20.3571Z" fill="{{ $pathFillColor_4 }}"/>
                <path d="M47.1659 15.6518H46.4199V9.946H43.2007V9.19995H47.1659V15.6518Z" fill="{{ $pathFillColor_5 }}"/>
            </svg>
            @endif

            <input type="radio" name="gender" value="male" class="gtm-click-gender" data-gtm-value="male">
            <h3 class="style_title_h3__cFz7T style_item__title__lW-GP">{{ $texts->male }}</h3>
        </label>
    </div>
    <div class="{{ $innerDivClasses }}">
        <label class="{{ $labelClasses }}">
            @if(isset($femaleSVG))
                {!! $femaleSVG !!}
            @else
            <svg xmlns="http://www.w3.org/2000/svg" width="33" height="56" viewBox="0 0 40 56" fill="none">
                <path d="M39.4461 19.7523C39.4461 8.96627 30.7022 0.22229 19.9167 0.22229C9.13133 0.22229 0.386719 8.96627 0.386719 19.7523C0.386719 29.2851 7.21841 37.2174 16.2512 38.9337V43.0897H10.251V50.4195H16.2512V55.1665H23.581V50.4195H29.5812V43.0897H23.581V38.9337C32.6144 37.2174 39.4461 29.2845 39.4461 19.7523ZM7.71652 19.7523C7.71652 13.0148 13.1786 7.55273 19.9161 7.55273C26.6537 7.55273 32.1157 13.0148 32.1157 19.7523C32.1157 26.4899 26.6537 31.9519 19.9161 31.9519C13.1786 31.9519 7.71652 26.4899 7.71652 19.7523Z" fill="{{ $pathFillColor_1 }}"/>
                <path d="M19.9166 39.5998C18.6627 39.5998 17.4095 39.4821 16.1919 39.2512L16.3109 38.6265C18.1252 38.9713 20.0292 39.0514 21.8817 38.865L21.9459 39.4974C21.2754 39.5654 20.5928 39.5998 19.9166 39.5998Z" fill="{{ $pathFillColor_2 }}"/>
                <path d="M21.9133 42.771H16.2515V43.4072H21.9133V42.771Z" fill="{{ $pathFillColor_3 }}"/>
                <path d="M21.9133 50.1008H16.2515V50.737H21.9133V50.1008Z" fill="{{ $pathFillColor_4 }}"/>
                <path d="M21.9133 50.1008H16.2515V50.737H21.9133V50.1008Z" fill="{{ $pathFillColor_5 }}"/>
            </svg>
            @endif

            <input type="radio" name="gender" value="female" class="gtm-click-gender" data-gtm-value="female">
            <h3 class="style_title_h3__cFz7T style_item__title__lW-GP">{{ $texts->female }}</h3>
        </label>
    </div>
    {{--<div class="{{ $innerDivClasses }}">
        <label class="{{ $labelClasses }}">
            @if(isset($otherSVG))
                {!! $otherSVG !!}
            @else
            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="56" viewBox="0 0 36 56" fill="none">
                <path d="M21.1273 22.019V17.7475L26.0252 20.8727L29.4791 15.4593L23.9304 11.919L29.4351 8.40705L25.9811 2.99371L21.1273 6.09046V0.98584H14.7064V6.03418L9.89714 2.96583L6.44317 8.37917L11.9919 11.9195L6.39858 15.4883L9.85255 20.9016L14.7064 17.8049V22.0195C11.2703 22.6721 8.19634 24.3484 5.81957 26.7251C2.47872 30.0654 0.808594 34.4439 0.808594 38.8224C0.808594 48.271 8.46829 55.9301 17.9168 55.9301C27.3654 55.9301 35.0246 48.2704 35.0246 38.8224C35.0246 30.4711 29.0406 23.5225 21.1273 22.019ZM17.9168 49.5087C12.0148 49.5087 7.23003 44.7239 7.23003 38.8219C7.23003 36.0868 8.27325 33.3517 10.3602 31.2652C12.294 29.3315 14.9661 28.135 17.9168 28.135C23.8189 28.135 28.6037 32.9198 28.6037 38.8219C28.6037 44.7245 23.8189 49.5087 17.9168 49.5087Z" fill="{{ $pathFillColor_1 }}"/>
                <path d="M21.075 22.2492C19.4801 21.9471 17.8161 21.878 16.195 22.0402L16.1387 21.4863C17.8122 21.3158 19.5313 21.3899 21.1786 21.7019L21.075 22.2492Z" fill="{{ $pathFillColor_2 }}"/>
                <path d="M14.8552 5.80868L14.5552 6.27893L20.9771 10.3766L21.2771 9.90635L14.8552 5.80868Z" fill="{{ $pathFillColor_3 }}"/>
                <path d="M12.1375 11.6943L11.8374 12.1646L20.9775 17.9966L21.2775 17.5264L12.1375 11.6943Z" fill="{{ $pathFillColor_4 }}"/>
                <path d="M12.1375 11.6943L11.8374 12.1646L20.9775 17.9966L21.2775 17.5264L12.1375 11.6943Z" fill="{{ $pathFillColor_5 }}"/>
            </svg>
            @endif

            <input type="radio" name="gender" value="non-binary">
            <h3 class="style_title_h3__cFz7T style_item__title__lW-GP">{{ $texts->other }}</h3>
        </label>
    </div>--}}

    <p class="error gender_error text-center w-100 d-none">{{ $texts->gender_error??'' }}</p>

</div>
