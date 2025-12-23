<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm font-medium text-gray-500">Количество уроков</div>
        <div class="text-2xl font-bold text-gray-900">{{ $record->lessons_count }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm font-medium text-gray-500">Курс</div>
        <div class="text-lg font-semibold text-indigo-600">{{ $record->course->title }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm font-medium text-gray-500">Создан</div>
        <div class="text-lg font-semibold text-gray-600">{{ $record->created_at->format('d.m.Y') }}</div>
    </div>
</div>
