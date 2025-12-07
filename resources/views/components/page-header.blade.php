<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-2">
    {{-- Judul Halaman --}}
    <div class="w-full sm:w-auto">
        <h1 class="text-xl sm:text-2xl font-bold mb-1 sm:mb-0 break-words">
            {{ $title }}
        </h1>
    </div>

    {{-- Breadcrumb --}}
    <div class="w-full sm:w-auto overflow-x-auto">
        <nav
            class="flex items-center px-4 py-2 text-gray-700 border border-gray-200 rounded-lg bg-gray-50
                   dark:bg-gray-800 dark:border-gray-700 whitespace-nowrap"
            aria-label="Breadcrumb"
        >
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                @foreach($breadcrumbs as $breadcrumb)
                    <li class="inline-flex items-center">
                        @if(!$loop->last)
                            <a href="{{ $breadcrumb['url'] ?? '#' }}"
                               class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                                @if(isset($breadcrumb['icon']))
                                    {!! $breadcrumb['icon'] !!}
                                @endif
                                <span class="truncate max-w-[120px] sm:max-w-none">{{ $breadcrumb['label'] }}</span>
                            </a>
                            <svg class="rtl:rotate-180 block w-3 h-3 mx-1 text-gray-400 shrink-0"
                                 aria-hidden="true"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 6 10">
                                <path stroke="currentColor"
                                      stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="m1 9 4-4-4-4"/>
                            </svg>
                        @else
                            <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2 dark:text-gray-400 truncate max-w-[120px] sm:max-w-none">
                                {{ $breadcrumb['label'] }}
                            </span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </nav>
    </div>
</div>
