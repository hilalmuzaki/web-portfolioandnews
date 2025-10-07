@extends('layouts.headOperator.headOperator')
@section('title', 'Dashboard Head Operator - Hilal Muzaki')
@section('content')
    <section class="standard-layout-floating-navbar-section-1 bg-u_dark_1">
        <div class="space-y-10">
            <div class="space-y-2 5">
                <H1 class="standard-title-page-admin-1 font-bold">Member List</H1>
                <div class="div-before-table-1">
                    <table class="w-full">
                        <thead class="bg-u_primary">
                            <tr class="table-thead-tr-1">
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">id</th>
                                <th class="px-5 py-3">Name</th>
                                <th class="px-5 py-3">Username</th>
                                <th class="px-5 py-3">Role</th>
                                <th class="px-5 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody-1">
                            @if ($user->count())
                                @foreach ($user as $member)
                                    <tr class="table-tbody-tr-1">
                                        <td class="px-5 py-2 text-center">
                                            {{ $loop->iteration }}</td>
                                        <td class="px-5 py-2 text-center">
                                            {{ $member->id }}
                                        </td>
                                        <td class="px-5 py-2">{{ $member->name }}</td>
                                        <td class="px-5 py-2">{{ $member->username }}</td>
                                        <td class="px-5 py-2">{{ $member->role }}</td>
                                        <td class="px-5 py-2 whitespace-nowrap">
                                            <div class="flex justify-center items-center gap-x-2">
                                                <a href="{{ route('headOperator.profileUser', ['user' => $member->username]) }}"
                                                    class="button-link-icon-fit-scale-110-1"><x-heroicon-s-eye
                                                        class="icon-1" /></a>
                                                <a href="{{ route('profile.edit', ['user' => $member->username]) }}"
                                                    class="button-link-icon-fit-scale-110-1"><x-heroicon-s-pencil
                                                        class="icon-1" /></a>
                                                <button x-data=""
                                                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion-{{ $member->id }}')"
                                                    class="delete-link-1"><x-heroicon-s-trash class="icon-1" /></button>

                                                <x-modal name="confirm-user-deletion-{{ $member->id }}" :show="$errors->userDeletion->isNotEmpty() &&
                                                    session('error_modal_id') == $member->id"
                                                    focusable>
                                                    <form method="post"
                                                        action="{{ route('profile.destroy', $member->id) }}" class="p-6">
                                                        @csrf
                                                        @method('delete')

                                                        <h2 class="text-lg font-medium">
                                                            {{ __("Are you sure you want to delete this account?") }}
                                                        </h2>

                                                        <p class="mt-1 text-sm text-wrap">
                                                            {{ __("Once this account is deleted, all of it's articles will be deleted. If you are sure, please enter your password first.") }}
                                                        </p>

                                                        <div class="mt-6">
                                                            <x-input-label for="password" value="{{ __('Password') }}"
                                                                class="sr-only" />

                                                            <x-text-input id="password" name="password" type="password"
                                                                class="mt-1 block w-3/4"
                                                                placeholder="{{ __('Password') }}" />

                                                            <x-input-error :messages="session('error_modal_id') == $member->id
                                                                ? $errors->userDeletion->get('password')
                                                                : []" class="mt-2" />
                                                        </div>

                                                        <div class="mt-6 flex justify-end">
                                                            <x-cancel-button x-on:click="$dispatch('close')">
                                                                {{ __('Cancel') }}
                                                            </x-cancel-button>

                                                            <x-danger-button class="ms-3">
                                                                {{ __('Delete Account') }}
                                                            </x-danger-button>
                                                        </div>
                                                    </form>
                                                </x-modal>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="table-tbody-tr-1">
                                    <td class="px-5 py-2 text-center" colspan="6">Empty</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $user->links() }}

            <!-- Alert Message -->
            @if (session()->has('message'))
                @include('template.alertMessageGreen1')
            @endif

        </div>
    </section>
@endsection
