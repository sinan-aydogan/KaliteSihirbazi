import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/quality-point',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::index
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:20
 * @route '/quality-point'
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
* @see \App\Http\Controllers\QualityForm\QualityPointController::store
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:35
 * @route '/quality-point'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/quality-point',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::store
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:35
 * @route '/quality-point'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::store
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:35
 * @route '/quality-point'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::store
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:35
 * @route '/quality-point'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::store
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:35
 * @route '/quality-point'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
export const edit = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/quality-point/{qualityPoint}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
edit.url = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityPoint: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityPoint: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                }

    return edit.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
edit.get = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
edit.head = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
    const editForm = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
        editForm.get = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::edit
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:49
 * @route '/quality-point/{qualityPoint}/edit'
 */
        editForm.head = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::update
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:61
 * @route '/quality-point/{qualityPoint}'
 */
export const update = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/quality-point/{qualityPoint}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::update
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:61
 * @route '/quality-point/{qualityPoint}'
 */
update.url = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityPoint: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityPoint: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                }

    return update.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::update
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:61
 * @route '/quality-point/{qualityPoint}'
 */
update.put = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::update
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:61
 * @route '/quality-point/{qualityPoint}'
 */
    const updateForm = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::update
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:61
 * @route '/quality-point/{qualityPoint}'
 */
        updateForm.put = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\QualityForm\QualityPointController::destroy
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:75
 * @route '/quality-point/{qualityPoint}'
 */
export const destroy = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/quality-point/{qualityPoint}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::destroy
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:75
 * @route '/quality-point/{qualityPoint}'
 */
destroy.url = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { qualityPoint: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { qualityPoint: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    qualityPoint: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        qualityPoint: typeof args.qualityPoint === 'object'
                ? args.qualityPoint.id
                : args.qualityPoint,
                }

    return destroy.definition.url
            .replace('{qualityPoint}', parsedArgs.qualityPoint.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\QualityForm\QualityPointController::destroy
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:75
 * @route '/quality-point/{qualityPoint}'
 */
destroy.delete = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::destroy
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:75
 * @route '/quality-point/{qualityPoint}'
 */
    const destroyForm = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\QualityForm\QualityPointController::destroy
 * @see app/Http/Controllers/QualityForm/QualityPointController.php:75
 * @route '/quality-point/{qualityPoint}'
 */
        destroyForm.delete = (args: { qualityPoint: string | number | { id: string | number } } | [qualityPoint: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const qualityPoint = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
edit: Object.assign(edit, edit),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default qualityPoint