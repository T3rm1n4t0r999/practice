@php
    $options = $get('options_formatted') ?? [];
    $questionType = $get('question_type');
@endphp

@if(count($options) > 0)
    <div class="space-y-2">
        <p class="text-sm font-medium text-gray-700">Предпросмотр вариантов:</p>
        <div class="border rounded-lg divide-y">
            @foreach($options as $option)
                @if(!empty($option['key']) && !empty($option['value']))
                    <div class="p-3 flex items-start space-x-3">
                        @if($questionType === 'single_choice')
                            <div class="flex items-center h-5 mt-1">
                                <input type="radio" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300" disabled>
                            </div>
                        @elseif($questionType === 'multiple_choice')
                            <div class="flex items-center h-5 mt-1">
                                <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" disabled>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded">{{ $option['key'] }}</span>
                            <span class="ml-2 text-gray-900">{{ $option['value'] }}</span>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@else
    <p class="text-sm text-gray-500">Добавьте варианты ответов для предпросмотра</p>
@endif
