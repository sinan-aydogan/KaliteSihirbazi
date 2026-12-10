import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/quality-spc',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\SpcController::index
 * @see app/Http/Controllers/QualityForm/SpcController.php:17
 * @route '/quality-spc'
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
const qualitySpc = {
    index: Object.assign(index, index),
}

export default qualitySpc