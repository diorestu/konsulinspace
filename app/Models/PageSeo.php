<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    protected $fillable = [
        'page_key',
        'page_label',
        'route_path',
        'focus_keyword',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'robots',
        'canonical_url',
    ];

    public static function defaultPages(): array
    {
        return [
            'home' => [
                'page_label' => 'Beranda (Home)',
                'route_path' => '/',
            ],
            'rooms.catalog' => [
                'page_label' => 'Katalog Ruangan (Our Space)',
                'route_path' => '/rooms',
            ],
            'virtual-office.bsd' => [
                'page_label' => 'Landing Page Virtual Office BSD',
                'route_path' => '/virtual-office-bsd',
            ],
            'blog.index' => [
                'page_label' => 'Blog & Artikel Bisnis',
                'route_path' => '/blog',
            ],
            'contact' => [
                'page_label' => 'Kontak Kami',
                'route_path' => '/kontak',
            ],
        ];
    }

    public static function ensureDefaults(): void
    {
        foreach (self::defaultPages() as $key => $meta) {
            self::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label' => $meta['page_label'],
                    'route_path' => $meta['route_path'],
                    'robots' => 'index, follow',
                ]
            );
        }
    }

    public static function forKey(?string $key): ?self
    {
        if (! $key) {
            return null;
        }

        return self::where('page_key', $key)->first();
    }
}
