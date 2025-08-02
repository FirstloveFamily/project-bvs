<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('ข้อมูลผู้ใช้')
                    ->description('ข้อมูลพื้นฐานของผู้ใช้งาน')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('ชื่อผู้ใช้')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('ป้อนชื่อผู้ใช้'),
                        Forms\Components\TextInput::make('email')
                            ->label('อีเมล')
                            ->email()
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true)
                            ->placeholder('ป้อนอีเมล'),
                    ])->columns(2),

                Forms\Components\Section::make('รหัสผ่าน')
                    ->description('กำหนดรหัสผ่านสำหรับผู้ใช้งาน')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->label('รหัสผ่าน')
                            ->password()
                            ->required(fn($operation) => $operation === 'create')
                            ->maxLength(100)
                            ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                            ->visibleOn('create')
                            ->confirmed()
                            ->minLength(8)
                            ->placeholder('ป้อนรหัสผ่าน'),
                        Forms\Components\TextInput::make('password_confirmation')
                            ->label('ยืนยันรหัสผ่าน')
                            ->password()
                            ->required(fn($operation) => $operation === 'create')
                            ->maxLength(100)
                            ->visibleOn('create')
                            ->placeholder('ยืนยันรหัสผ่าน'),
                    ])->columns(2)
                    ->visibleOn('create'),

                Forms\Components\Section::make('เปลี่ยนรหัสผ่าน')
                    ->description('ป้อนรหัสผ่านใหม่หากต้องการเปลี่ยนแปลง')
                    ->schema([
                        Forms\Components\TextInput::make('new_password')
                            ->label('รหัสผ่านใหม่')
                            ->password()
                            ->nullable()
                            ->minLength(8)
                            ->maxLength(100)
                            ->dehydrateStateUsing(fn($state) => $state ? bcrypt($state) : null)
                            ->confirmed()
                            ->placeholder('ป้อนรหัสผ่านใหม่'),
                        Forms\Components\TextInput::make('new_password_confirmation')
                            ->label('ยืนยันรหัสผ่านใหม่')
                            ->password()
                            ->nullable()
                            ->maxLength(100)
                            ->placeholder('ยืนยันรหัสผ่านใหม่'),
                    ])->columns(2)
                    ->visibleOn('edit'),

                Forms\Components\Section::make('สิทธิ์การใช้งาน')
                    ->description('กำหนดบทบาทและสิทธิ์เฉพาะสำหรับผู้ใช้งาน')
                    ->schema([
                        Forms\Components\Select::make('roles')
                            ->label('บทบาท (Role)')
                            ->multiple()
                            ->relationship('roles', 'name')
                            ->preload()
                            ->placeholder('เลือกบทบาท'),
                        Forms\Components\Select::make('permissions')
                            ->label('สิทธิ์เฉพาะ (Permission)')
                            ->multiple()
                            ->relationship('permissions', 'name')
                            ->preload()
                            ->placeholder('เลือกสิทธิ์เฉพาะ'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('ชื่อผู้ใช้')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('อีเมล')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('ยืนยันอีเมลแล้ว')
                    ->boolean()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('สร้างเมื่อ')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('แก้ไขเมื่อ')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
