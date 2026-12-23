<?php

namespace App\Filament\Resources\FooterSections\Schemas;

use App\Filament\Components\ImageField;
use App\Models\FooterSection;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FooterSectionForm
{
    protected static function linkRepeater(string $name, string $label, string $addLabel, array $default): Repeater
    {
        return Repeater::make($name)
            ->label($label)
            ->default($default)
            ->defaultItems(0)
            ->reorderableWithDragAndDrop()
            ->collapsible()
            ->grid(2)
            ->extraAttributes(['class' => 'compact-repeater'])
            ->itemLabel(fn (array $state): ?string => $state['label'] ?? 'Link')
            ->addActionLabel($addLabel)
            ->schema([
                TextInput::make('label')->label('Name')->required(),
                TextInput::make('url')->label('URL / Link')->required(),
            ])
            ->columns(2)
            ->columnSpanFull();
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Footer')
                    ->vertical()
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Footer Branding')
                            ->icon(Heroicon::Photo)
                            ->schema([
                                Section::make('Footer Logo & About Text')
                                    ->schema([
                                        Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->inline(true)
                                            ->extraFieldWrapperAttributes(['class' => 'cms-active-row'])
                                            ->columnSpanFull(),
                                        ImageField::make('logo', 'Footer Logo', 'footer', 'logo2.png'),
                                        ImageField::make('watermark_image', 'Background Watermark', 'footer', 'bg-footer.png'),
                                        Textarea::make('about_text')
                                            ->label('About Description')
                                            ->default(FooterSection::defaultAboutText())
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Contact & Links')
                            ->icon(Heroicon::Phone)
                            ->schema([
                                Section::make('Call & Quick Links')
                                    ->schema([
                                        TextInput::make('call_label')
                                            ->label('Call Label')
                                            ->default('CALL')
                                            ->required(),
                                        TextInput::make('phone')
                                            ->label('Phone Number')
                                            ->default('+971 50 555 9646')
                                            ->required(),
                                        self::linkRepeater('top_links', 'Quick Links (Contact Us, About Us)', 'Add Link', FooterSection::defaultTopLinks()),
                                    ])->columns(2),
                            ]),

                        Tab::make('Social Media')
                            ->icon(Heroicon::Share)
                            ->schema([
                                Section::make('Social Media Links')
                                    ->schema([
                                        TextInput::make('facebook_url')
                                            ->label('Facebook URL')
                                            ->default('https://www.facebook.com/coreunitysolutions'),
                                        TextInput::make('instagram_url')
                                            ->label('Instagram URL')
                                            ->default('https://www.instagram.com/coreunitysolutions/'),
                                        TextInput::make('youtube_url')
                                            ->label('YouTube URL')
                                            ->default('https://www.youtube.com/@coreunitysolutions'),
                                        TextInput::make('linkedin_url')
                                            ->label('LinkedIn URL')
                                            ->default('https://www.linkedin.com/company/coreunitysolutions'),
                                        TextInput::make('tiktok_url')
                                            ->label('TikTok URL')
                                            ->default('https://www.tiktok.com/@coreunitysolutions?lang=en')
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        Tab::make('Cities Directory')
                            ->icon(Heroicon::MapPin)
                            ->schema([
                                Section::make('Cities Section')
                                    ->schema([
                                        TextInput::make('heading')
                                            ->label('Section Heading')
                                            ->default('Growing Businesses Since 2005')
                                            ->required()
                                            ->columnSpanFull(),
                                        self::linkRepeater('city_col_1', 'City Column 1', 'Add', FooterSection::defaultCityColumns()[0]),
                                        self::linkRepeater('city_col_2', 'City Column 2', 'Add', FooterSection::defaultCityColumns()[1]),
                                        self::linkRepeater('city_col_3', 'City Column 3', 'Add', FooterSection::defaultCityColumns()[2]),
                                        self::linkRepeater('city_col_4', 'City Column 4', 'Add', FooterSection::defaultCityColumns()[3]),
                                    ]),
                            ]),

                        Tab::make('Bottom Bar')
                            ->icon(Heroicon::DocumentText)
                            ->schema([
                                Section::make('Copyright & Legal Links')
                                    ->schema([
                                        TextInput::make('copyright_text')
                                            ->label('Copyright Text')
                                            ->default('© 2026 - CoreUnity Solutions')
                                            ->required()
                                            ->columnSpanFull(),
                                        self::linkRepeater('bottom_links', 'Bottom Legal Links', 'Add Link', FooterSection::defaultBottomLinks()),
                                    ]),
                            ]),

                        Tab::make('Header Icons')
                            ->icon(Heroicon::Bars3)
                            ->schema([
                                Section::make('Navbar Fallback Icons')
                                    ->schema([
                                        ImageField::make('navbar_logo', 'Navbar Logo', 'footer', 'logo.png'),
                                        ImageField::make('whatsapp_icon', 'WhatsApp Icon', 'footer', 'whatsapp_logo.png'),
                                        ImageField::make('phone_icon', 'Phone Icon', 'footer', 'phone_logo.png'),
                                    ])->columns(3),
                            ]),
                    ]),
            ]);
    }
}
