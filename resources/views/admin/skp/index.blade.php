<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight dark:text-gray-100">SKP — Rekap Master Data Harian</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <form method="GET" action="{{ route('skp.index') }}" class="flex flex-wrap items-end gap-3">
                    <input type="hidden" name="periode" value="{{ $periode }}" />
                    <div>
                        <x-input-label for="tahun" value="Tahun" />
                        <input type="number" name="tahun" id="tahun" value="{{ $year }}" min="2000" max="2100"
                               class="mt-1 block w-28 border-gray-300 focus:border-teal-500 focus:ring-teal-500 rounded-md shadow-sm text-sm" />
                    </div>
                    <x-primary-button>Tampilkan</x-primary-button>
                </form>

                <div class="inline-flex overflow-hidden rounded-md border border-teal-600 shadow-sm">
                    <a href="{{ route('skp.index', ['tahun' => $year, 'periode' => 'bulan']) }}"
                       class="px-4 py-2 text-xs font-semibold uppercase tracking-widest transition ease-in-out duration-150 {{ $periode === 'bulan' ? 'bg-teal-600 text-white' : 'bg-white text-teal-700 hover:bg-teal-50 dark:bg-gray-800 dark:text-teal-400 dark:hover:bg-gray-700' }}">
                        Per Bulan
                    </a>
                    <a href="{{ route('skp.index', ['tahun' => $year, 'periode' => 'kuartal']) }}"
                       class="px-4 py-2 text-xs font-semibold uppercase tracking-widest transition ease-in-out duration-150 border-s border-teal-600 {{ $periode === 'kuartal' ? 'bg-teal-600 text-white' : 'bg-white text-teal-700 hover:bg-teal-50 dark:bg-gray-800 dark:text-teal-400 dark:hover:bg-gray-700' }}">
                        Per 3 Bulan
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg dark:bg-gray-800">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/40">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap dark:text-gray-400">
                                {{ $periode === 'kuartal' ? 'Kuartal' : 'Bulan' }}
                            </th>
                            @foreach ($columns as $label)
                                <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase whitespace-nowrap dark:text-gray-400">{{ $label }}</th>
                            @endforeach
                            <th class="px-3 py-3 text-right text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                        @foreach ($tableRows as $row)
                            <tr>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap dark:text-gray-100">{{ $row['label'] }}</td>
                                @foreach ($row['cells'] as $sum)
                                    <td class="px-3 py-3 text-sm text-gray-700 text-right dark:text-gray-300">{{ $sum }}</td>
                                @endforeach
                                <td class="px-3 py-3 text-sm font-semibold text-teal-700 text-right dark:text-teal-400">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-700/40">
                        <tr>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900 uppercase dark:text-gray-100">Total {{ $year }}</td>
                            @foreach ($footer as $sum)
                                <td class="px-3 py-3 text-sm font-semibold text-gray-900 text-right dark:text-gray-100">{{ $sum }}</td>
                            @endforeach
                            <td class="px-3 py-3 text-sm font-semibold text-teal-700 text-right dark:text-teal-400">{{ $footerTotal }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Angka merupakan rekap {{ $periode === 'kuartal' ? 'per kuartal (3 bulan)' : 'per bulan' }} dari Master Data Harian KUA tahun {{ $year }}.
            </p>
        </div>
    </div>
</x-app-layout>
