{{--
    Inlines appfunbd_style.css so the agency pages need no render-blocking stylesheet request
    (Lighthouse "Render-blocking requests"). The file stays the single source of truth: edit
    public/frontEnd/portfolio/css/appfunbd_style.css as before. Relative font URLs are made
    absolute, because inside the HTML they would resolve against the page URL.
--}}
@php
    $agencyCss = file_get_contents(public_path('frontEnd/portfolio/css/appfunbd_style.css'));
    $agencyCss = str_replace('url(../fonts/', 'url(' . asset('frontEnd/portfolio/fonts') . '/', $agencyCss);
    $agencyCss = preg_replace('#/\*.*?\*/#s', '', $agencyCss);
    $agencyCss = preg_replace('/\s+/', ' ', $agencyCss);
    $agencyCss = preg_replace('/\s*([{};,>])\s*/', '$1', $agencyCss);
@endphp
<style>{!! trim($agencyCss) !!}</style>
