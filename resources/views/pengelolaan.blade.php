@extends('layouts.app')

@section('title', 'Pengelolaan Confess')

@section('content')

    <div class="space-y-6">


        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">
                Antrean Kiriman
            </h1>

            <span class="bg-pink-100 text-pink-500 px-4 py-2 rounded-full text-sm font-semibold">
                12 Pending
            </span>
        </div>


        <div class="tabs-header">
            <button class="tab-btn active" onclick="openTab(event, 'pending')">Pending</button>
            <button class="tab-btn" onclick="openTab(event, 'approved')">Approved</button>
            <button class="tab-btn" onclick="openTab(event, 'rejected')">Rejected</button>
        </div>

        <div id="pending" class="tab-content active space-y-6">
            @foreach ($postingan as $post)
                @if ($post['status'] == 'pending')
                    <x-atur-post-card :category="$post['category']" :time="$post['time']" :status="$post['status']">
                        {{ $post['content'] }}
                    </x-atur-post-card>
                @endif
            @endforeach
        </div>

        <div id="approved" class="tab-content hidden space-y-6">
            @foreach ($postingan as $post)
                @if ($post['status'] == 'approved')
                    <x-atur-post-card :category="$post['category']" :time="$post['time']" :status="$post['status']">
                        {{ $post['content'] }}
                    </x-atur-post-card>
                @endif
            @endforeach
        </div>

        <div id="rejected" class="tab-content hidden space-y-6">
            @foreach ($postingan as $post)
                @if ($post['status'] == 'rejected')
                    <x-atur-post-card :category="$post['category']" :time="$post['time']" :status="$post['status']">
                        {{ $post['content'] }}
                    </x-atur-post-card>
                @endif
            @endforeach
        </div>
    </div>


    @push('scripts')
        <script>
            function openTab(evt, tabName) {
                const contents = document.querySelectorAll(".tab-content");
                contents.forEach(content => {
                    content.classList.add("hidden");
                    content.classList.remove("active");
                });

                const buttons = document.querySelectorAll(".tab-btn");
                buttons.forEach(btn => btn.classList.remove("active"));

                document.getElementById(tabName).classList.remove("hidden");
                document.getElementById(tabName).classList.add("active");

                evt.currentTarget.classList.add("active");
            }
        </script>
    @endpush

@endsection
