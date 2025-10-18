<x-layout>
    <h1 class="font-bold text-4xl text-center"> We Founded ......</h1>

    <div class=" mt-6 space-y-6">
        @foreach($jobs as $job)
            <x-job-card-wild :$job/>
        @endforeach
    </div>
</x-layout>
