<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;


class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'โปรเจกต์';
    protected static ?string $navigationLabel = 'โปรเจกต์';
    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'projects';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->columnSpanFull()
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('ชื่อโปรเจกต์')
                                    ->placeholder('กรอกชื่อโปรเจกต์...')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, $state, \Filament\Forms\Set $set) {
                                        if ($operation === 'create') {
                                            $set('slug', Str::slug($state));
                                        }
                                    })
                                    ->minLength(3)
                                    ->maxLength(100)
                                    ->helperText('ชื่อที่ใช้แสดงในระบบ')
                                    ->prefixIcon('heroicon-o-pencil'),
                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->readOnly()
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Slug สำหรับ URL')
                                    ->prefixIcon('heroicon-o-link'),
                            ]),
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->label('สถานะ')
                                    ->options([
                                        'draft' => 'ฉบับร่าง',
                                        'developing' => 'กำลังพัฒนา',
                                        'completed' => 'เสร็จสมบูรณ์',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->helperText('เลือกสถานะของโปรเจกต์')
                                    ->prefixIcon('heroicon-o-adjustments-horizontal'),
                                TextInput::make('repository_link')
                                    ->label('ลิงก์ Repository')
                                    ->url()
                                    ->placeholder('https://github.com/username/repo')
                                    ->helperText('ลิงก์ไปยัง repository ของโปรเจกต์')
                                    ->prefixIcon('heroicon-o-code-bracket'),
                            ]),
                        Textarea::make('description')
                            ->label('คำอธิบาย')
                            ->rows(4)
                            ->placeholder('รายละเอียดเกี่ยวกับโปรเจกต์...')
                            ->helperText('อธิบายรายละเอียดโปรเจกต์โดยสังเขป')
                            ->maxLength(500)
                            ->autosize(),
                    ])
                    ->columns(2)
                    ->extraAttributes(['class' => 'bg-white shadow-lg rounded-xl p-6']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('ชื่อโปรเจกต์')
                    ->sortable()
                    ->searchable()
                    ->icon('heroicon-o-rectangle-stack')
                    ->description(fn($record) => $record->slug)
                    ->limit(30)
                    ->tooltip(fn($record) => $record->description),
                TextColumn::make('status')
                    ->label('สถานะ')
                    ->sortable()
                    ->searchable()
                    ->badge() // ใช้ badge() บน TextColumn
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'developing' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'draft' => 'ฉบับร่าง',
                        'developing' => 'กำลังพัฒนา',
                        'completed' => 'เสร็จสมบูรณ์',
                        default => $state,
                    }),
                TextColumn::make('repository_link')
                    ->label('Repository')
                    ->url(fn($record) => $record->repository_link)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-code-bracket')
                    ->limit(30)
                    ->tooltip('เปิดลิงก์ Repository'),
                TextColumn::make('created_at')
                    ->label('วันที่สร้าง')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->icon('heroicon-o-calendar-days'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('สถานะ')
                    ->options([
                        'draft' => 'ฉบับร่าง',
                        'developing' => 'กำลังพัฒนา',
                        'completed' => 'เสร็จสมบูรณ์',
                    ])

                    ->placeholder('เลือกสถานะ'),
            ])
            ->actions([
                EditAction::make()
                    ->icon('heroicon-o-pencil')
                    ->color('primary')
                    ->tooltip('แก้ไขโปรเจกต์'),
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->tooltip('ลบโปรเจกต์'),
            ])
            ->bulkActions([
                // สามารถเพิ่ม bulk actions ที่ดูดี เช่น Export, Change Status ได้
            ])
            ->striped()
            ->deferLoading()
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
