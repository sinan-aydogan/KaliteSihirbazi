import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\AiAgentContextController::store
 * @see app/Http/Controllers/AiAgentContextController.php:11
 * @route '/ai-agent/{aiAgent}/context'
 */
export const store = (args: { aiAgent: number | { id: number } } | [aiAgent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/ai-agent/{aiAgent}/context',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentContextController::store
 * @see app/Http/Controllers/AiAgentContextController.php:11
 * @route '/ai-agent/{aiAgent}/context'
 */
store.url = (args: { aiAgent: number | { id: number } } | [aiAgent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { aiAgent: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { aiAgent: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    aiAgent: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        aiAgent: typeof args.aiAgent === 'object'
                ? args.aiAgent.id
                : args.aiAgent,
                }

    return store.definition.url
            .replace('{aiAgent}', parsedArgs.aiAgent.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentContextController::store
 * @see app/Http/Controllers/AiAgentContextController.php:11
 * @route '/ai-agent/{aiAgent}/context'
 */
store.post = (args: { aiAgent: number | { id: number } } | [aiAgent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentContextController::store
 * @see app/Http/Controllers/AiAgentContextController.php:11
 * @route '/ai-agent/{aiAgent}/context'
 */
    const storeForm = (args: { aiAgent: number | { id: number } } | [aiAgent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentContextController::store
 * @see app/Http/Controllers/AiAgentContextController.php:11
 * @route '/ai-agent/{aiAgent}/context'
 */
        storeForm.post = (args: { aiAgent: number | { id: number } } | [aiAgent: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\AiAgentContextController::update
 * @see app/Http/Controllers/AiAgentContextController.php:20
 * @route '/ai-agent-context/{aiAgentContext}'
 */
export const update = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/ai-agent-context/{aiAgentContext}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AiAgentContextController::update
 * @see app/Http/Controllers/AiAgentContextController.php:20
 * @route '/ai-agent-context/{aiAgentContext}'
 */
update.url = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { aiAgentContext: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { aiAgentContext: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    aiAgentContext: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        aiAgentContext: typeof args.aiAgentContext === 'object'
                ? args.aiAgentContext.id
                : args.aiAgentContext,
                }

    return update.definition.url
            .replace('{aiAgentContext}', parsedArgs.aiAgentContext.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentContextController::update
 * @see app/Http/Controllers/AiAgentContextController.php:20
 * @route '/ai-agent-context/{aiAgentContext}'
 */
update.put = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AiAgentContextController::update
 * @see app/Http/Controllers/AiAgentContextController.php:20
 * @route '/ai-agent-context/{aiAgentContext}'
 */
    const updateForm = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentContextController::update
 * @see app/Http/Controllers/AiAgentContextController.php:20
 * @route '/ai-agent-context/{aiAgentContext}'
 */
        updateForm.put = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\AiAgentContextController::destroy
 * @see app/Http/Controllers/AiAgentContextController.php:29
 * @route '/ai-agent-context/{aiAgentContext}'
 */
export const destroy = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/ai-agent-context/{aiAgentContext}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\AiAgentContextController::destroy
 * @see app/Http/Controllers/AiAgentContextController.php:29
 * @route '/ai-agent-context/{aiAgentContext}'
 */
destroy.url = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { aiAgentContext: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { aiAgentContext: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    aiAgentContext: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        aiAgentContext: typeof args.aiAgentContext === 'object'
                ? args.aiAgentContext.id
                : args.aiAgentContext,
                }

    return destroy.definition.url
            .replace('{aiAgentContext}', parsedArgs.aiAgentContext.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentContextController::destroy
 * @see app/Http/Controllers/AiAgentContextController.php:29
 * @route '/ai-agent-context/{aiAgentContext}'
 */
destroy.delete = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\AiAgentContextController::destroy
 * @see app/Http/Controllers/AiAgentContextController.php:29
 * @route '/ai-agent-context/{aiAgentContext}'
 */
    const destroyForm = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentContextController::destroy
 * @see app/Http/Controllers/AiAgentContextController.php:29
 * @route '/ai-agent-context/{aiAgentContext}'
 */
        destroyForm.delete = (args: { aiAgentContext: number | { id: number } } | [aiAgentContext: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const aiAgentContext = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default aiAgentContext