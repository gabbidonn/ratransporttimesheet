<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ShiftResource\Pages;
use App\Models\Shift;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ShiftResource extends Resource
{
    protected static ?string $model = Shift::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Timesheets';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Shift Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Driver')
                            ->options(User::pluck('name', 'id'))
                            ->default(fn () => Auth::id())
                            ->visible(fn () => Auth::user()?->isManager())
                            ->required(),

                        Forms\Components\DatePicker::make('date')
                            ->default(now())
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('status')
                            ->options([
                                'working' => 'Working Shift',
                                'holiday' => 'Holiday',
                                'sick' => 'Sick Leave',
                                'rest' => 'Rest Day',
                            ])
                            ->default('working')
                            ->live()
                            ->required(),

                        Forms\Components\TextInput::make('vehicle_reg')
                            ->label('Vehicle Reg')
                            ->default(fn () => Shift::where('user_id', Auth::id())->latest('date')->value('vehicle_reg') ?? 'RA02 TRA')
                            ->required()
                            ->visible(fn (Get $get) => $get('status') === 'working'),

                        Forms\Components\TextInput::make('plant')
                            ->default('Tamworth')
                            ->required()
                            ->visible(fn (Get $get) => $get('status') === 'working'),
                    ]),

                Forms\Components\Section::make('Working Hours')
                    ->columns(3)
                    ->visible(fn (Get $get) => $get('status') === 'working')
                    ->schema([
                        Forms\Components\TimePicker::make('start_time')
                            ->default('07:00')
                            ->seconds(false)
                            ->required(),

                        Forms\Components\TimePicker::make('finish_time')
                            ->default('16:00')
                            ->seconds(false)
                            ->required(),

                        Forms\Components\TextInput::make('break_minutes')
                            ->label('Break (Mins)')
                            ->numeric()
                            ->default(45)
                            ->required(),
                    ]),

                Forms\Components\Section::make('Mileage, Fuel & Loads')
                    ->columns(2)
                    ->visible(fn (Get $get) => $get('status') === 'working')
                    ->schema([
                        Forms\Components\TextInput::make('start_miles')
                            ->label('Start Miles')
                            ->numeric()
                            ->default(fn () => Shift::where('user_id', Auth::id())->latest('date')->value('finish_miles'))
                            ->required(),

                        Forms\Components\TextInput::make('finish_miles')
                            ->label('Finish Miles')
                            ->numeric()
                            ->gte('start_miles')
                            ->required(),

                        Forms\Components\TextInput::make('diesel_litres')
                            ->label('Diesel (Litres)')
                            ->numeric(),

                        Forms\Components\TextInput::make('adblue_litres')
                            ->label('AdBlue (Litres)')
                            ->numeric(),

                        Forms\Components\TextInput::make('loads')
                            ->numeric()
                            ->default(0),

                        Forms\Components\TextInput::make('overtime_hours')
                            ->label('OT Hours')
                            ->numeric(),

                        Forms\Components\Toggle::make('is_night_out')
                            ->label('Night Out (N/O)'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->date('D d M Y')->sortable(),
                Tables\Columns\TextColumn::make('user.name')->label('Driver')->visible(fn () => Auth::user()?->isManager()),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'working' => 'success',
                        'holiday' => 'warning',
                        'sick' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('vehicle_reg')->label('Reg'),
                Tables\Columns\TextColumn::make('plant')->label('Plant'),
                Tables\Columns\TextColumn::make('total_hours')
                    ->label('Hours')
                    ->summarize(Sum::make()->label('Total Hrs')),
                Tables\Columns\TextColumn::make('total_miles')
                    ->label('Miles')
                    ->summarize(Sum::make()->label('Total Mi')),
                Tables\Columns\TextColumn::make('diesel_litres')
                    ->label('Diesel (L)')
                    ->summarize(Sum::make()->label('Total Diesel')),
                Tables\Columns\TextColumn::make('adblue_litres')
                    ->label('AdBlue (L)')
                    ->summarize(Sum::make()->label('Total AdBlue')),
                Tables\Columns\TextColumn::make('loads')
                    ->label('Loads')
                    ->summarize(Sum::make()->label('Total Loads')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Driver')
                    ->relationship('user', 'name')
                    ->visible(fn () => Auth::user()?->isManager()),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'working' => 'Working',
                        'holiday' => 'Holiday',
                        'sick' => 'Sick',
                        'rest' => 'Rest',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        if (!Auth::user()?->isManager()) {
            $query->where('user_id', Auth::id());
        }
        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShifts::route('/'),
            'create' => Pages\CreateShift::route('/create'),
            'edit' => Pages\EditShift::route('/{record}/edit'),
        ];
    }
}
