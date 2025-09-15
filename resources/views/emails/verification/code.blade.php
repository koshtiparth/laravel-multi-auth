@component('mail::message')
# Email verification code

Your verification code is:

@component('mail::panel')
**{{ $code }}**
@endcomponent

The code expires in 10 minutes.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
