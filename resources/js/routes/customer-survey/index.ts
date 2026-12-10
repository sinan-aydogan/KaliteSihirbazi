import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/customer-survey',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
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
 * @route '/customer-survey'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/customer-survey',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
export const show = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
 */
show.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
show.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
    const showForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
        showForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}/edit'
 */
export const edit = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/customer-survey/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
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
 * @route '/customer-survey/{id}/edit'
 */
edit.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
edit.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
    const editForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
        editForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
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
 * @route '/customer-survey/{id}'
 */
export const update = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
 */
update.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
 */
export const destroy = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
 */
destroy.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}'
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
 * @route '/customer-survey/{id}/capa'
 */
export const capa = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

capa.definition = {
    methods: ["post"],
    url: '/customer-survey/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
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
 * @route '/customer-survey/{id}/capa'
 */
capa.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: capa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
    const capaForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: capa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::capa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
        capaForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: capa.url(args, options),
            method: 'post',
        })
    
    capa.form = capaForm
/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
export const action = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

action.definition = {
    methods: ["post"],
    url: '/customer-survey/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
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
 * @route '/customer-survey/{id}/action/{action}'
 */
action.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
    const actionForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
        actionForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action.url(args, options),
            method: 'post',
        })
    
    action.form = actionForm
const customerSurvey = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
show: Object.assign(show, show),
edit: Object.assign(edit, edit),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
capa: Object.assign(capa, capa),
action: Object.assign(action, action),
}

export default customerSurvey