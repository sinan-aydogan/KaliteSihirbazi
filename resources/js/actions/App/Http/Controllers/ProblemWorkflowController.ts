import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordImmediateAction
 * @see app/Http/Controllers/ProblemWorkflowController.php:17
 * @route '/problem/{problem}/immediate-action'
 */
export const recordImmediateAction = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: recordImmediateAction.url(args, options),
    method: 'post',
})

recordImmediateAction.definition = {
    methods: ["post"],
    url: '/problem/{problem}/immediate-action',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordImmediateAction
 * @see app/Http/Controllers/ProblemWorkflowController.php:17
 * @route '/problem/{problem}/immediate-action'
 */
recordImmediateAction.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { problem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { problem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    problem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        problem: typeof args.problem === 'object'
                ? args.problem.id
                : args.problem,
                }

    return recordImmediateAction.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordImmediateAction
 * @see app/Http/Controllers/ProblemWorkflowController.php:17
 * @route '/problem/{problem}/immediate-action'
 */
recordImmediateAction.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: recordImmediateAction.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProblemWorkflowController::recordImmediateAction
 * @see app/Http/Controllers/ProblemWorkflowController.php:17
 * @route '/problem/{problem}/immediate-action'
 */
    const recordImmediateActionForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: recordImmediateAction.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProblemWorkflowController::recordImmediateAction
 * @see app/Http/Controllers/ProblemWorkflowController.php:17
 * @route '/problem/{problem}/immediate-action'
 */
        recordImmediateActionForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: recordImmediateAction.url(args, options),
            method: 'post',
        })
    
    recordImmediateAction.form = recordImmediateActionForm
/**
* @see \App\Http\Controllers\ProblemWorkflowController::markUnderReview
 * @see app/Http/Controllers/ProblemWorkflowController.php:25
 * @route '/problem/{problem}/mark-under-review'
 */
export const markUnderReview = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: markUnderReview.url(args, options),
    method: 'post',
})

markUnderReview.definition = {
    methods: ["post"],
    url: '/problem/{problem}/mark-under-review',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProblemWorkflowController::markUnderReview
 * @see app/Http/Controllers/ProblemWorkflowController.php:25
 * @route '/problem/{problem}/mark-under-review'
 */
markUnderReview.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { problem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { problem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    problem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        problem: typeof args.problem === 'object'
                ? args.problem.id
                : args.problem,
                }

    return markUnderReview.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProblemWorkflowController::markUnderReview
 * @see app/Http/Controllers/ProblemWorkflowController.php:25
 * @route '/problem/{problem}/mark-under-review'
 */
markUnderReview.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: markUnderReview.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProblemWorkflowController::markUnderReview
 * @see app/Http/Controllers/ProblemWorkflowController.php:25
 * @route '/problem/{problem}/mark-under-review'
 */
    const markUnderReviewForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: markUnderReview.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProblemWorkflowController::markUnderReview
 * @see app/Http/Controllers/ProblemWorkflowController.php:25
 * @route '/problem/{problem}/mark-under-review'
 */
        markUnderReviewForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: markUnderReview.url(args, options),
            method: 'post',
        })
    
    markUnderReview.form = markUnderReviewForm
/**
* @see \App\Http\Controllers\ProblemWorkflowController::closeWithoutCapa
 * @see app/Http/Controllers/ProblemWorkflowController.php:33
 * @route '/problem/{problem}/close-without-capa'
 */
export const closeWithoutCapa = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: closeWithoutCapa.url(args, options),
    method: 'post',
})

closeWithoutCapa.definition = {
    methods: ["post"],
    url: '/problem/{problem}/close-without-capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProblemWorkflowController::closeWithoutCapa
 * @see app/Http/Controllers/ProblemWorkflowController.php:33
 * @route '/problem/{problem}/close-without-capa'
 */
closeWithoutCapa.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { problem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { problem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    problem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        problem: typeof args.problem === 'object'
                ? args.problem.id
                : args.problem,
                }

    return closeWithoutCapa.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProblemWorkflowController::closeWithoutCapa
 * @see app/Http/Controllers/ProblemWorkflowController.php:33
 * @route '/problem/{problem}/close-without-capa'
 */
closeWithoutCapa.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: closeWithoutCapa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProblemWorkflowController::closeWithoutCapa
 * @see app/Http/Controllers/ProblemWorkflowController.php:33
 * @route '/problem/{problem}/close-without-capa'
 */
    const closeWithoutCapaForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: closeWithoutCapa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProblemWorkflowController::closeWithoutCapa
 * @see app/Http/Controllers/ProblemWorkflowController.php:33
 * @route '/problem/{problem}/close-without-capa'
 */
        closeWithoutCapaForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: closeWithoutCapa.url(args, options),
            method: 'post',
        })
    
    closeWithoutCapa.form = closeWithoutCapaForm
/**
* @see \App\Http\Controllers\ProblemWorkflowController::close
 * @see app/Http/Controllers/ProblemWorkflowController.php:41
 * @route '/problem/{problem}/close'
 */
export const close = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(args, options),
    method: 'post',
})

close.definition = {
    methods: ["post"],
    url: '/problem/{problem}/close',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProblemWorkflowController::close
 * @see app/Http/Controllers/ProblemWorkflowController.php:41
 * @route '/problem/{problem}/close'
 */
close.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { problem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { problem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    problem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        problem: typeof args.problem === 'object'
                ? args.problem.id
                : args.problem,
                }

    return close.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProblemWorkflowController::close
 * @see app/Http/Controllers/ProblemWorkflowController.php:41
 * @route '/problem/{problem}/close'
 */
close.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProblemWorkflowController::close
 * @see app/Http/Controllers/ProblemWorkflowController.php:41
 * @route '/problem/{problem}/close'
 */
    const closeForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: close.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProblemWorkflowController::close
 * @see app/Http/Controllers/ProblemWorkflowController.php:41
 * @route '/problem/{problem}/close'
 */
        closeForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: close.url(args, options),
            method: 'post',
        })
    
    close.form = closeForm
/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordDisposition
 * @see app/Http/Controllers/ProblemWorkflowController.php:49
 * @route '/problem/{problem}/disposition'
 */
export const recordDisposition = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: recordDisposition.url(args, options),
    method: 'post',
})

recordDisposition.definition = {
    methods: ["post"],
    url: '/problem/{problem}/disposition',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordDisposition
 * @see app/Http/Controllers/ProblemWorkflowController.php:49
 * @route '/problem/{problem}/disposition'
 */
recordDisposition.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { problem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { problem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    problem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        problem: typeof args.problem === 'object'
                ? args.problem.id
                : args.problem,
                }

    return recordDisposition.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProblemWorkflowController::recordDisposition
 * @see app/Http/Controllers/ProblemWorkflowController.php:49
 * @route '/problem/{problem}/disposition'
 */
recordDisposition.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: recordDisposition.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProblemWorkflowController::recordDisposition
 * @see app/Http/Controllers/ProblemWorkflowController.php:49
 * @route '/problem/{problem}/disposition'
 */
    const recordDispositionForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: recordDisposition.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProblemWorkflowController::recordDisposition
 * @see app/Http/Controllers/ProblemWorkflowController.php:49
 * @route '/problem/{problem}/disposition'
 */
        recordDispositionForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: recordDisposition.url(args, options),
            method: 'post',
        })
    
    recordDisposition.form = recordDispositionForm
const ProblemWorkflowController = { recordImmediateAction, markUnderReview, closeWithoutCapa, close, recordDisposition }

export default ProblemWorkflowController