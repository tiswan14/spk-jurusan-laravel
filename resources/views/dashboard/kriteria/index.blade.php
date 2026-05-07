<x-app-layout>

    <x-slot name="title">
        Data Kriteria | SPK Jurusan
    </x-slot>

    <div x-data="{
        openCreateModal: false,
        openEditModal: false,
        selectedCriterion: {
            id: '',
            code: '',
            name: '',
            description: '',
            weight: '',
            type: '',
        },
    }">

        <div class='p-6'>
            <x-dashboard.page-header title="Data Kriteria" description="Daftar seluruh kriteria penilaian SPK"
                icon="fa-solid fa-list-check" buttonText="Tambah Kriteria" buttonAction="openCreateModal = true" />


            <x-dashboard.table>

                <thead class='bg-slate-50 border-b border-slate-200'>

                    <tr>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            No
                        </th>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            Kode
                        </th>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            Nama Kriteria
                        </th>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            Deskripsi
                        </th>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            Bobot
                        </th>

                        <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                            Tipe
                        </th>

                        <th class='px-6 py-4 text-center font-semibold text-slate-700'>
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($kriteria as $criterion)
                        <tr class='border-b border-slate-100 hover:bg-slate-50'>

                            <td class='px-6 py-4'>
                                {{ $loop->iteration }}
                            </td>

                            <td class='px-6 py-4 font-medium text-slate-800'>
                                {{ $criterion->code }}
                            </td>

                            <td class='px-6 py-4 text-slate-700'>
                                {{ $criterion->name }}
                            </td>

                            <td class='px-6 py-4 text-slate-600'>
                                {{ $criterion->description ?? '-' }}
                            </td>

                            <td class='px-6 py-4'>
                                {{ $criterion->weight }}
                            </td>

                            <td class='px-6 py-4'>

                                @if ($criterion->type === 'benefit')
                                    <span
                                        class='px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700'>
                                        Benefit
                                    </span>
                                @else
                                    <span class='px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700'>
                                        Cost
                                    </span>
                                @endif

                            </td>

                            <td class='px-6 py-4'>

                                <div class='flex items-center justify-center gap-2'>

                                    <!-- EDIT -->
                                    <button type='button'
                                        @click="
    openEditModal = true

    selectedCriterion = JSON.parse(
        JSON.stringify(
            @js([
    'id' => $criterion->id,
    'code' => $criterion->code,
    'name' => $criterion->name,
    'description' => $criterion->description,
    'weight' => $criterion->weight,
    'type' => $criterion->type,
])
        )
    )
"
                                        class='w-10 h-10 rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition duration-200'>
                                        <i class='fa-solid fa-pen'></i>
                                    </button>

                                    <!-- DELETE -->
                                    <form action='{{ route('dashboard.kriteria.destroy', $criterion->id) }}'
                                        method='POST'>
                                        @csrf
                                        @method('DELETE')

                                        <button type='submit'
                                            class='w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition duration-200'>
                                            <i class='fa-solid fa-trash'></i>
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <x-dashboard.empty colspan="7" message="Data kriteria belum tersedia" />
                    @endforelse

                </tbody>

            </x-dashboard.table>


            <x-dashboard.modal name="openCreateModal" title="Tambah Kriteria">
                @include('dashboard.kriteria.create-modal')
            </x-dashboard.modal>

            <x-dashboard.modal name="openEditModal" title="Edit Kriteria" icon="fa-solid fa-pen">
                @include('dashboard.kriteria.edit-modal')
            </x-dashboard.modal>
        </div>

    </div>



</x-app-layout>
