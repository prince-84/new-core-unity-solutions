<?php

namespace App\Support;

/**
 * Current UI image paths, per CMS section/position.
 * Empty CMS image fields are auto-filled with these on form load and
 * backfilled by migration 000007, so the image already on the UI is
 * saved in the CMS at its position and can be changed from there.
 */
class CmsImageDefaults
{
    public static function hero(): array
    {
        return ['button_icon' => 'Core Unity Logo-05.svg', 'globe_image' => 'earth_globe.png'];
    }

    public static function servicesLegacy(): array
    {
        return [
            'card_1_icon' => 'webnbrand_logo.png', 'card_1_image' => 'digital_image.png',
            'card_2_bg_image' => 'growth_bg.png',
            'card_3_icon' => 'digi_logo.png', 'card_3_image' => 'laptop_chart.png',
        ];
    }

    public static function coreStrengths(): array
    {
        return [
            'bg_image' => 'bg_image.png',
            'collage_image_1' => 'clip_1_group.png', 'collage_image_2' => 'clip_2_group.png',
            'collage_image_3' => 'clip_3_group.png', 'collage_image_4' => 'clip_4_group.png',
            'collage_image_5' => 'clip_5_group.png', 'collage_image_6' => 'clip_6_group.png',
        ];
    }

    public static function ourWorkLegacy(): array
    {
        return [
            'card_1_image' => 'dpworld_image.png', 'card_1_bg_image' => 'white_bg.png',
            'card_2_image' => 'sd-4.png', 'card_2_bg_image' => 'white_bg.png',
        ];
    }

    public static function ourClients(): array
    {
        return ['bg_image' => 'grid_bg.png', 'globe_image' => 'globe2.gif'];
    }

    public static function clientReviews(): array
    {
        return ['bg_image' => 'white_bg.png'];
    }

    public static function blog(): array
    {
        return ['date_icon' => 'calendar_image.png', 'category_icon' => 'file_image.png'];
    }

    public static function team(): array
    {
        return ['badge_logo' => 'red_logoimage.png'];
    }

    public static function testimonial(): array
    {
        return ['author_image' => 'managingpart_image.png', 'light_bg_image' => 'white_bg.png'];
    }

    public static function footer(): array
    {
        return [
            'logo' => 'logo1.png', 'navbar_logo' => 'logo.png',
            'whatsapp_icon' => 'whatsapp_logo.png', 'phone_icon' => 'phone_logo.png',
            'watermark_image' => 'bg-footer.png',
        ];
    }

    /** Fill empty scalar image fields with the current UI image. Existing values win. */
    public static function fillScalars(array $data, array $defaults): array
    {
        foreach ($defaults as $key => $default) {
            $value = ImageUrl::normalize($data[$key] ?? null);
            // Old white footer logo is invisible on the white strip; UI already swaps it.
            if ($key === 'logo' && in_array($value, ['logo.png', 'logo2.png', 'formimage.png'], true)) $value = null;
            $data[$key] = $value ?: $default;
        }
        return $data;
    }

    /**
     * Fill empty repeater image keys from the matching default item
     * (matched by $matchKeys, else same position). Empty repeater = defaults.
     */
    public static function fillItems(mixed $items, array $defaults, array $imageKeys, array $matchKeys = []): array
    {
        if (!is_array($items) || $items === []) return $defaults;
        $items = array_values(array_filter($items, 'is_array'));
        if ($items === []) return $defaults;

        return array_map(function (array $item, int $i) use ($defaults, $imageKeys, $matchKeys) {
            $match = null;
            foreach ($defaults as $d) {
                $ok = $matchKeys !== [];
                foreach ($matchKeys as $k) {
                    if (strtolower(trim((string) ($item[$k] ?? ''))) !== strtolower(trim((string) ($d[$k] ?? '')))) { $ok = false; break; }
                }
                if ($ok) { $match = $d; break; }
            }
            $match ??= $defaults[$i] ?? [];
            foreach ($imageKeys as $k) {
                $item[$k] = ImageUrl::normalize($item[$k] ?? null) ?: ($match[$k] ?? null);
            }
            return $item;
        }, $items, array_keys($items));
    }
}
