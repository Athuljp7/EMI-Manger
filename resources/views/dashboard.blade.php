<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800 border border-green-100">
                    {{ session('status') }}
                </div>
            @endif

            <section class="space-y-4">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Loans</h3>
                        <p class="mt-1 text-sm text-gray-600">Hit process to rebuild the EMI grid from these rows.</p>
                    </div>
                    <form method="POST" action="{{ route('loans.process') }}">
                        @csrf
                        <x-primary-button type="submit">Process data</x-primary-button>
                    </form>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6 text-gray-900">
                        <div class="w-full min-w-0 overflow-x-auto rounded-md border border-gray-200">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-medium text-gray-700">#</th>
                                        <th class="px-4 py-2 text-left font-medium text-gray-700">Client</th>
                                        <th class="px-4 py-2 text-left font-medium text-gray-700"># pmts</th>
                                        <th class="px-4 py-2 text-left font-medium text-gray-700">First</th>
                                        <th class="px-4 py-2 text-left font-medium text-gray-700">Last</th>
                                        <th class="px-4 py-2 text-right font-medium text-gray-700">Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($loans as $loan)
                                        <tr>
                                            <td class="px-4 py-2 whitespace-nowrap">{{ $loan->id }}</td>
                                            <td class="px-4 py-2 whitespace-nowrap">{{ $loan->clientid }}</td>
                                            <td class="px-4 py-2 whitespace-nowrap">{{ $loan->num_of_payment }}</td>
                                            <td class="px-4 py-2 whitespace-nowrap">{{ $loan->first_payment_date->format('Y-m-d') }}</td>
                                            <td class="px-4 py-2 whitespace-nowrap">{{ $loan->last_payment_date->format('Y-m-d') }}</td>
                                            <td class="px-4 py-2 whitespace-nowrap text-right">{{ number_format((float) $loan->loan_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">Nothing in loan_details.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <section class="space-y-4">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">EMI by month</h3>
                    <p class="mt-1 text-sm text-gray-600">Scroll sideways if the month columns don’t fit.</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6 text-gray-900 min-w-0">
                        @if ($emiRows->isEmpty())
                            <p class="text-center text-gray-500 py-8 text-sm">Run process data first — nothing to show yet.</p>
                        @else
                            <div class="emi-allocation-scroll relative w-full max-w-full min-w-0 overscroll-x-contain rounded-md border border-gray-200 bg-slate-50/80 pb-1 shadow-inner">
                                <table class="min-w-max w-max text-xs sm:text-sm border-collapse">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="sticky left-0 z-20 px-3 py-2 text-left font-medium text-gray-700 whitespace-nowrap bg-gray-50 border-r border-gray-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.08)]" scope="col">Client</th>
                                            @foreach ($monthColumns as $column)
                                                <th class="px-3 py-2 text-right font-medium text-gray-700 whitespace-nowrap bg-gray-50" scope="col">{{ $column }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        @foreach ($emiRows as $row)
                                            <tr>
                                                <td class="sticky left-0 z-10 px-3 py-2 whitespace-nowrap font-medium bg-white border-r border-gray-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.06)]">{{ $row->clientid }}</td>
                                                @foreach ($monthColumns as $column)
                                                    <td class="px-3 py-2 whitespace-nowrap text-right tabular-nums">{{ number_format((float) ($row->{$column} ?? 0), 2) }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
