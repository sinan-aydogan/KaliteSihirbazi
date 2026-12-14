import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:29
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
 * @see app/Http/Controllers/AiAgentSuggestionController.php:29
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
 * @see app/Http/Controllers/AiAgentSuggestionController.php:29
 * @route '/ai-agent-suggestion/{aiAgentSuggestion}/feedback'
 */
feedback.patch = (args: { aiAgentSuggestion: number | { id: number } } | [aiAgentSuggestion: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: feedback.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\AiAgentSuggestionController::feedback
 * @see app/Http/Controllers/AiAgentSuggestionController.php:29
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
 * @see app/Http/Controllers/AiAgentSuggestionController.php:29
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
const aiAgentSuggestion = {
    feedback: Object.assign(feedback, feedback),
}

export default aiAgentSuggestion