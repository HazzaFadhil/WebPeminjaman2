<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>Multi Bahasa Localization Laravel</title>
</head>
<body>
    <div style="margin-bottom: 12px;">
        <a href="/id/form">ID</a> | <a href="/en/form">EN</a>
    </div>

    <h2>@lang('biodata.welcome')</h2>
    <p>@lang('biodata.title')</p>

    <form>
        <div>
            <label>@lang('biodata.profil.name')</label>
            <input type="text" name="name">
        </div>
        <div>
            <label>@lang('biodata.profil.address')</label>
            <input type="text" name="address">
        </div>
        <div>
            <label>@lang('biodata.profil.hobby')</label>
            <input type="text" name="hobby">
        </div>
        <div>
            <label>@lang('biodata.profil.job')</label>
            <input type="text" name="job">
        </div>
        <div>
            <button type="submit">@lang('biodata.button')</button>
        </div>
    </form>

    <p>@lang('biodata.thank')</p>
</body>
</html>
