import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/document-retention',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Document\DocumentRetentionController::index
 * @see app/Http/Controllers/Document/DocumentRetentionController.php:18
 * @route '/document-retention'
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
const documentRetention = {
    index: Object.assign(index, index),
}

export default documentRetention