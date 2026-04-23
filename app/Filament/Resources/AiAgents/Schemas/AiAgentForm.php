<?php

namespace App\Filament\Resources\AiAgents\Schemas;

use Filament\Schemas\Components\Select;
use Filament\Schemas\Components\Textarea;
use Filament\Schemas\Components\TextInput;
use Filament\Schemas\Components\Toggle;
use Filament\Schemas\Schema;

class AiAgentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Textarea::make('system_prompt')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Select::make('model')
                    ->options([
                        'gemini-1.5-flash' => 'Gemini 1.5 Flash',
                        'gemini-1.5-pro' => 'Gemini 1.5 Pro',
                    ])
                    ->default('gemini-1.5-flash')
                    ->required(),
                Toggle::make('is_active')
                    ->default(true)
                    ->required(),
            ]);
    }
}
