<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\LessonMaterial;
use App\Models\LessonTask;
use App\Models\Question;
use App\Models\Student;
use App\Models\StudentCourse;
use App\Models\StudentProgress;
use App\Models\Homework;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    private array $courses = [];
    private array $modules = [];
    private array $lessons = [];
    private array $lessonMaterials = [];
    private array $tasks = [];
    private array $questions = [];
    private array $homeworks = [];
    private ?Student $student = null;

    public function run(): void
    {
        $this->command->info('🚀 Начинаем заполнение базы данными для подготовки к ЕГЭ...');

        // Очищаем базу
        $this->clearDatabase();

        // Создаем тестовые данные
        $this->createStudent();
        $this->createCourses();
        $this->createModules();
        $this->createLessons();
        $this->createLessonMaterials();
        $this->createTasks();
        $this->createQuestions();
        //$this->createHomeworks();
        $this->addCoursesToStudent();

        $this->command->info('✅ База данных успешно заполнена данными для ЕГЭ!');
        $this->command->info('📊 Создано:');
        $this->command->info("   - Курсов: " . count($this->courses));
        $this->command->info("   - Модулей: " . count($this->modules));
        $this->command->info("   - Уроков: " . count($this->lessons));
        $this->command->info("   - Материалов: " . count($this->lessonMaterials));
        $this->command->info("   - Заданий: " . count($this->tasks));
        $this->command->info("   - Вопросов: " . count($this->questions));
        $this->command->info("   - Домашних заданий: " . count($this->homeworks));
    }

    private function clearDatabase(): void
    {
        $this->command->info('🧹 Очищаем базу данных...');

        // Удаляем в правильном порядке (с учетом внешних ключей)
        StudentProgress::query()->delete();
        StudentCourse::query()->delete();
        Question::query()->delete();
        Homework::query()->delete();
        LessonTask::query()->delete();
        LessonMaterial::query()->delete();
        Lesson::query()->delete();
        Module::query()->delete();
        Course::query()->delete();
        Student::query()->delete();

        $this->command->info('✅ База данных очищена');
    }

    private function createStudent(): void
    {
        $this->command->info('👤 Создаем студента...');

        $this->student = Student::create([
            'telegram_id' => '5295612007',
            'firstname' => 'Иван',
            'lastname' => 'Петров',
        ]);

        $this->command->info("✅ Создан студент: {$this->student->firstname}");
    }

    private function createCourses(): void
    {
        $this->command->info('📚 Создаем курсы...');

        $coursesData = [
            [
                'title' => 'Русский язык ЕГЭ',
                'description' => 'Полная подготовка к ЕГЭ по русскому языку. Теория, практика, разбор всех заданий и сочинение.',
            ],
            [
                'title' => 'Математика ЕГЭ',
                'description' => 'Подготовка к ЕГЭ по математике профильного уровня. Решение задач, теория, разбор типовых заданий.',
            ]
        ];

        foreach ($coursesData as $courseData) {
            $this->courses[] = Course::create($courseData);
        }

        $this->command->info("✅ Создано " . count($this->courses) . " курсов");
    }

    private function createModules(): void
    {
        $this->command->info('📖 Создаем модули...');

        $modulesData = [];

        foreach ($this->courses as $course) {
            $courseTitle = $course->title;

            if (str_contains($courseTitle, 'Русский')) {
                $modulesData = array_merge($modulesData, [
                    [
                        'title' => 'Орфография',
                        'description' => 'Правописание корней, приставок, суффиксов и окончаний',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Пунктуация',
                        'description' => 'Знаки препинания в простом и сложном предложениях',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Лексика и фразеология',
                        'description' => 'Паронимы, синонимы, антонимы, фразеологизмы',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Сочинение',
                        'description' => 'Структура, клише, аргументация, речевые обороты',
                        'course_id' => $course->id,
                    ]
                ]);
            } elseif (str_contains($courseTitle, 'Математика')) {
                $modulesData = array_merge($modulesData, [
                    [
                        'title' => 'Алгебра',
                        'description' => 'Уравнения, неравенства, системы уравнений',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Геометрия',
                        'description' => 'Планиметрия и стереометрия',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Начала математического анализа',
                        'description' => 'Производные, интегралы, исследование функций',
                        'course_id' => $course->id,
                    ],
                    [
                        'title' => 'Теория вероятностей',
                        'description' => 'Комбинаторика, статистика, вероятность событий',
                        'course_id' => $course->id,
                    ]
                ]);
            }
        }

        foreach ($modulesData as $moduleData) {
            $this->modules[] = Module::create($moduleData);
        }

        $this->command->info("✅ Создано " . count($this->modules) . " модулей");
    }

    private function createLessons(): void
    {
        $this->command->info('📝 Создаем уроки...');

        $lessonsData = [];

        foreach ($this->modules as $module) {
            $moduleTitle = $module->title;

            if (str_contains($moduleTitle, 'Орфография')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Правописание корней',
                        'description' => 'Чередующиеся гласные в корне слова',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Правописание приставок',
                        'description' => 'Приставки ПРЕ- и ПРИ-',
                        'module_id' => $module->id,
                    ]
                ]);
            } elseif (str_contains($moduleTitle, 'Пунктуация')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Знаки препинания в сложном предложении',
                        'description' => 'Сложносочиненные и сложноподчиненные предложения',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Обособленные члены предложения',
                        'description' => 'Определения, обстоятельства, приложения',
                        'module_id' => $module->id,
                    ]
                ]);
            } elseif (str_contains($moduleTitle, 'Лексика')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Паронимы',
                        'description' => 'Смысловые различия паронимов',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Синонимы и антонимы',
                        'description' => 'Синонимические ряды и антонимические пары',
                        'module_id' => $module->id,
                    ]
                ]);
            } elseif (str_contains($moduleTitle, 'Алгебра')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Решение квадратных уравнений',
                        'description' => 'Дискриминант, теорема Виета',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Логарифмические уравнения',
                        'description' => 'Свойства логарифмов, решение уравнений',
                        'module_id' => $module->id,
                    ]
                ]);
            } elseif (str_contains($moduleTitle, 'Геометрия')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Теорема Пифагора',
                        'description' => 'Прямоугольные треугольники, решение задач',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Площади фигур',
                        'description' => 'Площадь треугольника, круга, трапеции',
                        'module_id' => $module->id,
                    ]
                ]);
            } elseif (str_contains($moduleTitle, 'Математический анализ')) {
                $lessonsData = array_merge($lessonsData, [
                    [
                        'title' => 'Производная функции',
                        'description' => 'Правила дифференцирования',
                        'module_id' => $module->id,
                    ],
                    [
                        'title' => 'Исследование функции',
                        'description' => 'Экстремумы, промежутки монотонности',
                        'module_id' => $module->id,
                    ]
                ]);
            }
        }

        foreach ($lessonsData as $lessonData) {
            $this->lessons[] = Lesson::create($lessonData);
        }

        $this->command->info("✅ Создано " . count($this->lessons) . " уроков");
    }

    private function createLessonMaterials(): void
    {
        $this->command->info('📚 Создаем обучающие материалы...');

        $materialsData = [];

        foreach ($this->lessons as $lesson) {
            $materialsData[] = [
                'title' => "Теория: {$lesson->title}",
                'content' => $this->generateTheoryContent($lesson->title),
                'order' => 1,
                'material_type' => 'theory',
                'lesson_id' => $lesson->id,
            ];
        }

        foreach ($materialsData as $materialData) {
            $this->lessonMaterials[] = LessonMaterial::create($materialData);
        }

        $this->command->info("✅ Создано " . count($this->lessonMaterials) . " материалов");
    }

    private function createTasks(): void
    {
        $this->command->info('📝 Создаем задания...');

        $tasksData = [];

        foreach ($this->lessons as $lesson) {
            $tasksData[] = [
                'title' => "Тест: {$lesson->title}",
                'description' => "Проверьте свои знания по теме '{$lesson->title}'",
                'max_score' => 0,
                'lesson_id' => $lesson->id,
            ];
        }

        foreach ($tasksData as $taskData) {
            $this->tasks[] = LessonTask::create($taskData);
        }

        $this->command->info("✅ Создано " . count($this->tasks) . " заданий");
    }

    private function createQuestions(): void
    {
        $this->command->info('❓ Создаем вопросы для заданий...');

        $questionsData = [];

        foreach ($this->tasks as $task) {
            $lessonTitle = $task->title;

            // Определяем тему вопросов по названию урока
            if (str_contains($lessonTitle, 'Паронимы')) {
                $questionsData = array_merge($questionsData, $this->createParonymsQuestions($task));
            } elseif (str_contains($lessonTitle, 'Правописание корней')) {
                $questionsData = array_merge($questionsData, $this->createRootSpellingQuestions($task));
            } elseif (str_contains($lessonTitle, 'Квадратные уравнения')) {
                $questionsData = array_merge($questionsData, $this->createQuadraticEquationsQuestions($task));
            } elseif (str_contains($lessonTitle, 'Теорема Пифагора')) {
                $questionsData = array_merge($questionsData, $this->createPythagorasQuestions($task));
            } elseif (str_contains($lessonTitle, 'Производная')) {
                $questionsData = array_merge($questionsData, $this->createDerivativeQuestions($task));
            } elseif (str_contains($lessonTitle, 'Знаки препинания')) {
                $questionsData = array_merge($questionsData, $this->createPunctuationQuestions($task));
            }
        }

        foreach ($questionsData as $questionData) {
            $this->questions[] = Question::create($questionData);
        }

        $this->command->info("✅ Создано " . count($this->questions) . " вопросов");
    }

    private function createHomeworks(): void
    {
        $this->command->info('🏠 Создаем домашние задания...');

        $homeworksData = [];

        // Создаем по одному домашнему заданию для каждого задания урока
        foreach ($this->tasks as $task) {
            $homeworksData[] = [
                'title' => "Домашняя работа: {$task->title}",
                'description' => "Дополнительные задания для закрепления материала по теме '{$task->title}'",
                'max_score' => 0,
                'task_id' => $task->id,
            ];
        }

        foreach ($homeworksData as $homeworkData) {
            $this->homeworks[] = Homework::create($homeworkData);
        }

        // Создаем вопросы для домашних заданий (дублируем вопросы из заданий)
        foreach ($this->homeworks as $homework) {
            $originalTask = LessonTask::find($homework->task_id);
            if ($originalTask) {
                $originalQuestions = $originalTask->questions;
                foreach ($originalQuestions as $originalQuestion) {
                    Question::create([
                        'question' => $originalQuestion->question,
                        'question_type' => $originalQuestion->question_type,
                        'options' => $originalQuestion->options,
                        'correct_answers' => $originalQuestion->correct_answers,
                        'points' => $originalQuestion->points,
                        'order' => $originalQuestion->order,
                        'questionable_id' => $homework->id,
                        'questionable_type' => 'homework',
                        'explanation' => $originalQuestion->explanation,
                    ]);
                }
            }
        }

        $this->command->info("✅ Создано " . count($this->homeworks) . " домашних заданий");
    }

    // Русский язык: вопросы по паронимам
    private function createParonymsQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'В каком предложении вместо слова ДИПЛОМАТ нужно употребить ДИПЛОМАНТ?',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => 'Известный российский ДИПЛОМАТ прибыл с официальным визитом.'],
                    ['key' => 'B', 'value' => 'Лена стала ДИПЛОМАТОМ конкурса юных пианистов.'],
                    ['key' => 'C', 'value' => 'Успех внешней политики государства во многом зависит от искусства ДИПЛОМАТОВ.'],
                    ['key' => 'D', 'value' => 'ДИПЛОМАТЫ Московского международного кинофестиваля получили памятные призы.'],
                ],
                'correct_answers' => ['B'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'ДИПЛОМАНТ - лицо, награжденное дипломом за успешное выступление на конкурсе, фестивале. ДИПЛОМАТ - должностное лицо, занимающееся дипломатической деятельностью.',
            ],
            [
                'question' => 'Выберите правильный вариант пары паронимов для заполнения пропусков:\nОн был совсем (1)______ ребёнком, когда произошли эти (2)______ события.',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => '(1) невежа (2) невежественный'],
                    ['key' => 'B', 'value' => '(1) невежда (2) невежественный'],
                    ['key' => 'C', 'value' => '(1) невежа (2) невежливый'],
                    ['key' => 'D', 'value' => '(1) невежда (2) невежливый'],
                ],
                'correct_answers' => ['B'],
                'points' => 1,
                'order' => 2,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'НЕВЕЖДА - малообразованный человек, неуч. НЕВЕЖЕСТВЕННЫЙ - lacking knowledge. НЕВЕЖА - грубый, невоспитанный человек.',
            ],
        ];
    }

    // Русский язык: правописание корней
    private function createRootSpellingQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'В каком слове пропущена буква Е?',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => 'заж..мать'],
                    ['key' => 'B', 'value' => 'выч..тать'],
                    ['key' => 'C', 'value' => 'прим..рять соседей'],
                    ['key' => 'D', 'value' => 'блест..щий'],
                ],
                'correct_answers' => ['D'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'В суффиксах причастий -ущ-/-ющ-, -ащ-/-ящ- перед -щ- пишется та же гласная, что и в неопределенной форме глагола: блестЕть - блестЯщий.',
            ],
        ];
    }

    // Математика: квадратные уравнения
    private function createQuadraticEquationsQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'Решите уравнение: x² - 5x + 6 = 0',
                'question_type' => 'multiple_choice',
                'options' => [
                    ['key' => 'A', 'value' => '2'],
                    ['key' => 'B', 'value' => '3'],
                    ['key' => 'C', 'value' => '-2'],
                    ['key' => 'D', 'value' => '-3'],
                ],
                'correct_answers' => ['A', 'B'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'D = 25 - 24 = 1, x₁ = (5 + 1)/2 = 3, x₂ = (5 - 1)/2 = 2',
            ],
            [
                'question' => 'Найдите дискриминант уравнения: 2x² - 4x + 1 = 0',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => '8'],
                    ['key' => 'B', 'value' => '12'],
                    ['key' => 'C', 'value' => '16'],
                    ['key' => 'D', 'value' => '20'],
                ],
                'correct_answers' => ['A'],
                'points' => 1,
                'order' => 2,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'D = b² - 4ac = (-4)² - 4*2*1 = 16 - 8 = 8',
            ],
        ];
    }

    // Математика: теорема Пифагора
    private function createPythagorasQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'В прямоугольном треугольнике катеты равны 6 см и 8 см. Найдите гипотенузу.',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => '10 см'],
                    ['key' => 'B', 'value' => '12 см'],
                    ['key' => 'C', 'value' => '14 см'],
                    ['key' => 'D', 'value' => '16 см'],
                ],
                'correct_answers' => ['A'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'c² = a² + b² = 6² + 8² = 36 + 64 = 100, c = √100 = 10 см',
            ],
        ];
    }

    // Математика: производные
    private function createDerivativeQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'Найдите производную функции: f(x) = 3x⁴ - 2x³ + 5x - 1',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => '12x³ - 6x² + 5'],
                    ['key' => 'B', 'value' => '12x³ - 6x² + 5x'],
                    ['key' => 'C', 'value' => '12x³ - 2x² + 5'],
                    ['key' => 'D', 'value' => '3x³ - 2x² + 5'],
                ],
                'correct_answers' => ['A'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'f(x) = 4*3x³ - 3*2x² + 5 = 12x³ - 6x² + 5',
            ],
        ];
    }

    // Русский язык: пунктуация
    private function createPunctuationQuestions(LessonTask $task): array
    {
        return [
            [
                'question' => 'В каком варианте ответа правильно указаны все цифры, на месте которых должны стоять запятые?\nСолнце (1) опускаясь за лес (2) бросало последние лучи (3) окрашивая верхушки деревьев (4) в багряный цвет.',
                'question_type' => 'single_choice',
                'options' => [
                    ['key' => 'A', 'value' => '1, 2, 3, 4'],
                    ['key' => 'B', 'value' => '1, 2, 3'],
                    ['key' => 'C', 'value' => '2, 3, 4'],
                    ['key' => 'D', 'value' => '1, 3, 4'],
                ],
                'correct_answers' => ['A'],
                'points' => 1,
                'order' => 1,
                'questionable_id' => $task->id,
                'questionable_type' => 'lesson_task',
                'explanation' => 'Запятые 1,2 выделяют деепричастный оборот "опускаясь за лес", запятая 3 - деепричастный оборот "окрашивая верхушки деревьев в багряный цвет".',
            ],
        ];
    }

    private function addCoursesToStudent(): void
    {
        $this->command->info('📚 Добавляем все курсы студенту...');

        $studentCoursesData = [];

        foreach ($this->courses as $course) {
            $studentCoursesData[] = [
                'student_id' => $this->student->id,
                'course_id' => $course->id,
                'granted_by' => 'system',
                'granted_at' => now(),
            ];
        }

        StudentCourse::insert($studentCoursesData);

        foreach ($this->courses as $course) {
            $this->command->info("   - {$course->title}");
        }
    }

    // Вспомогательные методы для генерации контента
    private function generateTheoryContent(string $lessonTitle): string
    {
        if (str_contains($lessonTitle, 'Паронимы')) {
            return "Паронимы - это слова, близкие по звучанию и морфемному составу, но различающиеся лексическим значением. Например: адресат (получатель) - адресант (отправитель), дипломат (специалист по международным отношениям) - дипломант (победитель конкурса).";

        } elseif (str_contains($lessonTitle, 'Правописание корней')) {
            return "Чередующиеся гласные в корнях: -бер-/-бир-, -дер-/-дир-, -мер-/-мир- и др. Выбор гласной зависит от суффикса -а- после корня: собирать (перед -а- пишется И), забрать (без -а- пишется Е).";

        } elseif (str_contains($lessonTitle, 'Квадратные уравнения')) {
            return "Квадратное уравнение имеет вид: ax² + bx + c = 0. Дискриминант D = b² - 4ac. Если D > 0 - два корня: x₁,₂ = (-b ± √D)/(2a); если D = 0 - один корень: x = -b/(2a); если D < 0 - корней нет. Теорема Виета: x₁ + x₂ = -b/a, x₁·x₂ = c/a.";

        } elseif (str_contains($lessonTitle, 'Теорема Пифагора')) {
            return "Теорема Пифагора: в прямоугольном треугольнике квадрат гипотенузы равен сумме квадратов катетов: c² = a² + b². Обратная теорема: если квадрат одной стороны равен сумме квадратов двух других, то треугольник прямоугольный.";

        } elseif (str_contains($lessonTitle, 'Производная')) {
            return "Производная функции f(x) в точке x₀ показывает скорость изменения функции. Основные правила: (xⁿ)' = n·xⁿ⁻¹, (const)' = 0, (f+g)' = f' + g'. Геометрический смысл: производная равна тангенсу угла наклона касательной.";

        } else {
            return "Теоретический материал по теме: {$lessonTitle}. Изучите основные понятия, правила и методы решения задач для успешной подготовки к ЕГЭ.";
        }
    }
}
