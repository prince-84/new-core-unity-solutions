<?php

namespace App\Filament\Components;

use Filament\Forms\Components\Field;

/**
 * Asal Summernote editor (bundled local assets, CDN nahi).
 * Toolbar: Style (Normal/Quote/Code/H1-H6), Bold/Italic/Underline/
 * Strikethrough/Clear, Color, Lists, Alignment, Table, Link, Image
 * upload, HR, Fullscreen, Code View, Help.
 *
 * ->colorOnly() heading wale chhote fields ke liye hai (City CMS):
 * toolbar mein sirf ek Color button hota hai -- text select karke
 * us ka colour badal do, aur kuch nahi. Default (Home waghera ke
 * saare purane editors) bilkul wohi poori toolbar rehti hai.
 */
class SummernoteEditor extends Field
{
    protected string $view = 'filament.components.summernote-editor';

    protected int $editorHeight = 420;

    protected ?string $placeholder = null;

    protected bool $colorOnly = false;

    public function height(int $height): static
    {
        $this->editorHeight = $height;
        return $this;
    }

    public function placeholder(?string $placeholder): static
    {
        $this->placeholder = $placeholder;
        return $this;
    }

    public function getPlaceholder(): ?string
    {
        return $this->placeholder;
    }

    public function getEditorHeight(): int
    {
        return $this->editorHeight;
    }

    /** Sirf Color button wali toolbar (heading fields). */
    public function colorOnly(bool $colorOnly = true): static
    {
        $this->colorOnly = $colorOnly;
        return $this;
    }

    public function isColorOnly(): bool
    {
        return $this->colorOnly;
    }
}
