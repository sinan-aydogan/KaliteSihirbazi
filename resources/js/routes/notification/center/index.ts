import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/notifications/center',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::index
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:21
 * @route '/notifications/center'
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
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
export const show = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/notifications/center/{message}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
show.url = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { message: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { message: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    message: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        message: typeof args.message === 'object'
                ? args.message.id
                : args.message,
                }

    return show.definition.url
            .replace('{message}', parsedArgs.message.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
show.get = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
show.head = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
    const showForm = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
        showForm.get = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\NotificationCenterController::show
 * @see app/Http/Controllers/Notification/NotificationCenterController.php:59
 * @route '/notifications/center/{message}'
 */
        showForm.head = (args: { message: string | number | { id: string | number } } | [message: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const center = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
}

export default center