import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
const indexd8ea2e086cfa14e4e78889804979f7dd = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'get',
})

indexd8ea2e086cfa14e4e78889804979f7dd.definition = {
    methods: ["get","head"],
    url: '/legal-requirement',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.url = (options?: RouteQueryOptions) => {
    return indexd8ea2e086cfa14e4e78889804979f7dd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
    const indexd8ea2e086cfa14e4e78889804979f7ddForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
        indexd8ea2e086cfa14e4e78889804979f7ddForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/legal-requirement'
 */
        indexd8ea2e086cfa14e4e78889804979f7ddForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd8ea2e086cfa14e4e78889804979f7dd.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexd8ea2e086cfa14e4e78889804979f7dd.form = indexd8ea2e086cfa14e4e78889804979f7ddForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
const indexa14e15f31332e2e111e1fe49e82ec5a6 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'get',
})

indexa14e15f31332e2e111e1fe49e82ec5a6.definition = {
    methods: ["get","head"],
    url: '/ohs-incident',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.url = (options?: RouteQueryOptions) => {
    return indexa14e15f31332e2e111e1fe49e82ec5a6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
    const indexa14e15f31332e2e111e1fe49e82ec5a6Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
        indexa14e15f31332e2e111e1fe49e82ec5a6Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-incident'
 */
        indexa14e15f31332e2e111e1fe49e82ec5a6Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexa14e15f31332e2e111e1fe49e82ec5a6.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexa14e15f31332e2e111e1fe49e82ec5a6.form = indexa14e15f31332e2e111e1fe49e82ec5a6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
const index343fec6a74a1af3eb2c29bf5687f12c1 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'get',
})

index343fec6a74a1af3eb2c29bf5687f12c1.definition = {
    methods: ["get","head"],
    url: '/ohs-risk-assessment',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.url = (options?: RouteQueryOptions) => {
    return index343fec6a74a1af3eb2c29bf5687f12c1.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
    const index343fec6a74a1af3eb2c29bf5687f12c1Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
        index343fec6a74a1af3eb2c29bf5687f12c1Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ohs-risk-assessment'
 */
        index343fec6a74a1af3eb2c29bf5687f12c1Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index343fec6a74a1af3eb2c29bf5687f12c1.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index343fec6a74a1af3eb2c29bf5687f12c1.form = index343fec6a74a1af3eb2c29bf5687f12c1Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
const index5f2454b16ae8e3c54f85f456090ed809 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'get',
})

index5f2454b16ae8e3c54f85f456090ed809.definition = {
    methods: ["get","head"],
    url: '/ppe',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.url = (options?: RouteQueryOptions) => {
    return index5f2454b16ae8e3c54f85f456090ed809.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
    const index5f2454b16ae8e3c54f85f456090ed809Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index5f2454b16ae8e3c54f85f456090ed809.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
        index5f2454b16ae8e3c54f85f456090ed809Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index5f2454b16ae8e3c54f85f456090ed809.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/ppe'
 */
        index5f2454b16ae8e3c54f85f456090ed809Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index5f2454b16ae8e3c54f85f456090ed809.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index5f2454b16ae8e3c54f85f456090ed809.form = index5f2454b16ae8e3c54f85f456090ed809Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
const index042385e5c0a30da7b39cf9837e53bb94 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'get',
})

index042385e5c0a30da7b39cf9837e53bb94.definition = {
    methods: ["get","head"],
    url: '/health-examination',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.url = (options?: RouteQueryOptions) => {
    return index042385e5c0a30da7b39cf9837e53bb94.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
    const index042385e5c0a30da7b39cf9837e53bb94Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index042385e5c0a30da7b39cf9837e53bb94.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
        index042385e5c0a30da7b39cf9837e53bb94Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index042385e5c0a30da7b39cf9837e53bb94.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/health-examination'
 */
        index042385e5c0a30da7b39cf9837e53bb94Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index042385e5c0a30da7b39cf9837e53bb94.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index042385e5c0a30da7b39cf9837e53bb94.form = index042385e5c0a30da7b39cf9837e53bb94Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
const index74ef3d30aa23856a520620f2d6c85eb6 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'get',
})

index74ef3d30aa23856a520620f2d6c85eb6.definition = {
    methods: ["get","head"],
    url: '/emergency-drill',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.url = (options?: RouteQueryOptions) => {
    return index74ef3d30aa23856a520620f2d6c85eb6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
    const index74ef3d30aa23856a520620f2d6c85eb6Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
        index74ef3d30aa23856a520620f2d6c85eb6Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:32
 * @route '/emergency-drill'
 */
        index74ef3d30aa23856a520620f2d6c85eb6Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index74ef3d30aa23856a520620f2d6c85eb6.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index74ef3d30aa23856a520620f2d6c85eb6.form = index74ef3d30aa23856a520620f2d6c85eb6Form

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::index, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `index['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const index = {
    '/legal-requirement': indexd8ea2e086cfa14e4e78889804979f7dd,
    '/ohs-incident': indexa14e15f31332e2e111e1fe49e82ec5a6,
    '/ohs-risk-assessment': index343fec6a74a1af3eb2c29bf5687f12c1,
    '/ppe': index5f2454b16ae8e3c54f85f456090ed809,
    '/health-examination': index042385e5c0a30da7b39cf9837e53bb94,
    '/emergency-drill': index74ef3d30aa23856a520620f2d6c85eb6,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/legal-requirement'
 */
const stored8ea2e086cfa14e4e78889804979f7dd = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'post',
})

stored8ea2e086cfa14e4e78889804979f7dd.definition = {
    methods: ["post"],
    url: '/legal-requirement',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/legal-requirement'
 */
stored8ea2e086cfa14e4e78889804979f7dd.url = (options?: RouteQueryOptions) => {
    return stored8ea2e086cfa14e4e78889804979f7dd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/legal-requirement'
 */
stored8ea2e086cfa14e4e78889804979f7dd.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/legal-requirement'
 */
    const stored8ea2e086cfa14e4e78889804979f7ddForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/legal-requirement'
 */
        stored8ea2e086cfa14e4e78889804979f7ddForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
            method: 'post',
        })
    
    stored8ea2e086cfa14e4e78889804979f7dd.form = stored8ea2e086cfa14e4e78889804979f7ddForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-incident'
 */
const storea14e15f31332e2e111e1fe49e82ec5a6 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'post',
})

storea14e15f31332e2e111e1fe49e82ec5a6.definition = {
    methods: ["post"],
    url: '/ohs-incident',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-incident'
 */
storea14e15f31332e2e111e1fe49e82ec5a6.url = (options?: RouteQueryOptions) => {
    return storea14e15f31332e2e111e1fe49e82ec5a6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-incident'
 */
storea14e15f31332e2e111e1fe49e82ec5a6.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-incident'
 */
    const storea14e15f31332e2e111e1fe49e82ec5a6Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-incident'
 */
        storea14e15f31332e2e111e1fe49e82ec5a6Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
            method: 'post',
        })
    
    storea14e15f31332e2e111e1fe49e82ec5a6.form = storea14e15f31332e2e111e1fe49e82ec5a6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-risk-assessment'
 */
const store343fec6a74a1af3eb2c29bf5687f12c1 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'post',
})

store343fec6a74a1af3eb2c29bf5687f12c1.definition = {
    methods: ["post"],
    url: '/ohs-risk-assessment',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-risk-assessment'
 */
store343fec6a74a1af3eb2c29bf5687f12c1.url = (options?: RouteQueryOptions) => {
    return store343fec6a74a1af3eb2c29bf5687f12c1.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-risk-assessment'
 */
store343fec6a74a1af3eb2c29bf5687f12c1.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-risk-assessment'
 */
    const store343fec6a74a1af3eb2c29bf5687f12c1Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ohs-risk-assessment'
 */
        store343fec6a74a1af3eb2c29bf5687f12c1Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
            method: 'post',
        })
    
    store343fec6a74a1af3eb2c29bf5687f12c1.form = store343fec6a74a1af3eb2c29bf5687f12c1Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ppe'
 */
const store5f2454b16ae8e3c54f85f456090ed809 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'post',
})

store5f2454b16ae8e3c54f85f456090ed809.definition = {
    methods: ["post"],
    url: '/ppe',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ppe'
 */
store5f2454b16ae8e3c54f85f456090ed809.url = (options?: RouteQueryOptions) => {
    return store5f2454b16ae8e3c54f85f456090ed809.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ppe'
 */
store5f2454b16ae8e3c54f85f456090ed809.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ppe'
 */
    const store5f2454b16ae8e3c54f85f456090ed809Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store5f2454b16ae8e3c54f85f456090ed809.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/ppe'
 */
        store5f2454b16ae8e3c54f85f456090ed809Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store5f2454b16ae8e3c54f85f456090ed809.url(options),
            method: 'post',
        })
    
    store5f2454b16ae8e3c54f85f456090ed809.form = store5f2454b16ae8e3c54f85f456090ed809Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/health-examination'
 */
const store042385e5c0a30da7b39cf9837e53bb94 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'post',
})

store042385e5c0a30da7b39cf9837e53bb94.definition = {
    methods: ["post"],
    url: '/health-examination',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/health-examination'
 */
store042385e5c0a30da7b39cf9837e53bb94.url = (options?: RouteQueryOptions) => {
    return store042385e5c0a30da7b39cf9837e53bb94.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/health-examination'
 */
store042385e5c0a30da7b39cf9837e53bb94.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/health-examination'
 */
    const store042385e5c0a30da7b39cf9837e53bb94Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store042385e5c0a30da7b39cf9837e53bb94.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/health-examination'
 */
        store042385e5c0a30da7b39cf9837e53bb94Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store042385e5c0a30da7b39cf9837e53bb94.url(options),
            method: 'post',
        })
    
    store042385e5c0a30da7b39cf9837e53bb94.form = store042385e5c0a30da7b39cf9837e53bb94Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/emergency-drill'
 */
const store74ef3d30aa23856a520620f2d6c85eb6 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'post',
})

store74ef3d30aa23856a520620f2d6c85eb6.definition = {
    methods: ["post"],
    url: '/emergency-drill',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/emergency-drill'
 */
store74ef3d30aa23856a520620f2d6c85eb6.url = (options?: RouteQueryOptions) => {
    return store74ef3d30aa23856a520620f2d6c85eb6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/emergency-drill'
 */
store74ef3d30aa23856a520620f2d6c85eb6.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/emergency-drill'
 */
    const store74ef3d30aa23856a520620f2d6c85eb6Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:48
 * @route '/emergency-drill'
 */
        store74ef3d30aa23856a520620f2d6c85eb6Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
            method: 'post',
        })
    
    store74ef3d30aa23856a520620f2d6c85eb6.form = store74ef3d30aa23856a520620f2d6c85eb6Form

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::store, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `store['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const store = {
    '/legal-requirement': stored8ea2e086cfa14e4e78889804979f7dd,
    '/ohs-incident': storea14e15f31332e2e111e1fe49e82ec5a6,
    '/ohs-risk-assessment': store343fec6a74a1af3eb2c29bf5687f12c1,
    '/ppe': store5f2454b16ae8e3c54f85f456090ed809,
    '/health-examination': store042385e5c0a30da7b39cf9837e53bb94,
    '/emergency-drill': store74ef3d30aa23856a520620f2d6c85eb6,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
const show34727aa48d9e1fb4032e82206c4ec85b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'get',
})

show34727aa48d9e1fb4032e82206c4ec85b.definition = {
    methods: ["get","head"],
    url: '/legal-requirement/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
show34727aa48d9e1fb4032e82206c4ec85b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return show34727aa48d9e1fb4032e82206c4ec85b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
show34727aa48d9e1fb4032e82206c4ec85b.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
show34727aa48d9e1fb4032e82206c4ec85b.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
    const show34727aa48d9e1fb4032e82206c4ec85bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
        show34727aa48d9e1fb4032e82206c4ec85bForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/legal-requirement/{id}'
 */
        show34727aa48d9e1fb4032e82206c4ec85bForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show34727aa48d9e1fb4032e82206c4ec85b.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show34727aa48d9e1fb4032e82206c4ec85b.form = show34727aa48d9e1fb4032e82206c4ec85bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
const show8addd3f9679ec893c6e3596623bfa742 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'get',
})

show8addd3f9679ec893c6e3596623bfa742.definition = {
    methods: ["get","head"],
    url: '/ohs-incident/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
show8addd3f9679ec893c6e3596623bfa742.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return show8addd3f9679ec893c6e3596623bfa742.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
show8addd3f9679ec893c6e3596623bfa742.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
show8addd3f9679ec893c6e3596623bfa742.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
    const show8addd3f9679ec893c6e3596623bfa742Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
        show8addd3f9679ec893c6e3596623bfa742Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-incident/{id}'
 */
        show8addd3f9679ec893c6e3596623bfa742Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show8addd3f9679ec893c6e3596623bfa742.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show8addd3f9679ec893c6e3596623bfa742.form = show8addd3f9679ec893c6e3596623bfa742Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
const showfc2c2f25b4ebc519e053c4e8f20308a5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'get',
})

showfc2c2f25b4ebc519e053c4e8f20308a5.definition = {
    methods: ["get","head"],
    url: '/ohs-risk-assessment/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
showfc2c2f25b4ebc519e053c4e8f20308a5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return showfc2c2f25b4ebc519e053c4e8f20308a5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
showfc2c2f25b4ebc519e053c4e8f20308a5.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
showfc2c2f25b4ebc519e053c4e8f20308a5.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
    const showfc2c2f25b4ebc519e053c4e8f20308a5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
        showfc2c2f25b4ebc519e053c4e8f20308a5Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ohs-risk-assessment/{id}'
 */
        showfc2c2f25b4ebc519e053c4e8f20308a5Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showfc2c2f25b4ebc519e053c4e8f20308a5.form = showfc2c2f25b4ebc519e053c4e8f20308a5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
const show287a75c9ae515cdb8da09bbfaff79ba0 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'get',
})

show287a75c9ae515cdb8da09bbfaff79ba0.definition = {
    methods: ["get","head"],
    url: '/ppe/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
show287a75c9ae515cdb8da09bbfaff79ba0.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return show287a75c9ae515cdb8da09bbfaff79ba0.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
show287a75c9ae515cdb8da09bbfaff79ba0.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
show287a75c9ae515cdb8da09bbfaff79ba0.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
    const show287a75c9ae515cdb8da09bbfaff79ba0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
        show287a75c9ae515cdb8da09bbfaff79ba0Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/ppe/{id}'
 */
        show287a75c9ae515cdb8da09bbfaff79ba0Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show287a75c9ae515cdb8da09bbfaff79ba0.form = show287a75c9ae515cdb8da09bbfaff79ba0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
const showfc2bc62ad9605385f450cc9c942fa7d8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'get',
})

showfc2bc62ad9605385f450cc9c942fa7d8.definition = {
    methods: ["get","head"],
    url: '/health-examination/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
showfc2bc62ad9605385f450cc9c942fa7d8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return showfc2bc62ad9605385f450cc9c942fa7d8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
showfc2bc62ad9605385f450cc9c942fa7d8.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
showfc2bc62ad9605385f450cc9c942fa7d8.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
    const showfc2bc62ad9605385f450cc9c942fa7d8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
        showfc2bc62ad9605385f450cc9c942fa7d8Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/health-examination/{id}'
 */
        showfc2bc62ad9605385f450cc9c942fa7d8Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showfc2bc62ad9605385f450cc9c942fa7d8.form = showfc2bc62ad9605385f450cc9c942fa7d8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
const show2217a90165f24cafad180273bfb2199a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'get',
})

show2217a90165f24cafad180273bfb2199a.definition = {
    methods: ["get","head"],
    url: '/emergency-drill/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
show2217a90165f24cafad180273bfb2199a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return show2217a90165f24cafad180273bfb2199a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
show2217a90165f24cafad180273bfb2199a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
show2217a90165f24cafad180273bfb2199a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
    const show2217a90165f24cafad180273bfb2199aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show2217a90165f24cafad180273bfb2199a.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
        show2217a90165f24cafad180273bfb2199aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show2217a90165f24cafad180273bfb2199a.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:66
 * @route '/emergency-drill/{id}'
 */
        show2217a90165f24cafad180273bfb2199aForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show2217a90165f24cafad180273bfb2199a.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show2217a90165f24cafad180273bfb2199a.form = show2217a90165f24cafad180273bfb2199aForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::show, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `show['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const show = {
    '/legal-requirement/{id}': show34727aa48d9e1fb4032e82206c4ec85b,
    '/ohs-incident/{id}': show8addd3f9679ec893c6e3596623bfa742,
    '/ohs-risk-assessment/{id}': showfc2c2f25b4ebc519e053c4e8f20308a5,
    '/ppe/{id}': show287a75c9ae515cdb8da09bbfaff79ba0,
    '/health-examination/{id}': showfc2bc62ad9605385f450cc9c942fa7d8,
    '/emergency-drill/{id}': show2217a90165f24cafad180273bfb2199a,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
const editf77e3c485786512a8248b5b306b8ae1a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
    method: 'get',
})

editf77e3c485786512a8248b5b306b8ae1a.definition = {
    methods: ["get","head"],
    url: '/legal-requirement/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
editf77e3c485786512a8248b5b306b8ae1a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return editf77e3c485786512a8248b5b306b8ae1a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
editf77e3c485786512a8248b5b306b8ae1a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
editf77e3c485786512a8248b5b306b8ae1a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
    const editf77e3c485786512a8248b5b306b8ae1aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
        editf77e3c485786512a8248b5b306b8ae1aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/legal-requirement/{id}/edit'
 */
        editf77e3c485786512a8248b5b306b8ae1aForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editf77e3c485786512a8248b5b306b8ae1a.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editf77e3c485786512a8248b5b306b8ae1a.form = editf77e3c485786512a8248b5b306b8ae1aForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
const edit9e1aad8170bd5ec9184e1481eca17a35 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
    method: 'get',
})

edit9e1aad8170bd5ec9184e1481eca17a35.definition = {
    methods: ["get","head"],
    url: '/ohs-incident/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
edit9e1aad8170bd5ec9184e1481eca17a35.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return edit9e1aad8170bd5ec9184e1481eca17a35.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
edit9e1aad8170bd5ec9184e1481eca17a35.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
edit9e1aad8170bd5ec9184e1481eca17a35.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
    const edit9e1aad8170bd5ec9184e1481eca17a35Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
        edit9e1aad8170bd5ec9184e1481eca17a35Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-incident/{id}/edit'
 */
        edit9e1aad8170bd5ec9184e1481eca17a35Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit9e1aad8170bd5ec9184e1481eca17a35.form = edit9e1aad8170bd5ec9184e1481eca17a35Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
const editbff55849c05ee10704153658de3f5b56 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editbff55849c05ee10704153658de3f5b56.url(args, options),
    method: 'get',
})

editbff55849c05ee10704153658de3f5b56.definition = {
    methods: ["get","head"],
    url: '/ohs-risk-assessment/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
editbff55849c05ee10704153658de3f5b56.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return editbff55849c05ee10704153658de3f5b56.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
editbff55849c05ee10704153658de3f5b56.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editbff55849c05ee10704153658de3f5b56.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
editbff55849c05ee10704153658de3f5b56.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editbff55849c05ee10704153658de3f5b56.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
    const editbff55849c05ee10704153658de3f5b56Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editbff55849c05ee10704153658de3f5b56.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
        editbff55849c05ee10704153658de3f5b56Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editbff55849c05ee10704153658de3f5b56.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ohs-risk-assessment/{id}/edit'
 */
        editbff55849c05ee10704153658de3f5b56Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editbff55849c05ee10704153658de3f5b56.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editbff55849c05ee10704153658de3f5b56.form = editbff55849c05ee10704153658de3f5b56Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
const edite7cd5928fbe68176afec522ff77ba49f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
    method: 'get',
})

edite7cd5928fbe68176afec522ff77ba49f.definition = {
    methods: ["get","head"],
    url: '/ppe/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
edite7cd5928fbe68176afec522ff77ba49f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return edite7cd5928fbe68176afec522ff77ba49f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
edite7cd5928fbe68176afec522ff77ba49f.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
edite7cd5928fbe68176afec522ff77ba49f.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
    const edite7cd5928fbe68176afec522ff77ba49fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
        edite7cd5928fbe68176afec522ff77ba49fForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/ppe/{id}/edit'
 */
        edite7cd5928fbe68176afec522ff77ba49fForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite7cd5928fbe68176afec522ff77ba49f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edite7cd5928fbe68176afec522ff77ba49f.form = edite7cd5928fbe68176afec522ff77ba49fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
const edit94ce2b6147f72246b4e9dbe1bf76e1e9 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
    method: 'get',
})

edit94ce2b6147f72246b4e9dbe1bf76e1e9.definition = {
    methods: ["get","head"],
    url: '/health-examination/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
edit94ce2b6147f72246b4e9dbe1bf76e1e9.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return edit94ce2b6147f72246b4e9dbe1bf76e1e9.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
edit94ce2b6147f72246b4e9dbe1bf76e1e9.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
edit94ce2b6147f72246b4e9dbe1bf76e1e9.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
    const edit94ce2b6147f72246b4e9dbe1bf76e1e9Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
        edit94ce2b6147f72246b4e9dbe1bf76e1e9Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/health-examination/{id}/edit'
 */
        edit94ce2b6147f72246b4e9dbe1bf76e1e9Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit94ce2b6147f72246b4e9dbe1bf76e1e9.form = edit94ce2b6147f72246b4e9dbe1bf76e1e9Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
const edite40b115bc1bd075000f9c376b2e22d5e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
    method: 'get',
})

edite40b115bc1bd075000f9c376b2e22d5e.definition = {
    methods: ["get","head"],
    url: '/emergency-drill/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
edite40b115bc1bd075000f9c376b2e22d5e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return edite40b115bc1bd075000f9c376b2e22d5e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
edite40b115bc1bd075000f9c376b2e22d5e.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
edite40b115bc1bd075000f9c376b2e22d5e.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
    const edite40b115bc1bd075000f9c376b2e22d5eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
        edite40b115bc1bd075000f9c376b2e22d5eForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:89
 * @route '/emergency-drill/{id}/edit'
 */
        edite40b115bc1bd075000f9c376b2e22d5eForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite40b115bc1bd075000f9c376b2e22d5e.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edite40b115bc1bd075000f9c376b2e22d5e.form = edite40b115bc1bd075000f9c376b2e22d5eForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::edit, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `edit['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const edit = {
    '/legal-requirement/{id}/edit': editf77e3c485786512a8248b5b306b8ae1a,
    '/ohs-incident/{id}/edit': edit9e1aad8170bd5ec9184e1481eca17a35,
    '/ohs-risk-assessment/{id}/edit': editbff55849c05ee10704153658de3f5b56,
    '/ppe/{id}/edit': edite7cd5928fbe68176afec522ff77ba49f,
    '/health-examination/{id}/edit': edit94ce2b6147f72246b4e9dbe1bf76e1e9,
    '/emergency-drill/{id}/edit': edite40b115bc1bd075000f9c376b2e22d5e,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/legal-requirement/{id}'
 */
const update34727aa48d9e1fb4032e82206c4ec85b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'put',
})

update34727aa48d9e1fb4032e82206c4ec85b.definition = {
    methods: ["put"],
    url: '/legal-requirement/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/legal-requirement/{id}'
 */
update34727aa48d9e1fb4032e82206c4ec85b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update34727aa48d9e1fb4032e82206c4ec85b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/legal-requirement/{id}'
 */
update34727aa48d9e1fb4032e82206c4ec85b.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/legal-requirement/{id}'
 */
    const update34727aa48d9e1fb4032e82206c4ec85bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update34727aa48d9e1fb4032e82206c4ec85b.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/legal-requirement/{id}'
 */
        update34727aa48d9e1fb4032e82206c4ec85bForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update34727aa48d9e1fb4032e82206c4ec85b.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update34727aa48d9e1fb4032e82206c4ec85b.form = update34727aa48d9e1fb4032e82206c4ec85bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-incident/{id}'
 */
const update8addd3f9679ec893c6e3596623bfa742 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'put',
})

update8addd3f9679ec893c6e3596623bfa742.definition = {
    methods: ["put"],
    url: '/ohs-incident/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-incident/{id}'
 */
update8addd3f9679ec893c6e3596623bfa742.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update8addd3f9679ec893c6e3596623bfa742.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-incident/{id}'
 */
update8addd3f9679ec893c6e3596623bfa742.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-incident/{id}'
 */
    const update8addd3f9679ec893c6e3596623bfa742Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update8addd3f9679ec893c6e3596623bfa742.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-incident/{id}'
 */
        update8addd3f9679ec893c6e3596623bfa742Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update8addd3f9679ec893c6e3596623bfa742.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update8addd3f9679ec893c6e3596623bfa742.form = update8addd3f9679ec893c6e3596623bfa742Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-risk-assessment/{id}'
 */
const updatefc2c2f25b4ebc519e053c4e8f20308a5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'put',
})

updatefc2c2f25b4ebc519e053c4e8f20308a5.definition = {
    methods: ["put"],
    url: '/ohs-risk-assessment/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-risk-assessment/{id}'
 */
updatefc2c2f25b4ebc519e053c4e8f20308a5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return updatefc2c2f25b4ebc519e053c4e8f20308a5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-risk-assessment/{id}'
 */
updatefc2c2f25b4ebc519e053c4e8f20308a5.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-risk-assessment/{id}'
 */
    const updatefc2c2f25b4ebc519e053c4e8f20308a5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updatefc2c2f25b4ebc519e053c4e8f20308a5.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ohs-risk-assessment/{id}'
 */
        updatefc2c2f25b4ebc519e053c4e8f20308a5Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updatefc2c2f25b4ebc519e053c4e8f20308a5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updatefc2c2f25b4ebc519e053c4e8f20308a5.form = updatefc2c2f25b4ebc519e053c4e8f20308a5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ppe/{id}'
 */
const update287a75c9ae515cdb8da09bbfaff79ba0 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'put',
})

update287a75c9ae515cdb8da09bbfaff79ba0.definition = {
    methods: ["put"],
    url: '/ppe/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ppe/{id}'
 */
update287a75c9ae515cdb8da09bbfaff79ba0.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update287a75c9ae515cdb8da09bbfaff79ba0.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ppe/{id}'
 */
update287a75c9ae515cdb8da09bbfaff79ba0.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ppe/{id}'
 */
    const update287a75c9ae515cdb8da09bbfaff79ba0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update287a75c9ae515cdb8da09bbfaff79ba0.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/ppe/{id}'
 */
        update287a75c9ae515cdb8da09bbfaff79ba0Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update287a75c9ae515cdb8da09bbfaff79ba0.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update287a75c9ae515cdb8da09bbfaff79ba0.form = update287a75c9ae515cdb8da09bbfaff79ba0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/health-examination/{id}'
 */
const updatefc2bc62ad9605385f450cc9c942fa7d8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'put',
})

updatefc2bc62ad9605385f450cc9c942fa7d8.definition = {
    methods: ["put"],
    url: '/health-examination/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/health-examination/{id}'
 */
updatefc2bc62ad9605385f450cc9c942fa7d8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return updatefc2bc62ad9605385f450cc9c942fa7d8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/health-examination/{id}'
 */
updatefc2bc62ad9605385f450cc9c942fa7d8.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/health-examination/{id}'
 */
    const updatefc2bc62ad9605385f450cc9c942fa7d8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updatefc2bc62ad9605385f450cc9c942fa7d8.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/health-examination/{id}'
 */
        updatefc2bc62ad9605385f450cc9c942fa7d8Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updatefc2bc62ad9605385f450cc9c942fa7d8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updatefc2bc62ad9605385f450cc9c942fa7d8.form = updatefc2bc62ad9605385f450cc9c942fa7d8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/emergency-drill/{id}'
 */
const update2217a90165f24cafad180273bfb2199a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'put',
})

update2217a90165f24cafad180273bfb2199a.definition = {
    methods: ["put"],
    url: '/emergency-drill/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/emergency-drill/{id}'
 */
update2217a90165f24cafad180273bfb2199a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return update2217a90165f24cafad180273bfb2199a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/emergency-drill/{id}'
 */
update2217a90165f24cafad180273bfb2199a.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/emergency-drill/{id}'
 */
    const update2217a90165f24cafad180273bfb2199aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update2217a90165f24cafad180273bfb2199a.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:96
 * @route '/emergency-drill/{id}'
 */
        update2217a90165f24cafad180273bfb2199aForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update2217a90165f24cafad180273bfb2199a.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update2217a90165f24cafad180273bfb2199a.form = update2217a90165f24cafad180273bfb2199aForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::update, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `update['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const update = {
    '/legal-requirement/{id}': update34727aa48d9e1fb4032e82206c4ec85b,
    '/ohs-incident/{id}': update8addd3f9679ec893c6e3596623bfa742,
    '/ohs-risk-assessment/{id}': updatefc2c2f25b4ebc519e053c4e8f20308a5,
    '/ppe/{id}': update287a75c9ae515cdb8da09bbfaff79ba0,
    '/health-examination/{id}': updatefc2bc62ad9605385f450cc9c942fa7d8,
    '/emergency-drill/{id}': update2217a90165f24cafad180273bfb2199a,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/legal-requirement/{id}'
 */
const destroy34727aa48d9e1fb4032e82206c4ec85b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'delete',
})

destroy34727aa48d9e1fb4032e82206c4ec85b.definition = {
    methods: ["delete"],
    url: '/legal-requirement/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/legal-requirement/{id}'
 */
destroy34727aa48d9e1fb4032e82206c4ec85b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy34727aa48d9e1fb4032e82206c4ec85b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/legal-requirement/{id}'
 */
destroy34727aa48d9e1fb4032e82206c4ec85b.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/legal-requirement/{id}'
 */
    const destroy34727aa48d9e1fb4032e82206c4ec85bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy34727aa48d9e1fb4032e82206c4ec85b.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/legal-requirement/{id}'
 */
        destroy34727aa48d9e1fb4032e82206c4ec85bForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy34727aa48d9e1fb4032e82206c4ec85b.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy34727aa48d9e1fb4032e82206c4ec85b.form = destroy34727aa48d9e1fb4032e82206c4ec85bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-incident/{id}'
 */
const destroy8addd3f9679ec893c6e3596623bfa742 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'delete',
})

destroy8addd3f9679ec893c6e3596623bfa742.definition = {
    methods: ["delete"],
    url: '/ohs-incident/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-incident/{id}'
 */
destroy8addd3f9679ec893c6e3596623bfa742.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy8addd3f9679ec893c6e3596623bfa742.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-incident/{id}'
 */
destroy8addd3f9679ec893c6e3596623bfa742.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-incident/{id}'
 */
    const destroy8addd3f9679ec893c6e3596623bfa742Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy8addd3f9679ec893c6e3596623bfa742.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-incident/{id}'
 */
        destroy8addd3f9679ec893c6e3596623bfa742Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy8addd3f9679ec893c6e3596623bfa742.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy8addd3f9679ec893c6e3596623bfa742.form = destroy8addd3f9679ec893c6e3596623bfa742Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-risk-assessment/{id}'
 */
const destroyfc2c2f25b4ebc519e053c4e8f20308a5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'delete',
})

destroyfc2c2f25b4ebc519e053c4e8f20308a5.definition = {
    methods: ["delete"],
    url: '/ohs-risk-assessment/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-risk-assessment/{id}'
 */
destroyfc2c2f25b4ebc519e053c4e8f20308a5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroyfc2c2f25b4ebc519e053c4e8f20308a5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-risk-assessment/{id}'
 */
destroyfc2c2f25b4ebc519e053c4e8f20308a5.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-risk-assessment/{id}'
 */
    const destroyfc2c2f25b4ebc519e053c4e8f20308a5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyfc2c2f25b4ebc519e053c4e8f20308a5.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ohs-risk-assessment/{id}'
 */
        destroyfc2c2f25b4ebc519e053c4e8f20308a5Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyfc2c2f25b4ebc519e053c4e8f20308a5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyfc2c2f25b4ebc519e053c4e8f20308a5.form = destroyfc2c2f25b4ebc519e053c4e8f20308a5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ppe/{id}'
 */
const destroy287a75c9ae515cdb8da09bbfaff79ba0 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'delete',
})

destroy287a75c9ae515cdb8da09bbfaff79ba0.definition = {
    methods: ["delete"],
    url: '/ppe/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ppe/{id}'
 */
destroy287a75c9ae515cdb8da09bbfaff79ba0.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy287a75c9ae515cdb8da09bbfaff79ba0.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ppe/{id}'
 */
destroy287a75c9ae515cdb8da09bbfaff79ba0.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ppe/{id}'
 */
    const destroy287a75c9ae515cdb8da09bbfaff79ba0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy287a75c9ae515cdb8da09bbfaff79ba0.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/ppe/{id}'
 */
        destroy287a75c9ae515cdb8da09bbfaff79ba0Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy287a75c9ae515cdb8da09bbfaff79ba0.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy287a75c9ae515cdb8da09bbfaff79ba0.form = destroy287a75c9ae515cdb8da09bbfaff79ba0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/health-examination/{id}'
 */
const destroyfc2bc62ad9605385f450cc9c942fa7d8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'delete',
})

destroyfc2bc62ad9605385f450cc9c942fa7d8.definition = {
    methods: ["delete"],
    url: '/health-examination/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/health-examination/{id}'
 */
destroyfc2bc62ad9605385f450cc9c942fa7d8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroyfc2bc62ad9605385f450cc9c942fa7d8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/health-examination/{id}'
 */
destroyfc2bc62ad9605385f450cc9c942fa7d8.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/health-examination/{id}'
 */
    const destroyfc2bc62ad9605385f450cc9c942fa7d8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyfc2bc62ad9605385f450cc9c942fa7d8.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/health-examination/{id}'
 */
        destroyfc2bc62ad9605385f450cc9c942fa7d8Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyfc2bc62ad9605385f450cc9c942fa7d8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyfc2bc62ad9605385f450cc9c942fa7d8.form = destroyfc2bc62ad9605385f450cc9c942fa7d8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/emergency-drill/{id}'
 */
const destroy2217a90165f24cafad180273bfb2199a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'delete',
})

destroy2217a90165f24cafad180273bfb2199a.definition = {
    methods: ["delete"],
    url: '/emergency-drill/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/emergency-drill/{id}'
 */
destroy2217a90165f24cafad180273bfb2199a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return destroy2217a90165f24cafad180273bfb2199a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/emergency-drill/{id}'
 */
destroy2217a90165f24cafad180273bfb2199a.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/emergency-drill/{id}'
 */
    const destroy2217a90165f24cafad180273bfb2199aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy2217a90165f24cafad180273bfb2199a.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:113
 * @route '/emergency-drill/{id}'
 */
        destroy2217a90165f24cafad180273bfb2199aForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy2217a90165f24cafad180273bfb2199a.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy2217a90165f24cafad180273bfb2199a.form = destroy2217a90165f24cafad180273bfb2199aForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::destroy, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `destroy['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const destroy = {
    '/legal-requirement/{id}': destroy34727aa48d9e1fb4032e82206c4ec85b,
    '/ohs-incident/{id}': destroy8addd3f9679ec893c6e3596623bfa742,
    '/ohs-risk-assessment/{id}': destroyfc2c2f25b4ebc519e053c4e8f20308a5,
    '/ppe/{id}': destroy287a75c9ae515cdb8da09bbfaff79ba0,
    '/health-examination/{id}': destroyfc2bc62ad9605385f450cc9c942fa7d8,
    '/emergency-drill/{id}': destroy2217a90165f24cafad180273bfb2199a,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/legal-requirement/{id}/capa'
 */
const raiseCapa12298dbe4330b76f45e2c57e55d1ce73 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
    method: 'post',
})

raiseCapa12298dbe4330b76f45e2c57e55d1ce73.definition = {
    methods: ["post"],
    url: '/legal-requirement/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/legal-requirement/{id}/capa'
 */
raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapa12298dbe4330b76f45e2c57e55d1ce73.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/legal-requirement/{id}/capa'
 */
raiseCapa12298dbe4330b76f45e2c57e55d1ce73.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/legal-requirement/{id}/capa'
 */
    const raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/legal-requirement/{id}/capa'
 */
        raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
            method: 'post',
        })
    
    raiseCapa12298dbe4330b76f45e2c57e55d1ce73.form = raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-incident/{id}/capa'
 */
const raiseCapa771b198b62ea899adedbfcb912bf0ce6 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
    method: 'post',
})

raiseCapa771b198b62ea899adedbfcb912bf0ce6.definition = {
    methods: ["post"],
    url: '/ohs-incident/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-incident/{id}/capa'
 */
raiseCapa771b198b62ea899adedbfcb912bf0ce6.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapa771b198b62ea899adedbfcb912bf0ce6.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-incident/{id}/capa'
 */
raiseCapa771b198b62ea899adedbfcb912bf0ce6.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-incident/{id}/capa'
 */
    const raiseCapa771b198b62ea899adedbfcb912bf0ce6Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-incident/{id}/capa'
 */
        raiseCapa771b198b62ea899adedbfcb912bf0ce6Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
            method: 'post',
        })
    
    raiseCapa771b198b62ea899adedbfcb912bf0ce6.form = raiseCapa771b198b62ea899adedbfcb912bf0ce6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-risk-assessment/{id}/capa'
 */
const raiseCapa2cb58077f3ad390f3998672ad1966c08 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
    method: 'post',
})

raiseCapa2cb58077f3ad390f3998672ad1966c08.definition = {
    methods: ["post"],
    url: '/ohs-risk-assessment/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-risk-assessment/{id}/capa'
 */
raiseCapa2cb58077f3ad390f3998672ad1966c08.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapa2cb58077f3ad390f3998672ad1966c08.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-risk-assessment/{id}/capa'
 */
raiseCapa2cb58077f3ad390f3998672ad1966c08.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-risk-assessment/{id}/capa'
 */
    const raiseCapa2cb58077f3ad390f3998672ad1966c08Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ohs-risk-assessment/{id}/capa'
 */
        raiseCapa2cb58077f3ad390f3998672ad1966c08Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
            method: 'post',
        })
    
    raiseCapa2cb58077f3ad390f3998672ad1966c08.form = raiseCapa2cb58077f3ad390f3998672ad1966c08Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ppe/{id}/capa'
 */
const raiseCapa683791cfaae98964dcf73e11df916c75 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
    method: 'post',
})

raiseCapa683791cfaae98964dcf73e11df916c75.definition = {
    methods: ["post"],
    url: '/ppe/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ppe/{id}/capa'
 */
raiseCapa683791cfaae98964dcf73e11df916c75.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapa683791cfaae98964dcf73e11df916c75.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ppe/{id}/capa'
 */
raiseCapa683791cfaae98964dcf73e11df916c75.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ppe/{id}/capa'
 */
    const raiseCapa683791cfaae98964dcf73e11df916c75Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/ppe/{id}/capa'
 */
        raiseCapa683791cfaae98964dcf73e11df916c75Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
            method: 'post',
        })
    
    raiseCapa683791cfaae98964dcf73e11df916c75.form = raiseCapa683791cfaae98964dcf73e11df916c75Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/health-examination/{id}/capa'
 */
const raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
    method: 'post',
})

raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.definition = {
    methods: ["post"],
    url: '/health-examination/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/health-examination/{id}/capa'
 */
raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/health-examination/{id}/capa'
 */
raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/health-examination/{id}/capa'
 */
    const raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/health-examination/{id}/capa'
 */
        raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
            method: 'post',
        })
    
    raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.form = raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/emergency-drill/{id}/capa'
 */
const raiseCapadc759d7d175fa7f880d90fa2a1e0321b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
    method: 'post',
})

raiseCapadc759d7d175fa7f880d90fa2a1e0321b.definition = {
    methods: ["post"],
    url: '/emergency-drill/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/emergency-drill/{id}/capa'
 */
raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { id: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                }

    return raiseCapadc759d7d175fa7f880d90fa2a1e0321b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/emergency-drill/{id}/capa'
 */
raiseCapadc759d7d175fa7f880d90fa2a1e0321b.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/emergency-drill/{id}/capa'
 */
    const raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:131
 * @route '/emergency-drill/{id}/capa'
 */
        raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
            method: 'post',
        })
    
    raiseCapadc759d7d175fa7f880d90fa2a1e0321b.form = raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::raiseCapa, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `raiseCapa['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const raiseCapa = {
    '/legal-requirement/{id}/capa': raiseCapa12298dbe4330b76f45e2c57e55d1ce73,
    '/ohs-incident/{id}/capa': raiseCapa771b198b62ea899adedbfcb912bf0ce6,
    '/ohs-risk-assessment/{id}/capa': raiseCapa2cb58077f3ad390f3998672ad1966c08,
    '/ppe/{id}/capa': raiseCapa683791cfaae98964dcf73e11df916c75,
    '/health-examination/{id}/capa': raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e,
    '/emergency-drill/{id}/capa': raiseCapadc759d7d175fa7f880d90fa2a1e0321b,
}

const RegisterController = { index, store, show, edit, update, destroy, raiseCapa }

export default RegisterController