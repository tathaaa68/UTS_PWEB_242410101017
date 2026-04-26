<article class="post-card bg-white p-6 rounded-[40px] border border-blue-50 relative">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

        <div class="flex-1">

            <div class="flex items-center gap-3 mb-3">
                <span class="bg-blue-100 text-blue-500 text-[10px] font-bold px-3 py-1 rounded-full uppercase">
                    {{ $category }}
                </span>

                <span class="text-gray-300 text-xs font-medium">
                    {{ $time }}
                </span>
            </div>

            <p class="text-gray-700 leading-relaxed text-base">
                {{ $slot }}
            </p>

        </div>

    </div>

</article>
