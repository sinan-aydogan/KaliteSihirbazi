import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
export const print = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})

print.definition = {
    methods: ["get","head"],
    url: '/management-review/{managementReview}/print',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return print.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.get = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: print.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
print.head = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: print.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
    const printForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: print.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
        printForm.get = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: print.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::print
 * @see app/Http/Controllers/ManagementReviewController.php:70
 * @route '/management-review/{managementReview}/print'
 */
        printForm.head = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: print.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    print.form = printForm
/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
export const collect = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: collect.url(args, options),
    method: 'post',
})

collect.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/collect',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
collect.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return collect.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
collect.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: collect.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
    const collectForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: collect.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::collect
 * @see app/Http/Controllers/ManagementReviewController.php:117
 * @route '/management-review/{managementReview}/collect'
 */
        collectForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: collect.url(args, options),
            method: 'post',
        })
    
    collect.form = collectForm
/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
export const notes = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: notes.url(args, options),
    method: 'post',
})

notes.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/notes',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
notes.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return notes.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
notes.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: notes.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
    const notesForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: notes.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::notes
 * @see app/Http/Controllers/ManagementReviewController.php:126
 * @route '/management-review/{managementReview}/notes'
 */
        notesForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: notes.url(args, options),
            method: 'post',
        })
    
    notes.form = notesForm
/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
export const complete = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

complete.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/complete',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
complete.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return complete.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
complete.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
    const completeForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: complete.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::complete
 * @see app/Http/Controllers/ManagementReviewController.php:143
 * @route '/management-review/{managementReview}/complete'
 */
        completeForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: complete.url(args, options),
            method: 'post',
        })
    
    complete.form = completeForm
/**
* @see \App\Http\Controllers\ManagementReviewController::storeDecision
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
export const storeDecision = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDecision.url(args, options),
    method: 'post',
})

storeDecision.definition = {
    methods: ["post"],
    url: '/management-review/{managementReview}/decision',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::storeDecision
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
storeDecision.url = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return storeDecision.definition.url
            .replace('{managementReview}', parsedArgs.managementReview.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::storeDecision
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
storeDecision.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDecision.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::storeDecision
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
    const storeDecisionForm = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeDecision.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::storeDecision
 * @see app/Http/Controllers/ManagementReviewController.php:154
 * @route '/management-review/{managementReview}/decision'
 */
        storeDecisionForm.post = (args: { managementReview: string | number | { id: string | number } } | [managementReview: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeDecision.url(args, options),
            method: 'post',
        })
    
    storeDecision.form = storeDecisionForm
/**
* @see \App\Http\Controllers\ManagementReviewController::updateDecision
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
export const updateDecision = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateDecision.url(args, options),
    method: 'put',
})

updateDecision.definition = {
    methods: ["put"],
    url: '/management-review-decision/{decision}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::updateDecision
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
updateDecision.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return updateDecision.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::updateDecision
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
updateDecision.put = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateDecision.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::updateDecision
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
    const updateDecisionForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateDecision.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::updateDecision
 * @see app/Http/Controllers/ManagementReviewController.php:167
 * @route '/management-review-decision/{decision}'
 */
        updateDecisionForm.put = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateDecision.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateDecision.form = updateDecisionForm
/**
* @see \App\Http\Controllers\ManagementReviewController::destroyDecision
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
export const destroyDecision = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDecision.url(args, options),
    method: 'delete',
})

destroyDecision.definition = {
    methods: ["delete"],
    url: '/management-review-decision/{decision}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::destroyDecision
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
destroyDecision.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return destroyDecision.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::destroyDecision
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
destroyDecision.delete = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyDecision.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::destroyDecision
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
    const destroyDecisionForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyDecision.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::destroyDecision
 * @see app/Http/Controllers/ManagementReviewController.php:187
 * @route '/management-review-decision/{decision}'
 */
        destroyDecisionForm.delete = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyDecision.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyDecision.form = destroyDecisionForm
/**
* @see \App\Http\Controllers\ManagementReviewController::decisionCapa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
export const decisionCapa = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: decisionCapa.url(args, options),
    method: 'post',
})

decisionCapa.definition = {
    methods: ["post"],
    url: '/management-review-decision/{decision}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::decisionCapa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
decisionCapa.url = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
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

    return decisionCapa.definition.url
            .replace('{decision}', parsedArgs.decision.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::decisionCapa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
decisionCapa.post = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: decisionCapa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::decisionCapa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
    const decisionCapaForm = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: decisionCapa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::decisionCapa
 * @see app/Http/Controllers/ManagementReviewController.php:197
 * @route '/management-review-decision/{decision}/capa'
 */
        decisionCapaForm.post = (args: { decision: string | number | { id: string | number } } | [decision: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: decisionCapa.url(args, options),
            method: 'post',
        })
    
    decisionCapa.form = decisionCapaForm
/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
const index306db33538b5f98301ff03da3ef13033 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: index306db33538b5f98301ff03da3ef13033.url(options),
    method: 'post',
})

index306db33538b5f98301ff03da3ef13033.definition = {
    methods: ["post"],
    url: '/management-review/search',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
index306db33538b5f98301ff03da3ef13033.url = (options?: RouteQueryOptions) => {
    return index306db33538b5f98301ff03da3ef13033.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
index306db33538b5f98301ff03da3ef13033.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: index306db33538b5f98301ff03da3ef13033.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
    const index306db33538b5f98301ff03da3ef13033Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: index306db33538b5f98301ff03da3ef13033.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review/search'
 */
        index306db33538b5f98301ff03da3ef13033Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: index306db33538b5f98301ff03da3ef13033.url(options),
            method: 'post',
        })
    
    index306db33538b5f98301ff03da3ef13033.form = index306db33538b5f98301ff03da3ef13033Form
    /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
const index93c368954038a1af5d388dfd4c82bb9a = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index93c368954038a1af5d388dfd4c82bb9a.url(options),
    method: 'get',
})

index93c368954038a1af5d388dfd4c82bb9a.definition = {
    methods: ["get","head"],
    url: '/management-review',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index93c368954038a1af5d388dfd4c82bb9a.url = (options?: RouteQueryOptions) => {
    return index93c368954038a1af5d388dfd4c82bb9a.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index93c368954038a1af5d388dfd4c82bb9a.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index93c368954038a1af5d388dfd4c82bb9a.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
index93c368954038a1af5d388dfd4c82bb9a.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index93c368954038a1af5d388dfd4c82bb9a.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
    const index93c368954038a1af5d388dfd4c82bb9aForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index93c368954038a1af5d388dfd4c82bb9a.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
        index93c368954038a1af5d388dfd4c82bb9aForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index93c368954038a1af5d388dfd4c82bb9a.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::index
 * @see app/Http/Controllers/ManagementReviewController.php:25
 * @route '/management-review'
 */
        index93c368954038a1af5d388dfd4c82bb9aForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index93c368954038a1af5d388dfd4c82bb9a.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index93c368954038a1af5d388dfd4c82bb9a.form = index93c368954038a1af5d388dfd4c82bb9aForm

/**
* Multiple routes resolve to \App\Http\Controllers\ManagementReviewController::index, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `index['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const index = {
    '/management-review/search': index306db33538b5f98301ff03da3ef13033,
    '/management-review': index93c368954038a1af5d388dfd4c82bb9a,
}

/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/management-review/create',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
    const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: create.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
 */
        createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: create.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::create
 * @see app/Http/Controllers/ManagementReviewController.php:38
 * @route '/management-review/create'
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
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/management-review',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::store
 * @see app/Http/Controllers/ManagementReviewController.php:43
 * @route '/management-review'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
export const show = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return show.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
show.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
    const showForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
        showForm.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::show
 * @see app/Http/Controllers/ManagementReviewController.php:53
 * @route '/management-review/{management_review}'
 */
        showForm.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
export const edit = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/management-review/{management_review}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return edit.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
edit.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
    const editForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
        editForm.get = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ManagementReviewController::edit
 * @see app/Http/Controllers/ManagementReviewController.php:86
 * @route '/management-review/{management_review}/edit'
 */
        editForm.head = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
export const update = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put","patch"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["put","patch"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return update.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.put = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})
/**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
update.patch = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::update
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
    const updateForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
        updateForm.put = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/ManagementReviewController.php:91
 * @route '/management-review/{management_review}'
 */
        updateForm.patch = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
export const destroy = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/management-review/{management_review}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
destroy.url = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { management_review: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { management_review: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    management_review: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        management_review: typeof args.management_review === 'object'
                ? args.management_review.id
                : args.management_review,
                }

    return destroy.definition.url
            .replace('{management_review}', parsedArgs.management_review.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
destroy.delete = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\ManagementReviewController::destroy
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
    const destroyForm = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/ManagementReviewController.php:107
 * @route '/management-review/{management_review}'
 */
        destroyForm.delete = (args: { management_review: string | number | { id: string | number } } | [management_review: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const ManagementReviewController = { print, collect, notes, complete, storeDecision, updateDecision, destroyDecision, decisionCapa, index, create, store, show, edit, update, destroy }

export default ManagementReviewController