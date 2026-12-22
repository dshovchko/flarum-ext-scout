<?php

namespace ClarkWinkelmann\Scout\Job;

use ClarkWinkelmann\Scout\ScoutModelWrapper;
use Laravel\Scout\Jobs\RemoveableScoutCollection;

class RemoveFromSearch extends \Laravel\Scout\Jobs\RemoveFromSearch
{
    use SerializesAndRestoresWrappedModelIdentifiers;

    protected function restoreCollection($value)
    {
        if (!$value->class || count($value->id) === 0) {
            return new RemoveableScoutCollection;
        }

        return new RemoveableScoutCollection(
            collect($value->id)->map(function ($id) use ($value) {
                $model = new ScoutModelWrapper(new $value->class);

                $keyName = $model->getScoutKeyName();
                $keyType = is_string($id) ? 'string' : 'int';

                $model->getRealModel()->setKeyType($keyType)->forceFill([$keyName => $id]);
                $model->setKeyType($keyType)->forceFill([$keyName => $id]);

                return $model;
            })
        );
    }
}
