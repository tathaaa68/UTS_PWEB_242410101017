@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    <div class="tabs-container">


        <div class="tabs-header flex gap-8 border-b border-gray-100 mb-6">
            <button class="tab-btn active pb-3 font-medium text-base" data-tab="si" onclick="openTab(event, 'si')">Sistem
                Informasi</button>
            <button class="tab-btn pb-3 font-medium text-base" data-tab="ti" onclick="openTab(event, 'ti')">Teknologi
                Informasi</button>
            <button class="tab-btn pb-3 font-medium text-base" data-tab="if"
                onclick="openTab(event, 'if')">Informatika</button>
        </div>


        <div id="si" class="tab-content  active space-y-6 mt-6">
            @foreach ($postingan as $post)
                @if ($post['category'] == 'Sistem Informasi')
                    <x-post-card :category="$post['category']" :time="$post['time']">
                        {{ $post['content'] }}
                    </x-post-card>
                @endif
            @endforeach
        </div>


        <div id="ti" class="tab-content hidden space-y-6 mt-6">
            @foreach ($postingan as $post)
                @if ($post['category'] == 'Teknologi Informasi')
                    <x-post-card :category="$post['category']" :time="$post['time']">
                        {{ $post['content'] }}
                    </x-post-card>
                @endif
            @endforeach
        </div>


        <div id="if" class="tab-content hidden space-y-6 mt-6">
            @foreach ($postingan as $post)
                @if ($post['category'] == 'Informatika')
                    <x-post-card :category="$post['category']" :time="$post['time']">
                        {{ $post['content'] }}
                    </x-post-card>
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