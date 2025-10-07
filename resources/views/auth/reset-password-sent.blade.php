@extends('layouts.self.fixedPage1')
@section('title', 'Password reset link - Hilal Muzaki')
@section('content')
    @if (session('sent_to_email'))
        @php
            $email = session('sent_to_email');
            [$name, $domain] = explode('@', $email);

            $maskedEmail = '';
            $nameLength = strlen($name);

            if ($nameLength > 2) {
                $firstChar = substr($name, 0, 1);
                $lastChar = substr($name, -1);
                $stars = str_repeat('*', $nameLength - 2);

                $maskedEmail = $firstChar . $stars . $lastChar . '@' . $domain;
            } else {
                $maskedEmail = substr($name, 0, 1) . str_repeat('*', $nameLength - 1) . '@' . $domain;
            }
        @endphp

        <div class="flex flex-col w-full justify-center space-y-3">
            <p class="standard-extra-1 text-center">Password reset link has been sent to <strong>{{ $maskedEmail }}</strong>
            </p>
            <x-iconpark-emaildown-o class="size-28 lg:size-24 place-self-center p-2 bg-u_third rounded-2xl lg:rounded-3xl" />
        </div>
        <p class="standard-paragraph-1 text-center">Please click the link to reset your password in the email you received.
        </p>
    @endif
@endsection
