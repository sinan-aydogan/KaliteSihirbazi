import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/capa-setting/signature',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CapaSignatureSettingController::index
 * @see app/Http/Controllers/CapaSignatureSettingController.php:15
 * @route '/capa-setting/signature'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\CapaSignatureSettingController::update
 * @see app/Http/Controllers/CapaSignatureSettingController.php:22
 * @route '/capa-setting/signature'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/capa-setting/signature',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CapaSignatureSettingController::update
 * @see app/Http/Controllers/CapaSignatureSettingController.php:22
 * @route '/capa-setting/signature'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CapaSignatureSettingController::update
 * @see app/Http/Controllers/CapaSignatureSettingController.php:22
 * @route '/capa-setting/signature'
 */
update.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CapaSignatureSettingController::update
 * @see app/Http/Controllers/CapaSignatureSettingController.php:22
 * @route '/capa-setting/signature'
 */
    const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CapaSignatureSettingController::update
 * @see app/Http/Controllers/CapaSignatureSettingController.php:22
 * @route '/capa-setting/signature'
 */
        updateForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(options),
            method: 'post',
        })
    
    update.form = updateForm
const capaSignatureSetting = {
    index: Object.assign(index, index),
update: Object.assign(update, update),
}

export default capaSignatureSetting