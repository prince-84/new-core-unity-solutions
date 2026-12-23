<?php

namespace App\Filament\Resources\TestimonialSections\Schemas;

use App\Models\TestimonialSection;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Simple chota editor (Our Clients / Our Team jaisa): ek hi column,
 * sab vertical, beech mein khali space nahi. Uper sirf Badge + Active,
 * neeche Cards poori width mein (bari screen par 2 cards ek row mein).
 * Card header pakar kar drag = aage-peeche, photo par click = change.
 *
 * Fields UI (testimonial_dark / testimonial_light) se check kar ke
 * rakhe hain: Title, Review, Photo, Name, Role ke ilawa Subtitle,
 * Rating (stars) aur Location bhi UI par aate hain jab bhare hon
 * (Deepak wale card mein teeno hain), is liye wo chote fields mein
 * rakhe hain, hataye nahi - warna UI se stars/location gayab ho jata.
 */
class TestimonialSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Testimonials')
                    ->schema([
                        Toggle::make('is_active')->label('Active')->default(true)->inline(true)->extraFieldWrapperAttributes(['class' => 'cms-active-row'])->columnSpanFull(),
                        TextInput::make('mini_title')
                            ->label('Badge')
                            ->default('Our Clients')
                            ->required(),
                    ])->columns(2)->columnSpanFull(),

                Section::make('Cards')
                    ->schema([
                        Repeater::make('cards')
                            ->hiddenLabel()
                            ->default(TestimonialSection::defaultCards())
                            ->minItems(1)
                            ->reorderableWithDragAndDrop()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? $state['title'] ?? 'Card')
                            ->addActionLabel('Add Card')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Title')
                                    ->required()
                                    ->columnSpanFull(),
                                Textarea::make('review')
                                    ->label('Review')
                                    ->rows(3)
                                    ->required()
                                    ->columnSpanFull(),
                                \App\Filament\Components\ImageField::make('photo', 'Photo', 'testimonials')
                                    // Har card ki photo CMS mein bilkul ek hi size
                                    // (120px height) - choti/bari image ho, preview same.
                                    ->imagePreviewHeight('120'),
                                TextInput::make('name')
                                    ->label('Name')
                                    ->required(),
                                TextInput::make('role')
                                    ->label('Role'),
                                TextInput::make('location')
                                    ->label('Location'),
                                TextInput::make('subtitle')
                                    ->label('Subtitle'),
                                TextInput::make('rating')
                                    ->label('Rating (0-5 stars)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(5)
                                    ->default(0),
                            ])
                            ->columns(2)
                            ->grid(['default' => 1, 'xl' => 2])
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Background Image')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        \App\Filament\Components\ImageField::make('light_bg_image', 'Background Image', 'testimonials', 'white_bg.png'),
                    ])->columnSpanFull(),
            ]);
    }

    /** Pehle card ko purane single-card columns mein bhi rakho (compatibility). */
    public static function syncLegacyColumns(array $data): array
    {
        $cards = array_values($data['cards'] ?? []);

        if (empty($cards)) {
            $cards = TestimonialSection::defaultCards();
        }

        $data['cards'] = $cards;
        $first = $cards[0];
        $data['main_title'] = $first['title'] ?? 'Amazing Software Services';
        $data['review_text'] = $first['review'] ?? null;
        $data['author_name'] = $first['name'] ?? 'Alex Hales';
        $data['author_role'] = $first['role'] ?? 'Managing Partner';
        $data['author_image'] = $first['photo'] ?? null;

        return $data;
    }
}
