<x-layout>

    <x-page-heading>Register</x-page-heading>
    <x-forms.form action="/register" method="POST" enctype="multipart/form-data">
        <x-forms.input label="name" name="name"/>
        <x-forms.input label="Email" name="email" type="email"/>
        <x-forms.input label="Password" name="password" type="password"/>
        <x-forms.input label="password confirmation" name="password_confirmation" type="password"/>
        <x-forms.divider/>

        <x-forms.input name="employer" label="Employer"/>
        <x-forms.input name="logo" label="Logo" type="file"/>

        <x-forms.button>Create Account</x-forms.button>

    </x-forms.form>
</x-layout>
