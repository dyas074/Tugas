<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            {{ __('📋 Dashboard Tugas') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-xl p-8">
                <h1 class="text-3xl font-semibold mb-6 text-gray-800">Tugas yang Belum Selesai</h1>

                @if ($tasks->isEmpty())
                    <div class="text-center py-10 text-gray-500 text-lg">
                        🎉 Semua tugas telah diselesaikan! 
                    </div>
                @else
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($tasks as $task)
                            @php
                                $isDeadline = ($task->due_date && $task->due_date >= $now && $task->due_date <= $threeDaysLater);
                                $isOverdue = ($task->due_date && $task->due_date < $now);
                            @endphp

                            <div class="bg-gray-50 rounded-xl p-5 shadow hover:shadow-md transition duration-300 border 
                                @if($isOverdue) border-red-400 
                                @elseif($isDeadline) border-yellow-400 
                                @else border-gray-200 @endif">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-xl font-semibold text-gray-800">
                                        {{ $task->title }}
                                    </h3>

                                    @if($isOverdue)
                                        <span class="text-xs bg-red-100 text-red-800 font-medium px-2 py-1 rounded-full">Terlambat</span>
                                    @elseif($isDeadline)
                                        <span class="text-xs bg-yellow-100 text-yellow-800 font-medium px-2 py-1 rounded-full">Deadline</span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-600 mt-2">{{ $task->description }}</p>

                                <p class="text-sm text-gray-500 mt-1">
                                    📅 Jatuh Tempo: 
                                    <span class="font-medium">
                                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->translatedFormat('d M Y') : 'N/A' }}
                                    </span>
                                </p>

                                <div class="mt-4 flex justify-between items-center">
                                    <form action="{{ route('tasks.complete', $task) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-2 px-4 rounded-md">
                                            Tandai Selesai
                                        </button>
                                    </form>

                                    <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium transition duration-150">
                                        ✏️ Edit
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
