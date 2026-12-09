import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import sent from './sent'
import center from './center'
/**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/notifications',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\NotificationController::index
 * @see app/Http/Controllers/Notification/NotificationController.php:20
 * @route '/notifications'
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
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
export const feed = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: feed.url(options),
    method: 'get',
})

feed.definition = {
    methods: ["get","head"],
    url: '/notifications/feed',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
feed.url = (options?: RouteQueryOptions) => {
    return feed.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
feed.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: feed.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
feed.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: feed.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
    const feedForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: feed.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
        feedForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: feed.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\NotificationController::feed
 * @see app/Http/Controllers/Notification/NotificationController.php:63
 * @route '/notifications/feed'
 */
        feedForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: feed.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    feed.form = feedForm
/**
* @see \App\Http\Controllers\Notification\NotificationController::readAll
 * @see app/Http/Controllers/Notification/NotificationController.php:89
 * @route '/notifications/read-all'
 */
export const readAll = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: readAll.url(options),
    method: 'post',
})

readAll.definition = {
    methods: ["post"],
    url: '/notifications/read-all',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::readAll
 * @see app/Http/Controllers/Notification/NotificationController.php:89
 * @route '/notifications/read-all'
 */
readAll.url = (options?: RouteQueryOptions) => {
    return readAll.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::readAll
 * @see app/Http/Controllers/Notification/NotificationController.php:89
 * @route '/notifications/read-all'
 */
readAll.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: readAll.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::readAll
 * @see app/Http/Controllers/Notification/NotificationController.php:89
 * @route '/notifications/read-all'
 */
    const readAllForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: readAll.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::readAll
 * @see app/Http/Controllers/Notification/NotificationController.php:89
 * @route '/notifications/read-all'
 */
        readAllForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: readAll.url(options),
            method: 'post',
        })
    
    readAll.form = readAllForm
/**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
export const show = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/notifications/{recipient}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
show.url = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recipient: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { recipient: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    recipient: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        recipient: typeof args.recipient === 'object'
                ? args.recipient.id
                : args.recipient,
                }

    return show.definition.url
            .replace('{recipient}', parsedArgs.recipient.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
show.get = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
show.head = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
    const showForm = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
        showForm.get = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Notification\NotificationController::show
 * @see app/Http/Controllers/Notification/NotificationController.php:52
 * @route '/notifications/{recipient}'
 */
        showForm.head = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Notification\NotificationController::read
 * @see app/Http/Controllers/Notification/NotificationController.php:81
 * @route '/notifications/{recipient}/read'
 */
export const read = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: read.url(args, options),
    method: 'post',
})

read.definition = {
    methods: ["post"],
    url: '/notifications/{recipient}/read',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::read
 * @see app/Http/Controllers/Notification/NotificationController.php:81
 * @route '/notifications/{recipient}/read'
 */
read.url = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recipient: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { recipient: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    recipient: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        recipient: typeof args.recipient === 'object'
                ? args.recipient.id
                : args.recipient,
                }

    return read.definition.url
            .replace('{recipient}', parsedArgs.recipient.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::read
 * @see app/Http/Controllers/Notification/NotificationController.php:81
 * @route '/notifications/{recipient}/read'
 */
read.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: read.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::read
 * @see app/Http/Controllers/Notification/NotificationController.php:81
 * @route '/notifications/{recipient}/read'
 */
    const readForm = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: read.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::read
 * @see app/Http/Controllers/Notification/NotificationController.php:81
 * @route '/notifications/{recipient}/read'
 */
        readForm.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: read.url(args, options),
            method: 'post',
        })
    
    read.form = readForm
/**
* @see \App\Http\Controllers\Notification\NotificationController::acknowledge
 * @see app/Http/Controllers/Notification/NotificationController.php:98
 * @route '/notifications/{recipient}/acknowledge'
 */
export const acknowledge = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acknowledge.url(args, options),
    method: 'post',
})

acknowledge.definition = {
    methods: ["post"],
    url: '/notifications/{recipient}/acknowledge',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::acknowledge
 * @see app/Http/Controllers/Notification/NotificationController.php:98
 * @route '/notifications/{recipient}/acknowledge'
 */
acknowledge.url = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recipient: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { recipient: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    recipient: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        recipient: typeof args.recipient === 'object'
                ? args.recipient.id
                : args.recipient,
                }

    return acknowledge.definition.url
            .replace('{recipient}', parsedArgs.recipient.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::acknowledge
 * @see app/Http/Controllers/Notification/NotificationController.php:98
 * @route '/notifications/{recipient}/acknowledge'
 */
acknowledge.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: acknowledge.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::acknowledge
 * @see app/Http/Controllers/Notification/NotificationController.php:98
 * @route '/notifications/{recipient}/acknowledge'
 */
    const acknowledgeForm = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: acknowledge.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::acknowledge
 * @see app/Http/Controllers/Notification/NotificationController.php:98
 * @route '/notifications/{recipient}/acknowledge'
 */
        acknowledgeForm.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: acknowledge.url(args, options),
            method: 'post',
        })
    
    acknowledge.form = acknowledgeForm
/**
* @see \App\Http\Controllers\Notification\NotificationController::respond
 * @see app/Http/Controllers/Notification/NotificationController.php:108
 * @route '/notifications/{recipient}/respond'
 */
export const respond = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: respond.url(args, options),
    method: 'post',
})

respond.definition = {
    methods: ["post"],
    url: '/notifications/{recipient}/respond',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Notification\NotificationController::respond
 * @see app/Http/Controllers/Notification/NotificationController.php:108
 * @route '/notifications/{recipient}/respond'
 */
respond.url = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { recipient: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { recipient: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    recipient: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        recipient: typeof args.recipient === 'object'
                ? args.recipient.id
                : args.recipient,
                }

    return respond.definition.url
            .replace('{recipient}', parsedArgs.recipient.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Notification\NotificationController::respond
 * @see app/Http/Controllers/Notification/NotificationController.php:108
 * @route '/notifications/{recipient}/respond'
 */
respond.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: respond.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Notification\NotificationController::respond
 * @see app/Http/Controllers/Notification/NotificationController.php:108
 * @route '/notifications/{recipient}/respond'
 */
    const respondForm = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: respond.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Notification\NotificationController::respond
 * @see app/Http/Controllers/Notification/NotificationController.php:108
 * @route '/notifications/{recipient}/respond'
 */
        respondForm.post = (args: { recipient: string | number | { id: string | number } } | [recipient: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: respond.url(args, options),
            method: 'post',
        })
    
    respond.form = respondForm
const notification = {
    index: Object.assign(index, index),
feed: Object.assign(feed, feed),
readAll: Object.assign(readAll, readAll),
sent: Object.assign(sent, sent),
center: Object.assign(center, center),
show: Object.assign(show, show),
read: Object.assign(read, read),
acknowledge: Object.assign(acknowledge, acknowledge),
respond: Object.assign(respond, respond),
}

export default notification