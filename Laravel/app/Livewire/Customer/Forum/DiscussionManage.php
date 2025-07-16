<?php

namespace App\Livewire\Customer\Forum;

use App\Models\ForumSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;

trait DiscussionManage
{
    public $title = '';

    public $content = '';

    public $section = '';

    public function discussionform(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Título')
                    ->placeholder('Escribe aquí el título de la discusión')
                    ->required()
                    ->maxLength(255)
                    ->minLength(1)
                    ->extraAttributes([
                        'class' => 'focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 border-gray-300 rounded-md',
                    ]),

                Textarea::make('content')
                    ->label('Cuerpo de la discusión')
                    ->placeholder('Escribe aquí el contenido de la discusión')
                    ->required()
                    ->rows(4)
                    ->extraAttributes([
                        'class' => 'focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 border-gray-300 rounded-md resize-none',
                    ])
                    ->minLength(1),

                Select::make('section')
                    ->label('Sección')
                    ->placeholder('Selecciona una sección')
                    ->options(
                        ForumSection::all()->pluck('name', 'id')->mapWithKeys(
                            fn ($name, $id) => [$id => ucfirst($name)]
                        )->toArray()
                    )
                    ->required()
                    ->extraAttributes([
                        'class' => 'focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 border-gray-300 rounded-md',
                    ]),
            ])
            ->columns(1)
            ->extraAttributes([
                'class' => '!gap-0 px-4 py-6',
                'style' => 'display: block !important;',
            ])
            ->statePath('');
    }
}
