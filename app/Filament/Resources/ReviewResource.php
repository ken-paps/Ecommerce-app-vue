<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Filament\Resources\ReviewResource\RelationManagers;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Group::make()->schema([
                    Section::make()->schema([
                        Select::make('customer_id')->label('Customer')->relationship('user', 'name')->required(),
                        Select::make('product_id')->relationship('product', 'name')->required(),
                        Section::make('Status')->schema([
                            Toggle::make('is_approved')->label('Visibility')->helperText('Enable or disable review visibility')->default(false)
                        ])
                    ])->columns(2),
                    Section::make()->schema([
                        TextInput::make('rate_number')->label('Rating')->numeric()->rules('regex:/^\d{1,6}(\.\d{0,2})?$/')->maxValue(5)
                        ->minValue(0)->default(1)->required(),
                        TextInput::make('title')->required(),
                    ])->columns(2),
                    Section::make()->schema([
                        MarkdownEditor::make('body')->label('Share your thoughts')->required()->columnSpan('full')
                    ])
                ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Customer')->searchable()->sortable()->toggleable(),
                TextColumn::make('product.name')->searchable()->sortable()->toggleable(),
                TextColumn::make('rate_number')->label('Rating')->searchable()->sortable()->toggleable(),
                TextColumn::make('title')->searchable()->sortable()->toggleable(),
                TextColumn::make('body')->searchable()->sortable()->toggleable(),
                IconColumn::make('is_approved')->sortable()->toggleable()->label('Visibility')->boolean(),

            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                ])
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
