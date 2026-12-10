import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CapaRootCauseController::update
 * @see app/Http/Controllers/CapaRootCauseController.php:18
 * @route '/capa/{capa}/root-cause-analysis'
 */
export const update = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/capa/{capa}/root-cause-analysis',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\CapaRootCauseController::update
 * @see app/Http/Controllers/CapaRootCauseController.php:18
 * @route '/capa/{capa}/root-cause-analysis'
 */
update.url = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { capa: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { capa: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    capa: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        capa: typeof args.capa === 'object'
                ? args.capa.id
                : args.capa,
                }

    return update.definition.url
            .replace('{capa}', parsedArgs.capa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\CapaRootCauseController::update
 * @see app/Http/Controllers/CapaRootCauseController.php:18
 * @route '/capa/{capa}/root-cause-analysis'
 */
update.put = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\CapaRootCauseController::update
 * @see app/Http/Controllers/CapaRootCauseController.php:18
 * @route '/capa/{capa}/root-cause-analysis'
 */
    const updateForm = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CapaRootCauseController::update
 * @see app/Http/Controllers/CapaRootCauseController.php:18
 * @route '/capa/{capa}/root-cause-analysis'
 */
        updateForm.put = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const CapaRootCauseController = { update }

export default CapaRootCauseController