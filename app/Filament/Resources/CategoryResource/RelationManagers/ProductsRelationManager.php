<?php

namespace App\Filament\Resources\CategoryResource\RelationManagers;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';

    public function form(Form $form): Form
    {
        return $form->schema([
            Group::make()->schema([
                Section::make()->schema([
                    TextInput::make('name')->required()->live(onBlur: true)->unique(ignoreRecord: true)
                        ->afterStateUpdated(function (string $operation, $state, Set $set) {
                            if ($operation !== 'create' && $operation !== 'edit') {
                                return;
                            } else {
                                $set('slug', Str::slug($state));
                            }
                        }),
                    TextInput::make('slug')->disabled()->dehydrated()->required()->unique(Product::class, 'slug', ignoreRecord: true),
                ])->columns(2),

                Section::make()->schema([
                    RichEditor::make('excerpt'),
                ]),

                Section::make()->schema([
                    RichEditor::make('description')
                ]),
            ]),

            Group::make()->schema([
                Section::make('Status')->schema([
                    Toggle::make('is_visible')->label('Visibility')->helperText('Enable or disable product visibility')->default(true),
                ]),

                Section::make('Image')->schema([
                    FileUpload::make('images')->directory('form-attachments')->multiple()->maxFiles(6)->reorderable()->preserveFilenames()->image()->imageEditor()
                ])->collapsible(),

                Section::make('Associations')->schema([
                    Select::make('brand_id')->relationship('brand', 'name')->required(),
                    Select::make('category_id')->relationship('category', 'name')->required(),
                ]),
            ]),

            Group::make()->schema([
                Section::make('Pricing & Inventory')->schema([
                    TextInput::make('price')->numeric()->rules('regex:/^\d{1,6}(\.\d{0,2})?$/')->required(),
                    TextInput::make('quantity')->numeric()->minValue(1)->required(),
                ])->columns(2)
            ])->columnSpanFull()
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('category.name')->searchable()->sortable()->toggleable(),
            TextColumn::make('brand.name')->searchable()->sortable()->toggleable(),
            IconColumn::make('is_visible')->sortable()->toggleable()->label('Visibility')->boolean(),
            TextColumn::make('price')->sortable()->money('USD')->toggleable(),
            TextColumn::make('quantity')->sortable()->toggleable(),
        ])->filters([
            // 
        ])->headerActions([
            CreateAction::make(),
        ])->actions([
            ActionGroup::make([
                ViewAction::make(),
                EditAction::make()
            ])
        ])->bulkActions([
            BulkActionGroup::make([
                DeleteBulkAction::make()
            ]),
        ]);
    }
}
