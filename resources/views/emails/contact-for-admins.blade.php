@component('mail::message')
New message from omartahersaad.com

الاسم: {{ $name }}

---

الايميل: {{ $email }}

---

رقم الموبايل: {{ $phone }}

---

عنوان الرسالة: {{ $subject }}

---

الرسالة:

@component('mail::panel')
{{ $message }}
@endcomponent

التاريخ: {{ $date ?? 'N/A' }}

{{ config('app.name') }}
@endcomponent
