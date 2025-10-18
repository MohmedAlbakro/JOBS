<x-layout>
    <h1 class="font-bold text-4xl text-center"> New Job</h1>

    <x-forms.form method="POST" action="/jobs">
        <x-forms.input name="title" label="Title" placeholder="Teacher"/>
        <x-forms.input name="salary" label="Salary" placeholder="50.000$"/>
        <x-forms.input name="location" label="Location" placeholder="Florida"/>

        <x-forms.select name="schedule" label="schedule">
            <option>Part Time</option>
            <option>Full Time</option>
        </x-forms.select>

        <x-forms.input name="url" label="URL" placeholder="http://acme.cpm/jobs/CEO"/>
        <x-forms.checkbox name="featured" label="feature (costs extra)"/>

        <x-forms.divider/>

        <x-forms.input name="tags" label="Tags (coma separated)" placeholer="laracast,Programming,Education"/>

        <x-forms.button>Publish</x-forms.button>

    </x-forms.form>

</x-layout>
