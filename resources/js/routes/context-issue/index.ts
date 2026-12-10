import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/context-issue',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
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
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/context-issue',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
show.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return show.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
    const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
        showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
        showForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
export const edit = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/context-issue/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
edit.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return edit.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
edit.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
edit.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
    const editForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
        editForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
        editForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
update.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
    const updateForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
        updateForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
destroy.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
    const destroyForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
        destroyForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
export const capa = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

capa.definition = {
    methods: ["post"],
    url: '/context-issue/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
capa.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return capa.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
capa.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
    const capaForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: capa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
        capaForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: capa.url(args, options),
            method: 'post',
        })
    
    capa.form = capaForm
/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
export const action = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

action.definition = {
    methods: ["post"],
    url: '/context-issue/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
action.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
action.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
    const actionForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
        actionForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action.url(args, options),
            method: 'post',
        })
    
    action.form = actionForm
const contextIssue = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
show: Object.assign(show, show),
edit: Object.assign(edit, edit),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
capa: Object.assign(capa, capa),
action: Object.assign(action, action),
}

export default contextIssue