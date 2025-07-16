<?php

namespace App\Livewire\Customer\Forum;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;

trait ReplyManage
{
    public function replyForm(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('content')
                    ->required()
                    ->hiddenLabel()
                    ->placeholder('Escribe aquí el contenido de la respuesta')
                    ->extraAttributes(['class' => 'max-h-32'])
                    ->minLength(1),
            ])
            ->columns(1)
            ->extraAttributes([
                'class' => '!gap-0 p-2', // Elimina el gap del grid
                'style' => 'display: block !important;', // Fuerza display block en lugar de grid
            ]);
    }
}
