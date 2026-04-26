<article class="bg-white p-6 rounded-[40px] border border-gray-100 relative">

    <div class="flex justify-between gap-4">

        <div class="flex-1">


            <div class="flex items-center gap-3 mb-3">
                <span class="bg-yellow-100 text-yellow-600 text-[10px] font-bold px-3 py-1 rounded-full uppercase">
                    {{ $category }}
                </span>

                <span class="text-gray-300 text-xs">
                    {{ $time }}
                </span>


                <span
                    class="ml-auto text-[10px] px-3 py-1 rounded-full
                    {{ $status == 'pending' ? 'bg-yellow-100 text-yellow-600' : '' }}
                    {{ $status == 'approved' ? 'bg-green-100 text-green-600' : '' }}
                    {{ $status == 'rejected' ? 'bg-red-100 text-red-600' : '' }}">
                    {{ strtoupper($status) }}
                </span>
            </div>


            <p class="text-gray-700 mb-4">
                {{ $slot }}
            </p>


            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-green-500 text-white text-sm hover:bg-green-600">
                    Approve
                </button>

                <button class="px-4 py-2 rounded-xl bg-red-500 text-white text-sm hover:bg-red-600">
                    Reject
                </button>
            </div>

        </div>

    </div>

</article>
