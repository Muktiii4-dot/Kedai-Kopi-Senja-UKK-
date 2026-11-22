@if(session('import_report'))

    @php($report = session('import_report'))

    <div class="mb-5 rounded-xl border border-[#DEBBA5] bg-white p-4 text-sm text-[#6E402E]">

        <h3 class="font-semibold">
            {{ $report['title'] }} selesai
        </h3>

        <p class="mt-1">
            Berhasil:
            <strong>{{ $report['created'] }}</strong>

            · Dilewati:
            <strong>{{ $report['skipped'] }}</strong>
        </p>

        @if(count($report['errors']))

            <details class="mt-3">

                <summary class="cursor-pointer font-medium">
                    Lihat catatan ({{ count($report['errors']) }})
                </summary>

                <ul class="mt-2 max-h-48 list-disc space-y-1 overflow-y-auto pl-5">

                    @foreach($report['errors'] as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </details>

        @endif

    </div>

@endif