<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Navigation\NavigationItem;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;
    
    // Oculta o menu padrão "Veículos" para usarmos os nossos personalizados abaixo
    protected static bool $shouldRegisterNavigation = true;

    // AQUI ESTÁ A MÁGICA: Criamos 3 menus manuais que apontam para a mesma lista, mas já filtrada
    public static function getNavigationItems(): array
    {
        return [
            NavigationItem::make('Verdes (Servidores)')
                ->url(static::getUrl('index', ['tableFilters' => ['sticker_color' => ['value' => 'verde']]]))
                ->icon('heroicon-o-check-circle')
                ->group('Controle de Acesso')
                ->sort(1),

            NavigationItem::make('Amarelos (Segurança)')
                ->url(static::getUrl('index', ['tableFilters' => ['sticker_color' => ['value' => 'amarelo']]]))
                ->icon('heroicon-o-exclamation-triangle')
                ->group('Controle de Acesso')
                ->sort(2),

            NavigationItem::make('Roxos (Chefia)')
                ->url(static::getUrl('index', ['tableFilters' => ['sticker_color' => ['value' => 'roxo']]]))
                ->icon('heroicon-o-star')
                ->group('Controle de Acesso')
                ->sort(3),
                
            // Um menu extra para ver TODOS, caso precise
            NavigationItem::make('Todos os Veículos')
                ->url(static::getUrl('index'))
                ->icon('heroicon-o-truck')
                ->group('Administração')
                ->sort(99),
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identificação')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('sticker_number')
                            ->label('Nº Adesivo')
                            ->numeric()
                            ->required(),
                        Forms\Components\Select::make('sticker_color')
                            ->label('Cor do Adesivo')
                            ->options([
                                'verde' => 'Verde',
                                'amarelo' => 'Amarelo',
                                'roxo' => 'Roxo',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('license_plate')
                            ->label('Placa')
                            ->required()
                            ->extraInputAttributes(['style' => 'text-transform: uppercase']),
                    ]),

                Forms\Components\Section::make('Dados')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('owner_name')->label('Proprietário')->required(),
                        Forms\Components\TextInput::make('sector')->label('Setor'),
                        Forms\Components\TextInput::make('phone')->label('Telefone'),
                        Forms\Components\TextInput::make('vehicle_model')->label('Modelo'),
                    ]),
                    
                Forms\Components\Textarea::make('notes')->label('Observações')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sticker_number')->label('Nº')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('sticker_color')
                    ->label('Cor')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verde' => 'success',
                        'amarelo' => 'warning',
                        'roxo' => 'info',
                    }),
                Tables\Columns\TextColumn::make('license_plate')->label('Placa')->weight('bold')->searchable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Proprietário')->searchable(),
                Tables\Columns\TextColumn::make('sector')->label('Setor')->sortable(),
                Tables\Columns\TextColumn::make('phone')->label('Tel')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // O filtro precisa existir para o menu funcionar
                SelectFilter::make('sticker_color')
                    ->options([
                        'verde' => 'Verde',
                        'amarelo' => 'Amarelo',
                        'roxo' => 'Roxo',
                    ]),
            ])
            // Use esta linha SE a ordenação ficar bagunçada (1, 10, 2...):
            ->modifyQueryUsing(fn ($query) => $query->orderByRaw('CAST(sticker_number AS UNSIGNED) ASC'));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}