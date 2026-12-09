import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
export const store = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/decision',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
store.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { managementReview: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { managementReview: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    managementReview: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        managementReview: typeof args.managementReview === 'object'
                ? args.managementReview.id
                : args.managementReview,
                }

    return store.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
store.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
    const storeForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
        storeForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
export const update = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/management-review-decision/{decision}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
update.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { decision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { decision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    decision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        decision: typeof args.decision === 'object'
                ? args.decision.id
                : args.decision,
                }

    return update.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
update.put = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
    const updateForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
        updateForm.put = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
export const destroy = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/management-review-decision/{decision}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
destroy.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { decision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { decision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    decision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        decision: typeof args.decision === 'object'
                ? args.decision.id
                : args.decision,
                }

    return destroy.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
destroy.delete = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
    const destroyForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
        destroyForm.delete = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\ManagementReviewController::capa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
export const capa = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

capa.definition = {
    methods: ["post"],
    url: '/management-review-decision/{decision}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::capa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
capa.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { decision: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { decision: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    decision: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        decision: typeof args.decision === 'object'
                ? args.decision.id
                : args.decision,
                }

    return capa.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::capa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
capa.post = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::capa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
    const capaForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: capa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::capa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
        capaForm.post = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: capa.url(args, options),
            method: 'post',
        })
    
    capa.form = capaForm
const decision = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
capa: Object.assign(capa, capa),
}

export default decision