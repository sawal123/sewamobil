<div class="rounded-[20px] border border-[#C6C6CB]/60 bg-white p-6 dark:border-[#46474B]/80 dark:bg-[#1A1B22]">
    <div class="flex flex-col gap-4 border-b border-[#C6C6CB]/40 pb-5 dark:border-[#46474B]/60 lg:flex-row lg:items-center lg:justify-between">
        <div class="space-y-2">
            <div class="motive-shimmer h-6 w-52 rounded-lg"></div>
            <div class="motive-shimmer h-3.5 w-72 rounded-md"></div>
        </div>
        <div class="flex items-center gap-2.5">
            <div class="motive-shimmer h-9 w-48 rounded-xl"></div>
            <div class="motive-shimmer h-9 w-28 rounded-xl"></div>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <div class="motive-shimmer h-7 w-24 rounded-full"></div>
        <div class="motive-shimmer h-7 w-20 rounded-full"></div>
        <div class="motive-shimmer h-7 w-20 rounded-full"></div>
        <div class="motive-shimmer h-7 w-24 rounded-full"></div>
    </div>

    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @for($i = 0; $i < 4; $i++)
            <div class="flex flex-col gap-3.5 rounded-[18px] border border-[#C6C6CB]/50 bg-[#FBF8FF] p-4 dark:border-[#46474B]/60 dark:bg-[#1E1F26]">
                <div class="flex items-center justify-between gap-2">
                    <div class="space-y-1.5 flex-1">
                        <div class="motive-shimmer h-4 w-3/4 rounded-md"></div>
                        <div class="motive-shimmer h-3 w-1/2 rounded-md"></div>
                    </div>
                    <div class="motive-shimmer h-5 w-16 rounded-full"></div>
                </div>
                <div class="motive-shimmer aspect-video w-full rounded-xl"></div>
                <div class="flex items-center justify-between">
                    <div class="motive-shimmer h-5 w-20 rounded-md"></div>
                    <div class="motive-shimmer h-5 w-24 rounded-md"></div>
                </div>
                <div class="motive-shimmer h-9 w-full rounded-xl"></div>
            </div>
        @endfor
    </div>
</div>
