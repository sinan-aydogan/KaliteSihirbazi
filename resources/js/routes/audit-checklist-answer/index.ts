import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::updateMany
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:40
 * @route '/audit/{audit}/answers'
 */
export const updateMany = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateMany.url(args, options),
    method: 'put',
})

updateMany.definition = {
    methods: ["put"],
    url: '/audit/{audit}/answers',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::updateMany
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:40
 * @route '/audit/{audit}/answers'
 */
updateMany.url = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { audit: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { audit: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    audit: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        audit: typeof args.audit === 'object'
                ? args.audit.id
                : args.audit,
                }

    return updateMany.definition.url
            .replace('{audit}', parsedArgs.audit.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::updateMany
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:40
 * @route '/audit/{audit}/answers'
 */
updateMany.put = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateMany.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AuditChecklistAnswerController::updateMany
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:40
 * @route '/audit/{audit}/answers'
 */
    const updateManyForm = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateMany.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AuditChecklistAnswerController::updateMany
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:40
 * @route '/audit/{audit}/answers'
 */
        updateManyForm.put = (args: { audit: number | { id: number } } | [audit: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateMany.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateMany.form = updateManyForm
/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::update
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:19
 * @route '/audit-checklist-answer/{auditChecklistAnswer}'
 */
export const update = (args: { auditChecklistAnswer: number | { id: number } } | [auditChecklistAnswer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/audit-checklist-answer/{auditChecklistAnswer}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::update
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:19
 * @route '/audit-checklist-answer/{auditChecklistAnswer}'
 */
update.url = (args: { auditChecklistAnswer: number | { id: number } } | [auditChecklistAnswer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { auditChecklistAnswer: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { auditChecklistAnswer: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    auditChecklistAnswer: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        auditChecklistAnswer: typeof args.auditChecklistAnswer === 'object'
                ? args.auditChecklistAnswer.id
                : args.auditChecklistAnswer,
                }

    return update.definition.url
            .replace('{auditChecklistAnswer}', parsedArgs.auditChecklistAnswer.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\AuditChecklistAnswerController::update
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:19
 * @route '/audit-checklist-answer/{auditChecklistAnswer}'
 */
update.put = (args: { auditChecklistAnswer: number | { id: number } } | [auditChecklistAnswer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AuditChecklistAnswerController::update
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:19
 * @route '/audit-checklist-answer/{auditChecklistAnswer}'
 */
    const updateForm = (args: { auditChecklistAnswer: number | { id: number } } | [auditChecklistAnswer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AuditChecklistAnswerController::update
 * @see app/Http/Controllers/AuditChecklistAnswerController.php:19
 * @route '/audit-checklist-answer/{auditChecklistAnswer}'
 */
        updateForm.put = (args: { auditChecklistAnswer: number | { id: number } } | [auditChecklistAnswer: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const auditChecklistAnswer = {
    updateMany: Object.assign(updateMany, updateMany),
update: Object.assign(update, update),
}

export default auditChecklistAnswer