import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forCapa
 * @see app/Http/Controllers/AiAgentSuggestionController.php:18
 * @route '/capa/{capa}/ai-suggestion'
 */
export const forCapa = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: forCapa.url(args, options),
    method: 'post',
})

forCapa.definition = {
    methods: ["post"],
    url: '/capa/{capa}/ai-suggestion',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forCapa
 * @see app/Http/Controllers/AiAgentSuggestionController.php:18
 * @route '/capa/{capa}/ai-suggestion'
 */
forCapa.url = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { capa: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { capa: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    capa: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        capa: typeof args.capa === 'object'
                ? args.capa.id
                : args.capa,
                }

    return forCapa.definition.url
            .replace('{capa}', parsedArgs.capa.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forCapa
 * @see app/Http/Controllers/AiAgentSuggestionController.php:18
 * @route '/capa/{capa}/ai-suggestion'
 */
forCapa.post = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: forCapa.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentSuggestionController::forCapa
 * @see app/Http/Controllers/AiAgentSuggestionController.php:18
 * @route '/capa/{capa}/ai-suggestion'
 */
    const forCapaForm = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: forCapa.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentSuggestionController::forCapa
 * @see app/Http/Controllers/AiAgentSuggestionController.php:18
 * @route '/capa/{capa}/ai-suggestion'
 */
        forCapaForm.post = (args: { capa: number | { id: number } } | [capa: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: forCapa.url(args, options),
            method: 'post',
        })
    
    forCapa.form = forCapaForm
/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forProblem
 * @see app/Http/Controllers/AiAgentSuggestionController.php:23
 * @route '/problem/{problem}/ai-suggestion'
 */
export const forProblem = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: forProblem.url(args, options),
    method: 'post',
})

forProblem.definition = {
    methods: ["post"],
    url: '/problem/{problem}/ai-suggestion',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forProblem
 * @see app/Http/Controllers/AiAgentSuggestionController.php:23
 * @route '/problem/{problem}/ai-suggestion'
 */
forProblem.url = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return forProblem.definition.url
            .replace('{problem}', parsedArgs.problem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::forProblem
 * @see app/Http/Controllers/AiAgentSuggestionController.php:23
 * @route '/problem/{problem}/ai-suggestion'
 */
forProblem.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: forProblem.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiAgentSuggestionController::forProblem
 * @see app/Http/Controllers/AiAgentSuggestionController.php:23
 * @route '/problem/{problem}/ai-suggestion'
 */
    const forProblemForm = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: forProblem.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentSuggestionController::forProblem
 * @see app/Http/Controllers/AiAgentSuggestionController.php:23
 * @route '/problem/{problem}/ai-suggestion'
 */
        forProblemForm.post = (args: { problem: number | { id: number } } | [problem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: forProblem.url(args, options),
            method: 'post',
        })
    
    forProblem.form = forProblemForm
/**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:28
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
export const feedback = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: feedback.url(args, options),
    method: 'patch',
})

feedback.definition = {
    methods: ["patch"],
    url: '/ai-agent-suggestion/{aiAgentSuggestion}/feedback',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:28
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
feedback.url = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { aiAgentSuggestion: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { aiAgentSuggestion: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    aiAgentSuggestion: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        aiAgentSuggestion: typeof args.aiAgentSuggestion === 'object'
                ? args.aiAgentSuggestion.id
                : args.aiAgentSuggestion,
                }

    return feedback.definition.url
            .replace('{aiAgentSuggestion}', parsedArgs.aiAgentSuggestion.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:28
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
feedback.patch = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: feedback.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:28
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
    const feedbackForm = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: feedback.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:28
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
        feedbackForm.patch = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: feedback.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    feedback.form = feedbackForm
const AiAgentSuggestionController = { forCapa, forProblem, feedback }

export default AiAgentSuggestionController