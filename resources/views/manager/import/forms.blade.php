<div class="mb-4 rounded-xl border border-[#DEBBA5]/70 bg-white p-4">

    <form
        method="POST"
        action="{{ $action }}"
        enctype="multipart/form-data"
        class="flex flex-col gap-3 sm:flex-row sm:items-end"
    >
        @csrf

        <div class="min-w-0 flex-1">

            <label class="mb-1 block text-xs font-semibold text-[#6E402E]">
                Import {{ $label }} (.csv)
            </label>

            <input
                type="file"
                name="csv"
                accept=".csv,text/csv"
                required
                class="w-full rounded-lg border border-[#DEBBA5] bg-[#F8F3ED] p-2 text-xs text-[#6E402E]"
            >

            <p class="mt-1 text-[10px] text-[#6E402E]/60">
                Maksimal 5 MB. Import langsung diproses;
                data yang duplikat atau tidak valid dilewati.
            </p>

            <a
                href="{{ asset('template-csv/'.$template) }}"
                download
                class="mt-2 inline-block text-xs font-medium text-[#6E402E] underline"
            >
                Download template {{ $template }}
            </a>

        </div>

        <button
            type="submit"
            class="rounded-lg border border-[#6E402E] bg-white px-4 py-2.5 text-xs font-semibold text-[#6E402E] hover:bg-[#DEBBA5]/30"
        >
            Import CSV
        </button>

    </form>

</div>