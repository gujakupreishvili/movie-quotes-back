<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet" />
    <title>{{ $title ?? 'Movie Quotes' }}</title>
</head>

<body
    style="background-color: #181623; margin: 0; padding: 0; font-family: 'Inter', sans-serif; color: #fff; font-size: 1rem; line-height: 150%;">
    <div style="max-width: 76.8125rem; margin: 0 auto; padding: 4.875rem 4rem 5.125rem;">

        <div style="width: 5.6875rem; height: 3.0625rem; margin: 0 auto 4.5625rem;">
            <img src="{{ asset('images/logo.png') }}" alt="Movie Quotes Logo"
                style="width: 100%; height: 100%; object-fit: contain;" />
        </div>
        <div>
            <p style="margin: 0 0 1.5rem 0;">
                {{ __('email.greeting', ['name' => $user->name]) }}
            </p>
            <p style="margin: 0 0 2.4375rem 0;">
                {{ $messageLine }}
            </p>
            <div>
                <a href="{{ $url }}"
                    style="display: inline-block; padding: 0.4375rem 0.8125rem; background-color: #E31221; color: #fff; text-decoration: none; border-radius: 0.25rem; cursor: pointer; font-size: 1rem; line-height: 150%;">
                    {{ $buttonText }}
                </a>
            </div>
            <p style="margin: 2.5rem 0 1.5rem 0;">
                {{ __('email.fallback_instruction') }}
            </p>
            <p style="word-break: break-all; color: #ffd29f;">
                {{ $url }}
            </p>
            <p style="margin-top: 2.5rem;">
                {{ __('email.contact_info') }}
                <a href="mailto:support@moviequotes.ge"
                    style="color: #fff; font-size: 1rem; line-height: 150%;">support@moviequotes.ge</a>
            </p>
            <p style="margin-top: 1.5rem; text-align: left;">
                {{ __('email.signature') }}
            </p>
        </div>
    </div>
</body>

</html>
