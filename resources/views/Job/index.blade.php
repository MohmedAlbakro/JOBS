<x-layout>
    <div class="space-y-7">

        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl"> Let Find Your New Job</h1>
            <x-forms.form action="/search" class="mt-6">
            <x-forms.input placeholder="Web Developer...." :label="false" name="q"/>
            </x-forms.form>

        </section>
        <section class="pt-8">
            <x-job-heading>Featured Jobs</x-job-heading>
            <div class="grid lg:grid-cols-3 gap-7 mt-5">

                @foreach($featuredJobs as $job)
                    <x-job-card :$job/>
                @endforeach
            </div>
        </section>

        <section>
            <x-job-heading>Tags</x-job-heading>
            <div class="space-x-1 mt-4">
                @foreach($tags as $tag)
                <x-job-tag :$tag/>
                @endforeach

            </div>
        </section>
        <section>
            <x-job-heading>Recent Jobs</x-job-heading>
            <div class=" mt-6 space-y-6">
                @foreach($jobs as $job)
                    <x-job-card-wild :$job/>
                @endforeach
            </div>
        </section>
    </div>
</x-layout>
