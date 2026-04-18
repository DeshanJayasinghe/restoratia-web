<?php

use Botble\Blog\Widgets\Fronts\RecentPosts;
use Illuminate\Support\Collection;

class RecentPostsWidget extends RecentPosts
{
    public function data(): array|Collection
    {
        $data = parent::data();

        if (isset($data['posts'])) {
            $data['posts']->loadMissing('categories');
        }

        return $data;
    }
}
