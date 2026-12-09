import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/settings/audit-trail',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\AuditTrailController::index
 * @see app/Http/Controllers/Setting/AuditTrailController.php:24
 * @route '/settings/audit-trail'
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
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
export const show = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/settings/audit-trail/{model}/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
show.url = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    model: args[0],
                    id: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        model: args.model,
                                id: args.id,
                }

    return show.definition.url
            .replace('{model}', parsedArgs.model.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
show.get = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
show.head = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
    const showForm = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
        showForm.get = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Setting\AuditTrailController::show
 * @see app/Http/Controllers/Setting/AuditTrailController.php:72
 * @route '/settings/audit-trail/{model}/{id}'
 */
        showForm.head = (args: { model: string | number, id: string | number } | [model: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const auditTrail = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
}

export default auditTrail