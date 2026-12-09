import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/supplier/evaluation-criteria',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::store
 * @see app/Http/Controllers/SupplierEvaluationController.php:90
 * @route '/supplier/evaluation-criteria'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\SupplierEvaluationController::update
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
export const update = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/supplier/evaluation-criteria/{criterion}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::update
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
update.url = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { criterion: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { criterion: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    criterion: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        criterion: typeof args.criterion === 'object'
                ? args.criterion.id
                : args.criterion,
                }

    return update.definition.url
            .replace('{criterion}', parsedArgs.criterion.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::update
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
update.put = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::update
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
    const updateForm = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::update
 * @see app/Http/Controllers/SupplierEvaluationController.php:97
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
        updateForm.put = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\SupplierEvaluationController::destroy
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
export const destroy = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/supplier/evaluation-criteria/{criterion}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\SupplierEvaluationController::destroy
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
destroy.url = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { criterion: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { criterion: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    criterion: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        criterion: typeof args.criterion === 'object'
                ? args.criterion.id
                : args.criterion,
                }

    return destroy.definition.url
            .replace('{criterion}', parsedArgs.criterion.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SupplierEvaluationController::destroy
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
destroy.delete = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\SupplierEvaluationController::destroy
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
    const destroyForm = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SupplierEvaluationController::destroy
 * @see app/Http/Controllers/SupplierEvaluationController.php:104
 * @route '/supplier/evaluation-criteria/{criterion}'
 */
        destroyForm.delete = (args: { criterion: string | number | { id: string | number } } | [criterion: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const criteria = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default criteria