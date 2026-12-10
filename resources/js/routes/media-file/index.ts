import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
export const show = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/media-file/{media}/{name}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
show.url = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    media: args[0],
                    name: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        media: typeof args.media === 'object'
                ? args.media.id
                : args.media,
                                name: args.name,
                }

    return show.definition.url
            .replace('{media}', parsedArgs.media.toString())
            .replace('{name}', parsedArgs.name.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
show.get = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
show.head = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
    const showForm = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
        showForm.get = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MediaFileController::show
 * @see app/Http/Controllers/MediaFileController.php:15
 * @route '/media-file/{media}/{name}'
 */
        showForm.head = (args: { media: number | { id: number }, name: string | number } | [media: number | { id: number }, name: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
const mediaFile = {
    show: Object.assign(show, show),
}

export default mediaFile