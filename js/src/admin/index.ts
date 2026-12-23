import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';

export const extend = [
    new Extend.Admin()
        .setting(() => ({
            type: 'select',
            setting: 'clarkwinkelmann-scout.driver',
            options: {
                null: app.translator.trans('clarkwinkelmann-scout.admin.setting.driverOption.null'),
                algolia: app.translator.trans('clarkwinkelmann-scout.admin.setting.driverOption.algolia'),
                meilisearch: app.translator.trans('clarkwinkelmann-scout.admin.setting.driverOption.meilisearch'),
                tntsearch: app.translator.trans('clarkwinkelmann-scout.admin.setting.driverOption.tntsearch'),
            },
            default: 'null',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.driver'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.prefix',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.prefix'),
        }))
        .setting(() => ({
            type: 'switch',
            setting: 'clarkwinkelmann-scout.queue',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.queue'),
            help: app.translator.trans('clarkwinkelmann-scout.admin.setting.queueHelp'),
        }))
        .setting(() => ({
            type: 'number',
            setting: 'clarkwinkelmann-scout.limit',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.limit'),
            placeholder: app.translator.trans('clarkwinkelmann-scout.admin.setting.limitPlaceholder'),
            help: app.translator.trans('clarkwinkelmann-scout.admin.setting.limitHelp'),
        }))
        .setting(() => ({
            type: 'select',
            setting: 'clarkwinkelmann-scout.rankingStrategy',
            options: {
                default: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyOption.default'),
                title_first: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyOption.titleFirst'),
                exact_title_post: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyOption.exactTitlePost'),
                title_only: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyOption.titleOnly'),
                posts_only: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyOption.postsOnly'),
            },
            default: 'default',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategy'),
            help: app.translator.trans('clarkwinkelmann-scout.admin.setting.rankingStrategyHelp'),
        }))
        .setting(() => ({
            type: 'number',
            setting: 'clarkwinkelmann-scout.queryMinLength',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.queryMinLength'),
            placeholder: app.translator.trans('clarkwinkelmann-scout.admin.setting.queryMinLengthPlaceholder'),
            help: app.translator.trans('clarkwinkelmann-scout.admin.setting.queryMinLengthHelp'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.algoliaId',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.algoliaId'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.algoliaSecret',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.algoliaSecret'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.algoliaConnectTimeout',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.algoliaConnectTimeout'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.algoliaReadTimeout',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.algoliaReadTimeout'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.algoliaWriteTimeout',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.algoliaWriteTimeout'),
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.meilisearchHost',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.meilisearchHost'),
            placeholder: '127.0.0.1:7700',
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.meilisearchKey',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.meilisearchKey'),
        }))
        .setting(() => ({
            type: 'number',
            setting: 'clarkwinkelmann-scout.tntsearchMaxDocs',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.tntsearchMaxDocs'),
            placeholder: '500',
        }))
        .setting(() => ({
            type: 'switch',
            setting: 'clarkwinkelmann-scout.tntsearchFuzziness',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.tntsearchFuzziness'),
        }))
        .setting(() => ({
            type: 'number',
            setting: 'clarkwinkelmann-scout.tntsearchFuzzyDistance',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.tntsearchFuzzyDistance'),
            placeholder: '2',
        }))
        .setting(() => ({
            type: 'number',
            setting: 'clarkwinkelmann-scout.tntsearchFuzzyPrefixLength',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.tntsearchFuzzyPrefixLength'),
            placeholder: '50',
        }))
        .setting(() => ({
            type: 'text',
            setting: 'clarkwinkelmann-scout.tntsearchFuzzyMaxExpansions',
            label: app.translator.trans('clarkwinkelmann-scout.admin.setting.tntsearchFuzzyMaxExpansions'),
            placeholder: '2',
        })),
];

