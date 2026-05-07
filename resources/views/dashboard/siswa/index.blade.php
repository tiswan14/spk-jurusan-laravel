<x-app-layout>

    <x-slot name="title">
        Data Siswa | SPK Jurusan
    </x-slot>

    <div class='p-6 pb-0'>

        <x-dashboard.page-header title="Data Siswa" description="Daftar seluruh akun siswa" icon="fa-solid fa-users" />

    </div>

    <div class='p-6'>

        <x-dashboard.table>

            <thead class='bg-slate-50 border-b border-slate-200'>

                <tr>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        No
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        Nama
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        Email
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        Asal Sekolah
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        Matematika
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        English
                    </th>

                    <th class='px-6 py-4 text-left font-semibold text-slate-700'>
                        IPA
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse ($users as $user)
                    <tr class='border-b border-slate-100 hover:bg-slate-50'>

                        <td class='px-6 py-4'>
                            {{ $loop->iteration }}
                        </td>

                        <td class='px-6 py-4 font-medium text-slate-800'>
                            {{ $user->name }}
                        </td>

                        <td class='px-6 py-4 text-slate-600'>
                            {{ $user->email }}
                        </td>

                        <td class='px-6 py-4 text-slate-600'>
                            {{ $user->student?->school_origin ?? '-' }}
                        </td>

                        <td class='px-6 py-4'>
                            {{ $user->student?->math ?? '-' }}
                        </td>

                        <td class='px-6 py-4'>
                            {{ $user->student?->english ?? '-' }}
                        </td>

                        <td class='px-6 py-4'>
                            {{ $user->student?->ipa ?? '-' }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan='7' class='px-6 py-10 text-center text-slate-500'>
                            Data siswa belum tersedia
                        </td>

                    </tr>
                @endforelse

            </tbody>

        </x-dashboard.table>

    </div>

</x-app-layout>
