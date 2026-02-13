<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Shop';

    protected static ?int $navigationSort = 0;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $globalSearchResourceLimit = 20;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return ['Brand' => $record->brand->name];
    }

    public static function form(Form $form): Form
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

                FileUpload::make('images')->directory('form-attachments')->multiple()->maxFiles(6)->reorderable()->preserveFilenames()->image()->imageEditor()->panelLayout('grid'),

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

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('category.name')->searchable()->sortable()->toggleable(),
            TextColumn::make('brand.name')->searchable()->sortable()->toggleable(),
            IconColumn::make('is_visible')->sortable()->toggleable()->label('Visibility')->boolean(),
            TextColumn::make('price')->sortable()->money('USD')->toggleable(),
            TextColumn::make('quantity')->sortable()->toggleable(),
        ])->filters([
            TernaryFilter::make('is_visible')->label('Visibility')->boolean()->trueLabel('Only visible products')->falseLabel('Only hidden products')->native(false),
            SelectFilter::make('category')->relationship('category', 'name'),
            SelectFilter::make('brand')->relationship('brand', 'name')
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
