<?php

namespace ClarkWinkelmann\Scout;

use Algolia\AlgoliaSearch\Support\AlgoliaAgent as Algolia4UserAgent;
use Algolia\AlgoliaSearch\Support\UserAgent as Algolia3UserAgent;
use Exception;
use Flarum\Foundation\Paths;
use Flarum\Settings\SettingsRepositoryInterface;
use Illuminate\Database\ConnectionInterface;
use Laravel\Scout\EngineManager;
use Laravel\Scout\Engines\Algolia3Engine;
use Laravel\Scout\Engines\Algolia4Engine;
use Laravel\Scout\Engines\AlgoliaEngine;
use Laravel\Scout\Scout;
use TeamTNT\Scout\Engines\TNTSearchEngine;
use TeamTNT\TNTSearch\TNTSearch;

class FlarumEngineManager extends EngineManager
{
    /**
     * Same as original createAlgoliaDriver() but uses Flarum settings as source
     */
    public function createAlgoliaDriver(): AlgoliaEngine
    {
        /**
         * @var SettingsRepositoryInterface $settings
         */
        $settings = resolve(SettingsRepositoryInterface::class);

        $algoliaConfig = [
            'id' => (string) $settings->get('clarkwinkelmann-scout.algoliaId'),
            'secret' => (string) $settings->get('clarkwinkelmann-scout.algoliaSecret'),
        ];

        if (is_numeric($connectTimeout = $settings->get('clarkwinkelmann-scout.algoliaConnectTimeout'))) {
            $algoliaConfig['connect_timeout'] = (int) $connectTimeout;
        }

        if (is_numeric($readTimeout = $settings->get('clarkwinkelmann-scout.algoliaReadTimeout'))) {
            $algoliaConfig['read_timeout'] = (int) $readTimeout;
        }

        if (is_numeric($writeTimeout = $settings->get('clarkwinkelmann-scout.algoliaWriteTimeout'))) {
            $algoliaConfig['write_timeout'] = (int) $writeTimeout;
        }

        if (class_exists(Algolia4UserAgent::class)) {
            Algolia4UserAgent::addAlgoliaAgent('Laravel Scout', 'Laravel Scout', Scout::VERSION);

            return Algolia4Engine::make(
                config: $algoliaConfig,
                headers: $this->defaultAlgoliaHeaders(),
                softDelete: false
            );
        }

        if (class_exists(Algolia3UserAgent::class)) {
            Algolia3UserAgent::addCustomUserAgent('Laravel Scout', Scout::VERSION);

            return Algolia3Engine::make(
                config: $algoliaConfig,
                headers: $this->defaultAlgoliaHeaders(),
                softDelete: false
            );
        }

        throw new Exception('Please install the suggested Algolia client: algolia/algoliasearch-client-php.');
    }

    public function createTntsearchDriver(): TNTSearchEngine
    {
        if (!class_exists(TNTSearch::class) || !class_exists(TNTSearchEngine::class)) {
            throw new Exception('Please install the TNTSearch scout package: teamtnt/laravel-scout-tntsearch-driver.');
        }

        $storage = resolve(Paths::class)->storage . '/tntsearch';

        // TNTSearch won't create the folder automatically, so we need to do it
        if (!file_exists($storage)) {
            mkdir($storage);
        }

        /**
         * @var SettingsRepositoryInterface $settings
         */
        $settings = resolve(SettingsRepositoryInterface::class);

        $tnt = new TNTSearch();
        $tnt->loadConfig([
            'storage' => $storage,
            'searchBoolean' => true,
        ]);
        $tnt->setDatabaseHandle(resolve(ConnectionInterface::class)->getPdo());
        $tnt->maxDocs = $settings->get('clarkwinkelmann-scout.tntsearchMaxDocs') ?: 500;
        $tnt->fuzziness = (bool)$settings->get('clarkwinkelmann-scout.tntsearchFuzziness');
        // We could retrieve the defaults from the $tnt instance, but since we hard-code those in the javascript
        // it's safer to also hard-code them here so we stay consistent if the default ever change
        $tnt->fuzzy_distance = $settings->get('clarkwinkelmann-scout.tntsearchFuzzyDistance') ?: 2;
        $tnt->fuzzy_prefix_length = $settings->get('clarkwinkelmann-scout.tntsearchFuzzyPrefixLength') ?: 50;
        $tnt->fuzzy_max_expansions = $settings->get('clarkwinkelmann-scout.tntsearchFuzzyMaxExpansions') ?: 2;
        $tnt->asYouType = true;

        return new TNTSearchEngine($tnt);
    }

    /**
     * Same as original getDefaultDriver() but uses Flarum settings as source
     * @return mixed|string
     */
    public function getDefaultDriver()
    {
        /**
         * @var SettingsRepositoryInterface $settings
         */
        $settings = resolve(SettingsRepositoryInterface::class);

        if (is_null($driver = $settings->get('clarkwinkelmann-scout.driver'))) {
            return 'null';
        }

        return $driver;
    }
}
