<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    // Monta o formulário visual
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // Aqui trocamos 'email' por 'name'
                TextInput::make('name')
                    ->label('Login / Usuário')
                    ->required()
                    ->autofocus(),
                
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
            ])
            ->statePath('data');
    }

    // Diz ao Laravel para autenticar buscando pelo 'name' e não pelo 'email'
    protected function getCredentialsFromFormData(array $data): array
    {
        return [
            'name' => $data['name'],
            'password' => $data['password'],
        ];
    }
}