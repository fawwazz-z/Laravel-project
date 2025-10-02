<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Student List</h1>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-2xl 
                       shadow-2xl shadow-[rgba(26, 25, 25, 0.25)] 
                       hover:shadow-[rgba(0, 0, 0, 0.35)] 
                       transition-shadow duration-300 ease-in-out overflow-hidden bg-white">
          <thead>
            <tr class="bg-gradient-to-r from-gray-100 to-indigo-100 text-indigo-800 text-left">
                <th class="px-6 py-3 text-sm font-semibold">id</th>
                <th class="px-6 py-3 text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-sm font-semibold">Grade</th>
                <th class="px-6 py-3 text-sm font-semibold">birthday</th>
                <th class="px-6 py-3 text-sm font-semibold">Email</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @foreach ($students as $student)
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $student->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $student->classroom->name}}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $student->birthday }}</td>
                        <td class="px-6 py-4 text-sm text-indigo-600 font-medium">{{ $student->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
