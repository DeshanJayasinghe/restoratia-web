<?php

namespace Database\Seeders;

use Botble\Base\Supports\BaseSeeder;
use Botble\Language\Models\LanguageMeta;
use Botble\LanguageAdvanced\Database\Seeders\Traits\HasTranslationLoader;
use Botble\Menu\Database\Traits\HasMenuSeeder;
use Botble\Menu\Facades\Menu;
use Botble\Menu\Models\Menu as MenuModel;
use Botble\Menu\Models\MenuLocation;
use Botble\Menu\Models\MenuNode;
use Botble\Page\Database\Traits\HasPageSeeder;
use Botble\Page\Models\Page;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class MenuSeeder extends BaseSeeder
{
    use HasMenuSeeder;
    use HasPageSeeder;
    use HasTranslationLoader;

    public function run(): void
    {
        $this->createMenus([
            [
                'name' => 'Main menu',
                'slug' => 'main-menu',
                'location' => 'main-menu',
                'items' => $this->getMainMenuItems(),
            ],
        ]);

        $this->seedMenuTranslations();

        Menu::clearCacheMenuItems();
    }

    protected function getMainMenuItems(): array
    {
        return [
            [
                'title' => 'Home',
                'reference_type' => Page::class,
                'reference_id' => $this->getPageId('Homepage'),
                'children' => [
                    [
                        'title' => 'Main Homepage',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Homepage'),
                    ],
                    [
                        'title' => 'Standard Hero',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Home Standard Hero'),
                    ],
                    [
                        'title' => 'Video Hero',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Home Video Hero'),
                    ],
                    [
                        'title' => 'Category Hero',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Home Category Hero'),
                    ],
                    [
                        'title' => 'Rolling Images Hero',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Home Rolling Images Hero'),
                    ],
                ],
            ],
            [
                'title' => 'Menu',
                'reference_type' => Page::class,
                'reference_id' => $this->getPageId('Menu'),
                'children' => [
                    [
                        'title' => 'Menu Style 1',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 1'),
                    ],
                    [
                        'title' => 'Menu Style 2',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 2'),
                    ],
                    [
                        'title' => 'Menu Style 3',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 3'),
                    ],
                    [
                        'title' => 'Menu Style 4',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 4'),
                    ],
                    [
                        'title' => 'Menu Style 5',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 5'),
                    ],
                    [
                        'title' => 'Menu Style 6',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Menu Style 6'),
                    ],
                ],
            ],
            [
                'title' => 'Our Chefs',
                'reference_type' => Page::class,
                'reference_id' => $this->getPageId('Our Chefs'),
            ],
            [
                'title' => 'Pages',
                'url' => '#',
                'children' => [
                    [
                        'title' => 'About Us',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('About Us'),
                    ],
                    [
                        'title' => 'Reservation Style 1',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Reservation'),
                    ],
                    [
                        'title' => 'Reservation Style 2',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Reservation Style 2'),
                    ],
                    [
                        'title' => 'Reservation Style 3',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Reservation Style 3'),
                    ],
                    [
                        'title' => 'Blog',
                        'url' => '/blog',
                    ],
                    [
                        'title' => 'Blog Single',
                        'url' => '/the-art-of-seasonal-cooking-why-we-change-our-menu-every-quarter',
                    ],
                    [
                        'title' => 'Testimonials',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Testimonials'),
                    ],
                    [
                        'title' => 'Photo Gallery',
                        'url' => '/galleries',
                    ],
                    [
                        'title' => 'Gallery Single',
                        'url' => '/galleries/restaurant-gallery',
                    ],
                    [
                        'title' => 'Privacy Policy',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Privacy Policy'),
                    ],
                    [
                        'title' => 'Terms of Service',
                        'reference_type' => Page::class,
                        'reference_id' => $this->getPageId('Terms of Service'),
                    ],
                ],
            ],
            [
                'title' => 'Contact',
                'reference_type' => Page::class,
                'reference_id' => $this->getPageId('Contact'),
            ],
        ];
    }

    protected function seedMenuTranslations(): void
    {
        if (! is_plugin_active('language')) {
            return;
        }

        $locales = ['ar', 'vi', 'fr', 'id', 'tr'];
        $allTranslations = $this->loadAllTranslations('menu', $locales);

        $mainMenu = MenuModel::query()->where('slug', 'main-menu')->first();

        if (! $mainMenu) {
            return;
        }

        $menuOrigin = $this->getOrCreateLanguageMetaOrigin($mainMenu);

        $mainMenuLocation = MenuLocation::query()
            ->where('menu_id', $mainMenu->getKey())
            ->where('location', 'main-menu')
            ->first();

        $locationOrigin = $mainMenuLocation ? $this->getOrCreateLanguageMetaOrigin($mainMenuLocation) : null;

        foreach ($locales as $locale) {
            $translations = $allTranslations[$locale]['main-menu'] ?? [];

            if (empty($translations)) {
                continue;
            }

            $translatedItems = $this->translateMenuItems($this->getMainMenuItems(), $translations['items'] ?? []);

            $slug = sprintf('main-menu-%s', $locale);

            $menu = MenuModel::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $translations['name'] ?? 'Main menu']
            );

            MenuNode::query()->where('menu_id', $menu->getKey())->delete();
            MenuLocation::query()->where('menu_id', $menu->getKey())->delete();

            $menuLocation = MenuLocation::query()->create([
                'menu_id' => $menu->getKey(),
                'location' => 'main-menu',
            ]);

            foreach ($translatedItems as $position => $menuNode) {
                $this->createMenuNodeFromArray($position, $menuNode, $menu->getKey());
            }

            LanguageMeta::saveMetaData($menu, $locale, $menuOrigin);

            if ($locationOrigin) {
                LanguageMeta::saveMetaData($menuLocation, $locale, $locationOrigin);
            }
        }
    }

    protected function translateMenuItems(array $items, array $translations): array
    {
        foreach ($items as &$item) {
            $originalTitle = $item['title'];
            $item['title'] = $translations[$originalTitle] ?? $originalTitle;

            if (! empty($item['children'])) {
                $item['children'] = $this->translateMenuItems($item['children'], $translations);
            }
        }

        return $items;
    }

    protected function createMenuNodeFromArray(int $position, array $menuNode, int|string $menuId, int|string $parentId = 0): void
    {
        $menuNode['menu_id'] = $menuId;
        $menuNode['parent_id'] = $parentId;
        $menuNode['position'] = $position;

        if (isset($menuNode['url'])) {
            $menuNode['url'] = str_replace(url(''), '', $menuNode['url']);
        }

        $children = [];
        if (Arr::has($menuNode, 'children') && ! empty($menuNode['children'])) {
            $children = $menuNode['children'];
            $menuNode['has_child'] = true;
        } else {
            $menuNode['has_child'] = false;
        }

        Arr::forget($menuNode, 'children');

        $createdNode = MenuNode::query()->create($menuNode);

        foreach ($children as $childPosition => $child) {
            $this->createMenuNodeFromArray($childPosition, $child, $menuId, $createdNode->getKey());
        }
    }

    protected function getOrCreateLanguageMetaOrigin(object $model): string
    {
        $origin = LanguageMeta::query()
            ->where('reference_type', $model::class)
            ->where('reference_id', $model->getKey())
            ->value('lang_meta_origin');

        return $origin ?: md5($model->getKey() . $model::class . Str::random(6));
    }
}
