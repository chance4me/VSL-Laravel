@php
$months = [
    'en' => [
        1 => 'January', 2 => 'February', 3 => 'March',
        4 => 'April',   5 => 'May',      6 => 'June',
        7 => 'July',    8 => 'August',   9 => 'September',
        10 => 'October',11 => 'November',12 => 'December'
    ],
    'es' => [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo',
        4 => 'Abril', 5 => 'Mayo',    6 => 'Junio',
        7 => 'Julio', 8 => 'Agosto',  9 => 'Septiembre',
        10 => 'Octubre',11 => 'Noviembre',12 => 'Diciembre'
    ],
    'pt' => [
        1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março',
        4 => 'Abril',   5 => 'Maio',      6 => 'Junho',
        7 => 'Julho',   8 => 'Agosto',    9 => 'Setembro',
        10 => 'Outubro',11 => 'Novembro',12 => 'Dezembro'
    ],
    'fr' => [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars',
        4 => 'Avril',   5 => 'Mai',     6 => 'Juin',
        7 => 'Juillet', 8 => 'Août',    9 => 'Septembre',
        10 => 'Octobre',11 => 'Novembre',12 => 'Décembre'
    ],
    'de' => [
        1 => 'Januar', 2 => 'Februar', 3 => 'März',
        4 => 'April',  5 => 'Mai',     6 => 'Juni',
        7 => 'Juli',   8 => 'August',  9 => 'September',
        10 => 'Oktober',11 => 'November',12 => 'Dezember'
    ],
    'it' => [
        1 => 'Gennaio', 2 => 'Febbraio', 3 => 'Marzo',
        4 => 'Aprile',  5 => 'Maggio',   6 => 'Giugno',
        7 => 'Luglio',  8 => 'Agosto',   9 => 'Settembre',
        10 => 'Ottobre',11 => 'Novembre',12 => 'Dicembre'
    ],
    'nl' => [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maart',
        4 => 'April',   5 => 'Mei',      6 => 'Juni',
        7 => 'Juli',    8 => 'Augustus', 9 => 'September',
        10 => 'Oktober',11 => 'November',12 => 'December'
    ],
    'pl' => [
        1 => 'Styczeń', 2 => 'Luty', 3 => 'Marzec',
        4 => 'Kwiecień',5 => 'Maj', 6 => 'Czerwiec',
        7 => 'Lipiec',  8 => 'Sierpień', 9 => 'Wrzesień',
        10 => 'Październik',11 => 'Listopad',12 => 'Grudzień'
    ],
];

$currentMonths = $months[$language] ?? $months['en'];
@endphp

<div class="{{ $divClasses }} d-flex justify-content-center">
    <select name="day" id="{{ getDynamicVariables('gtm_dob_day_id') }}" class="{{$selectClasses}} day" aria-label="Default select example ">
        <option value="" selected="selected">{{$texts->day}}</option>
        @for ($i = 1; $i < 32; $i++) <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
    <select name="month" id="{{ getDynamicVariables('gtm_dob_month_id') }}" class="{{$selectClasses}} month" aria-label="Default select example ">
        <option value="" selected="selected">{{$texts->month}}</option>
        @foreach ($currentMonths as $num => $name)
            <option value="{{ $num }}">{{ $name }}</option>
        @endforeach
    </select>
    <select name="year" id="{{ getDynamicVariables('gtm_dob_year_id') }}" class="{{$selectClasses}} year" aria-label="Default select example ">
        <option value="" selected="selected">{{$texts->year}}</option>
        @for ($i = date('Y')-100 ; $i <= date('Y')-18; $i++) 
            <option value="{{$i}}">{{$i}}</option>
        @endfor
    </select>
</div>