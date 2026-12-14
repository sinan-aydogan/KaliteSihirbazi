import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AiAgentController::restoreDefaults
 * @see app/Http/Controllers/AiAgentController.php:116
 * @route '/ai-agent/restore-defaults'
 */
export const restoreDefaults = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restoreDefaults.url(options),
    method: 'post',
})

restoreDefaults.definition = {
    methods: ["post"],
    url: '/ai-agent/restore-defaults',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentController::restoreDefaults
 * @see app/Http/Controllers/AiAgentController.php:116
 * @route '/ai-agent/restore-defaults'
 */
restoreDefaults.url = (options?: RouteQueryOptions) => {
    return restoreDefaults.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::restoreDefaults
 * @see app/Http/Controllers/AiAgentController.php:116
 * @route '/ai-agent/restore-defaults'
 */
restoreDefaults.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: restoreDefaults.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentController::restoreDefaults
 * @see app/Http/Controllers/AiAgentController.php:116
 * @route '/ai-agent/restore-defaults'
 */
    const restoreDefaultsForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: restoreDefaults.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::restoreDefaults
 * @see app/Http/Controllers/AiAgentController.php:116
 * @route '/ai-agent/restore-defaults'
 */
        restoreDefaultsForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: restoreDefaults.url(options),
            method: 'post',
        })
    
    restoreDefaults.form = restoreDefaultsForm
/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent/search'
 */
const indexc9902b31e18aeda77970e0871e429d2d = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: indexc9902b31e18aeda77970e0871e429d2d.url(options),
    method: 'post',
})

indexc9902b31e18aeda77970e0871e429d2d.definition = {
    methods: ["post"],
    url: '/ai-agent/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent/search'
 */
indexc9902b31e18aeda77970e0871e429d2d.url = (options?: RouteQueryOptions) => {
    return indexc9902b31e18aeda77970e0871e429d2d.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent/search'
 */
indexc9902b31e18aeda77970e0871e429d2d.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: indexc9902b31e18aeda77970e0871e429d2d.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent/search'
 */
    const indexc9902b31e18aeda77970e0871e429d2dForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: indexc9902b31e18aeda77970e0871e429d2d.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent/search'
 */
        indexc9902b31e18aeda77970e0871e429d2dForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: indexc9902b31e18aeda77970e0871e429d2d.url(options),
            method: 'post',
        })
    
    indexc9902b31e18aeda77970e0871e429d2d.form = indexc9902b31e18aeda77970e0871e429d2dForm
    /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
const indexc76b45f5beefa3b16b30237e5f0522c2 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexc76b45f5beefa3b16b30237e5f0522c2.url(options),
    method: 'get',
})

indexc76b45f5beefa3b16b30237e5f0522c2.definition = {
    methods: ["get","head"],
    url: '/ai-agent',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
indexc76b45f5beefa3b16b30237e5f0522c2.url = (options?: RouteQueryOptions) => {
    return indexc76b45f5beefa3b16b30237e5f0522c2.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
indexc76b45f5beefa3b16b30237e5f0522c2.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexc76b45f5beefa3b16b30237e5f0522c2.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
indexc76b45f5beefa3b16b30237e5f0522c2.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexc76b45f5beefa3b16b30237e5f0522c2.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
    const indexc76b45f5beefa3b16b30237e5f0522c2Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexc76b45f5beefa3b16b30237e5f0522c2.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
        indexc76b45f5beefa3b16b30237e5f0522c2Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexc76b45f5beefa3b16b30237e5f0522c2.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiAgentController::index
 * @see app/Http/Controllers/AiAgentController.php:17
 * @route '/ai-agent'
 */
        indexc76b45f5beefa3b16b30237e5f0522c2Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexc76b45f5beefa3b16b30237e5f0522c2.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexc76b45f5beefa3b16b30237e5f0522c2.form = indexc76b45f5beefa3b16b30237e5f0522c2Form

/**
* Multiple routes resolve to \App\Http\Controllers\AiAgentController::index, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `index['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const index = {
    '/ai-agent/search': indexc9902b31e18aeda77970e0871e429d2d,
    '/ai-agent': indexc76b45f5beefa3b16b30237e5f0522c2,
}

/**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/ai-agent/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiAgentController::create
 * @see app/Http/Controllers/AiAgentController.php:40
 * @route '/ai-agent/create'
 */
        createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    create.form = createForm
/**
* @see \App\Http\Controllers\AiAgentController::store
 * @see app/Http/Controllers/AiAgentController.php:45
 * @route '/ai-agent'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/ai-agent',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentController::store
 * @see app/Http/Controllers/AiAgentController.php:45
 * @route '/ai-agent'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::store
 * @see app/Http/Controllers/AiAgentController.php:45
 * @route '/ai-agent'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentController::store
 * @see app/Http/Controllers/AiAgentController.php:45
 * @route '/ai-agent'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::store
 * @see app/Http/Controllers/AiAgentController.php:45
 * @route '/ai-agent'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
export const show = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/ai-agent/{ai_agent}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
show.url = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_agent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_agent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_agent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_agent: typeof args.ai_agent === 'object'
                ? args.ai_agent.id
                : args.ai_agent,
                }

    return show.definition.url
            .replace('{ai_agent}', parsedArgs.ai_agent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
show.get = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
show.head = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
    const showForm = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
        showForm.get = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiAgentController::show
 * @see app/Http/Controllers/AiAgentController.php:62
 * @route '/ai-agent/{ai_agent}'
 */
        showForm.head = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
export const edit = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/ai-agent/{ai_agent}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
edit.url = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_agent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_agent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_agent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_agent: typeof args.ai_agent === 'object'
                ? args.ai_agent.id
                : args.ai_agent,
                }

    return edit.definition.url
            .replace('{ai_agent}', parsedArgs.ai_agent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
edit.get = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
edit.head = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
    const editForm = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
        editForm.get = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AiAgentController::edit
 * @see app/Http/Controllers/AiAgentController.php:78
 * @route '/ai-agent/{ai_agent}/edit'
 */
        editForm.head = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
export const update = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/ai-agent/{ai_agent}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
update.url = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_agent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_agent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_agent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_agent: typeof args.ai_agent === 'object'
                ? args.ai_agent.id
                : args.ai_agent,
                }

    return update.definition.url
            .replace('{ai_agent}', parsedArgs.ai_agent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
update.put = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})
/**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
update.patch = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
    const updateForm = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
        updateForm.put = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
            /**
* @see \App\Http\Controllers\AiAgentController::update
 * @see app/Http/Controllers/AiAgentController.php:83
 * @route '/ai-agent/{ai_agent}'
 */
        updateForm.patch = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\AiAgentController::destroy
 * @see app/Http/Controllers/AiAgentController.php:96
 * @route '/ai-agent/{ai_agent}'
 */
export const destroy = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/ai-agent/{ai_agent}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\AiAgentController::destroy
 * @see app/Http/Controllers/AiAgentController.php:96
 * @route '/ai-agent/{ai_agent}'
 */
destroy.url = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { ai_agent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { ai_agent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    ai_agent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        ai_agent: typeof args.ai_agent === 'object'
                ? args.ai_agent.id
                : args.ai_agent,
                }

    return destroy.definition.url
            .replace('{ai_agent}', parsedArgs.ai_agent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentController::destroy
 * @see app/Http/Controllers/AiAgentController.php:96
 * @route '/ai-agent/{ai_agent}'
 */
destroy.delete = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\AiAgentController::destroy
 * @see app/Http/Controllers/AiAgentController.php:96
 * @route '/ai-agent/{ai_agent}'
 */
    const destroyForm = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentController::destroy
 * @see app/Http/Controllers/AiAgentController.php:96
 * @route '/ai-agent/{ai_agent}'
 */
        destroyForm.delete = (args: { ai_agent: number | { id: number } } | [ai_agent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const AiAgentController = { restoreDefaults, index, create, store, show, edit, update, destroy }

export default AiAgentController