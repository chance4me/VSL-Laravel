<section class="{{ $sectionClasses }}">
    <div class="{{ $divClasses }}">
        <h3 class="{{ $titleClasses }}">
            {{ print_dynamic_variable('disclaimer_title_'.$language) }}
        </h3>
        <p class="{{ $contentClasses }}">
            {!! print_dynamic_variable('disclaimer_text_'.$language) !!}
            {!! print_dynamic_variable('address') !!}
        </p>
    </div>
</section>