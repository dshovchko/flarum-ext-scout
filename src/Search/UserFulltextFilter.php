<?php

namespace ClarkWinkelmann\Scout\Search;

use ClarkWinkelmann\Scout\ScoutStatic;
use Flarum\Search\AbstractFulltextFilter;
use Flarum\Search\Database\DatabaseSearchState;
use Flarum\Search\SearchState;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\Search\FulltextFilter as CoreUserFulltextFilter;
use Flarum\User\User;

/**
 * @extends AbstractFulltextFilter<DatabaseSearchState>
 */
class UserFulltextFilter extends AbstractFulltextFilter
{
    public function __construct(
        protected SettingsRepositoryInterface $settings,
        protected CoreUserFulltextFilter $fallbackFilter
    ) {
    }

    public function search(SearchState $state, string $value): void
    {
        $driver = $this->settings->get('clarkwinkelmann-scout.driver');
        if (!$driver || $driver === 'null') {
            $this->fallbackFilter->search($state, $value);
            return;
        }

        $builder = ScoutStatic::makeBuilder(User::class, $value);
        if (!$builder->limit) {
            $builder->take(200);
        }

        $ids = $builder->keys()->all();

        if ($ids === []) {
            $state->getQuery()->whereRaw('1 = 0');
            return;
        }

        $state->getQuery()->whereIn('users.id', $ids);

        $state->setDefaultSort(function ($query) use ($ids) {
            $query->orderByRaw('FIELD(users.id' . str_repeat(', ?', count($ids)) . ')', $ids);
        });
    }
}
