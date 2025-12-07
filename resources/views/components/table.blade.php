@props([
    'headers' => [],
    'rows' => [],
    'actions' => true,
    'emptyText' => 'Belum ada data',
])

<div class="overflow-x-auto w-full">
    <table class="w-full border border-gray-300 text-sm md:text-base">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                @foreach ($headers as $header)
                    <th class="border p-2 text-left whitespace-nowrap">{!! $header !!}</th>
                @endforeach
                @if ($actions)
                    <th class="border p-2 text-center whitespace-nowrap">Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($rows as $row)
                <tr class="hover:bg-gray-50 transition">
                    @foreach ($row as $col)
                        <td class="border p-2 align-top">{!! $col !!}</td>
                    @endforeach

                    @if ($actions && isset($row['actions']))
                        <td class="border p-2 text-center">
                            <div class="flex justify-center flex-wrap gap-2">
                                {!! $row['actions'] !!}
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}"
                        class="border p-2 text-center text-gray-500">
                        {!! $emptyText !!}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
