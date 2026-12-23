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
                $realModel = new $value->class;
                $model = new ScoutModelWrapper($realModel);

                $keyName = $model->getScoutKeyName();
                $keyType = $realModel->getKeyType();

                if (in_array($keyType, ['int', 'integer'], true) && is_numeric($id)) {
                    $id = (int) $id;
                }

                $realModel->forceFill([$keyName => $id]);
                $model->setKeyType($keyType)->forceFill([$keyName => $id]);

                return $model;
            })
        );
    }
}
