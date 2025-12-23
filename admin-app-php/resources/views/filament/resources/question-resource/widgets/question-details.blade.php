<div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Детали вопроса</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Основная информация -->
        <div class="space-y-4">
            <div>
                <h4 class="text-sm font-medium text-gray-500">Текст вопроса</h4>
                <p class="mt-1 text-sm text-gray-900 whitespace-pre-wrap">{{ $question->question }}</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Тип вопроса</h4>
                <p class="mt-1 text-sm text-gray-900">
                    @switch($question->question_type)
                        @case('single_choice')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Один вариант
                            </span>
                            @break
                        @case('multiple_choice')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Несколько вариантов
                            </span>
                            @break
                        @case('text')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Текстовый ответ
                            </span>
                            @break
                        @case('code')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Код
                            </span>
                            @break
                        @default
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                {{ $question->question_type }}
                            </span>
                    @endswitch
                </p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Баллы</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $question->points }} баллов</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Порядок</h4>
                <p class="mt-1 text-sm text-gray-900">{{ $question->order }}</p>
            </div>

            <div>
                <h4 class="text-sm font-medium text-gray-500">Принадлежит</h4>
                <p class="mt-1 text-sm text-gray-900">
                    @if($question->questionable)
                        {{ $question->questionable->title ?? 'Без названия' }}
                    @else
                        <span class="text-gray-400">Не привязано</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Варианты ответов -->
        <div class="space-y-4">
            @if(in_array($question->question_type, ['single_choice', 'multiple_choice']) && $question->options)
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Варианты ответов</h4>
                    <div class="mt-2 space-y-2">
                        @foreach($question->options as $key => $option)
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                    {{ $key }}
                                </span>
                                <span class="text-sm text-gray-900 {{ in_array($key, (array)($question->correct_answers ?? [])) ? 'font-semibold text-green-600' : '' }}">
                                    {{ $option }}
                                    @if(in_array($key, (array)($question->correct_answers ?? [])))
                                        <span class="ml-1 text-green-500">✓</span>
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($question->correct_answers)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500">Правильные ответы</h4>
                        <div class="mt-2">
                            @foreach((array)$question->correct_answers as $correctAnswer)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-2">
                                    {{ $correctAnswer }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            @if($question->correct_answers && !in_array($question->question_type, ['single_choice', 'multiple_choice']))
                <div>
                    <h4 class="text-sm font-medium text-gray-500">Правильный ответ</h4>
                    <div class="mt-2 p-3 bg-gray-50 rounded-md">
                        @if(is_array($question->correct_answers))
                            <pre class="text-sm text-gray-900 whitespace-pre-wrap">{{ implode("\n", $question->correct_answers) }}</pre>
                        @else
                            <pre class="text-sm text-gray-900 whitespace-pre-wrap">{{ $question->correct_answers }}</pre>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Объяснение -->
    @if($question->explanation)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h4 class="text-sm font-medium text-gray-500">Объяснение ответа</h4>
            <p class="mt-2 text-sm text-gray-700 whitespace-pre-wrap">{{ $question->explanation }}</p>
        </div>
    @endif

    <!-- Метаданные -->
    @if($question->metadata && count($question->metadata) > 0)
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h4 class="text-sm font-medium text-gray-500 mb-3">Метаданные</h4>
            <div class="bg-gray-50 rounded-md p-4">
                <dl class="grid grid-cols-1 gap-2">
                    @foreach($question->metadata as $key => $value)
                        <div class="flex">
                            <dt class="text-sm font-medium text-gray-500 w-1/3">{{ $key }}:</dt>
                            <dd class="text-sm text-gray-900">
                                @if(is_array($value))
                                    {{ json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                @else
                                    {{ $value }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    @endif
</div>
