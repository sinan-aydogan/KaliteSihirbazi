import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.url = (options?: RouteQueryOptions) => {
    return indexd8ea2e086cfa14e4e78889804979f7dd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/legal-requirement'
 */
indexd8ea2e086cfa14e4e78889804979f7dd.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/legal-requirement'
 */
    const indexd8ea2e086cfa14e4e78889804979f7ddForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/legal-requirement'
 */
        indexd8ea2e086cfa14e4e78889804979f7ddForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd8ea2e086cfa14e4e78889804979f7dd.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.url = (options?: RouteQueryOptions) => {
    return indexa14e15f31332e2e111e1fe49e82ec5a6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-incident'
 */
indexa14e15f31332e2e111e1fe49e82ec5a6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-incident'
 */
    const indexa14e15f31332e2e111e1fe49e82ec5a6Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-incident'
 */
        indexa14e15f31332e2e111e1fe49e82ec5a6Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexa14e15f31332e2e111e1fe49e82ec5a6.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.url = (options?: RouteQueryOptions) => {
    return index343fec6a74a1af3eb2c29bf5687f12c1.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-risk-assessment'
 */
index343fec6a74a1af3eb2c29bf5687f12c1.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-risk-assessment'
 */
    const index343fec6a74a1af3eb2c29bf5687f12c1Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ohs-risk-assessment'
 */
        index343fec6a74a1af3eb2c29bf5687f12c1Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index343fec6a74a1af3eb2c29bf5687f12c1.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.url = (options?: RouteQueryOptions) => {
    return index5f2454b16ae8e3c54f85f456090ed809.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ppe'
 */
index5f2454b16ae8e3c54f85f456090ed809.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ppe'
 */
    const index5f2454b16ae8e3c54f85f456090ed809Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index5f2454b16ae8e3c54f85f456090ed809.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/ppe'
 */
        index5f2454b16ae8e3c54f85f456090ed809Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index5f2454b16ae8e3c54f85f456090ed809.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.url = (options?: RouteQueryOptions) => {
    return index042385e5c0a30da7b39cf9837e53bb94.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/health-examination'
 */
index042385e5c0a30da7b39cf9837e53bb94.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/health-examination'
 */
    const index042385e5c0a30da7b39cf9837e53bb94Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index042385e5c0a30da7b39cf9837e53bb94.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/health-examination'
 */
        index042385e5c0a30da7b39cf9837e53bb94Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index042385e5c0a30da7b39cf9837e53bb94.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.url = (options?: RouteQueryOptions) => {
    return index74ef3d30aa23856a520620f2d6c85eb6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/emergency-drill'
 */
index74ef3d30aa23856a520620f2d6c85eb6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/emergency-drill'
 */
    const index74ef3d30aa23856a520620f2d6c85eb6Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/emergency-drill'
 */
        index74ef3d30aa23856a520620f2d6c85eb6Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index74ef3d30aa23856a520620f2d6c85eb6.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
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
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
const indexc3c47dc3cba01e02b072b0390fc61199 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexc3c47dc3cba01e02b072b0390fc61199.url(options),
    method: 'get',
})

indexc3c47dc3cba01e02b072b0390fc61199.definition = {
    methods: ["get","head"],
    url: '/environmental-aspect',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
indexc3c47dc3cba01e02b072b0390fc61199.url = (options?: RouteQueryOptions) => {
    return indexc3c47dc3cba01e02b072b0390fc61199.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
indexc3c47dc3cba01e02b072b0390fc61199.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexc3c47dc3cba01e02b072b0390fc61199.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
indexc3c47dc3cba01e02b072b0390fc61199.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexc3c47dc3cba01e02b072b0390fc61199.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
    const indexc3c47dc3cba01e02b072b0390fc61199Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexc3c47dc3cba01e02b072b0390fc61199.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
        indexc3c47dc3cba01e02b072b0390fc61199Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexc3c47dc3cba01e02b072b0390fc61199.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/environmental-aspect'
 */
        indexc3c47dc3cba01e02b072b0390fc61199Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexc3c47dc3cba01e02b072b0390fc61199.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexc3c47dc3cba01e02b072b0390fc61199.form = indexc3c47dc3cba01e02b072b0390fc61199Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
const index0bfba822f9197f137d3ece59584bfd35 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index0bfba822f9197f137d3ece59584bfd35.url(options),
    method: 'get',
})

index0bfba822f9197f137d3ece59584bfd35.definition = {
    methods: ["get","head"],
    url: '/waste',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
index0bfba822f9197f137d3ece59584bfd35.url = (options?: RouteQueryOptions) => {
    return index0bfba822f9197f137d3ece59584bfd35.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
index0bfba822f9197f137d3ece59584bfd35.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index0bfba822f9197f137d3ece59584bfd35.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
index0bfba822f9197f137d3ece59584bfd35.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index0bfba822f9197f137d3ece59584bfd35.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
    const index0bfba822f9197f137d3ece59584bfd35Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index0bfba822f9197f137d3ece59584bfd35.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
        index0bfba822f9197f137d3ece59584bfd35Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index0bfba822f9197f137d3ece59584bfd35.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/waste'
 */
        index0bfba822f9197f137d3ece59584bfd35Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index0bfba822f9197f137d3ece59584bfd35.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index0bfba822f9197f137d3ece59584bfd35.form = index0bfba822f9197f137d3ece59584bfd35Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
const indexd446dd1fea868e82c3b488effcc9342d = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd446dd1fea868e82c3b488effcc9342d.url(options),
    method: 'get',
})

indexd446dd1fea868e82c3b488effcc9342d.definition = {
    methods: ["get","head"],
    url: '/consumption',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
indexd446dd1fea868e82c3b488effcc9342d.url = (options?: RouteQueryOptions) => {
    return indexd446dd1fea868e82c3b488effcc9342d.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
indexd446dd1fea868e82c3b488effcc9342d.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd446dd1fea868e82c3b488effcc9342d.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
indexd446dd1fea868e82c3b488effcc9342d.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexd446dd1fea868e82c3b488effcc9342d.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
    const indexd446dd1fea868e82c3b488effcc9342dForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexd446dd1fea868e82c3b488effcc9342d.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
        indexd446dd1fea868e82c3b488effcc9342dForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd446dd1fea868e82c3b488effcc9342d.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/consumption'
 */
        indexd446dd1fea868e82c3b488effcc9342dForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd446dd1fea868e82c3b488effcc9342d.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexd446dd1fea868e82c3b488effcc9342d.form = indexd446dd1fea868e82c3b488effcc9342dForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
const index6ee0a66c1fd0b7f6be6a6765a13a8607 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
    method: 'get',
})

index6ee0a66c1fd0b7f6be6a6765a13a8607.definition = {
    methods: ["get","head"],
    url: '/knowledge',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
index6ee0a66c1fd0b7f6be6a6765a13a8607.url = (options?: RouteQueryOptions) => {
    return index6ee0a66c1fd0b7f6be6a6765a13a8607.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
index6ee0a66c1fd0b7f6be6a6765a13a8607.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
index6ee0a66c1fd0b7f6be6a6765a13a8607.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
    const index6ee0a66c1fd0b7f6be6a6765a13a8607Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
        index6ee0a66c1fd0b7f6be6a6765a13a8607Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/knowledge'
 */
        index6ee0a66c1fd0b7f6be6a6765a13a8607Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index6ee0a66c1fd0b7f6be6a6765a13a8607.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index6ee0a66c1fd0b7f6be6a6765a13a8607.form = index6ee0a66c1fd0b7f6be6a6765a13a8607Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
const index2ce6bfb304abbb577d242b306af5776e = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index2ce6bfb304abbb577d242b306af5776e.url(options),
    method: 'get',
})

index2ce6bfb304abbb577d242b306af5776e.definition = {
    methods: ["get","head"],
    url: '/change-request',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
index2ce6bfb304abbb577d242b306af5776e.url = (options?: RouteQueryOptions) => {
    return index2ce6bfb304abbb577d242b306af5776e.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
index2ce6bfb304abbb577d242b306af5776e.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index2ce6bfb304abbb577d242b306af5776e.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
index2ce6bfb304abbb577d242b306af5776e.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index2ce6bfb304abbb577d242b306af5776e.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
    const index2ce6bfb304abbb577d242b306af5776eForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index2ce6bfb304abbb577d242b306af5776e.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
        index2ce6bfb304abbb577d242b306af5776eForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index2ce6bfb304abbb577d242b306af5776e.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/change-request'
 */
        index2ce6bfb304abbb577d242b306af5776eForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index2ce6bfb304abbb577d242b306af5776e.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index2ce6bfb304abbb577d242b306af5776e.form = index2ce6bfb304abbb577d242b306af5776eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
const index38a44290bd44843141a2a13388177439 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index38a44290bd44843141a2a13388177439.url(options),
    method: 'get',
})

index38a44290bd44843141a2a13388177439.definition = {
    methods: ["get","head"],
    url: '/context-issue',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index38a44290bd44843141a2a13388177439.url = (options?: RouteQueryOptions) => {
    return index38a44290bd44843141a2a13388177439.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index38a44290bd44843141a2a13388177439.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index38a44290bd44843141a2a13388177439.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
index38a44290bd44843141a2a13388177439.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index38a44290bd44843141a2a13388177439.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
    const index38a44290bd44843141a2a13388177439Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index38a44290bd44843141a2a13388177439.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
        index38a44290bd44843141a2a13388177439Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index38a44290bd44843141a2a13388177439.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/context-issue'
 */
        index38a44290bd44843141a2a13388177439Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index38a44290bd44843141a2a13388177439.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index38a44290bd44843141a2a13388177439.form = index38a44290bd44843141a2a13388177439Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
const index8046c7eb2573408b5b23b51920956d26 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8046c7eb2573408b5b23b51920956d26.url(options),
    method: 'get',
})

index8046c7eb2573408b5b23b51920956d26.definition = {
    methods: ["get","head"],
    url: '/interested-party',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
index8046c7eb2573408b5b23b51920956d26.url = (options?: RouteQueryOptions) => {
    return index8046c7eb2573408b5b23b51920956d26.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
index8046c7eb2573408b5b23b51920956d26.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8046c7eb2573408b5b23b51920956d26.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
index8046c7eb2573408b5b23b51920956d26.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index8046c7eb2573408b5b23b51920956d26.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
    const index8046c7eb2573408b5b23b51920956d26Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index8046c7eb2573408b5b23b51920956d26.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
        index8046c7eb2573408b5b23b51920956d26Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index8046c7eb2573408b5b23b51920956d26.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/interested-party'
 */
        index8046c7eb2573408b5b23b51920956d26Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index8046c7eb2573408b5b23b51920956d26.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index8046c7eb2573408b5b23b51920956d26.form = index8046c7eb2573408b5b23b51920956d26Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
const index8ee05578d379a893ea5fb10445367080 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8ee05578d379a893ea5fb10445367080.url(options),
    method: 'get',
})

index8ee05578d379a893ea5fb10445367080.definition = {
    methods: ["get","head"],
    url: '/process',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
index8ee05578d379a893ea5fb10445367080.url = (options?: RouteQueryOptions) => {
    return index8ee05578d379a893ea5fb10445367080.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
index8ee05578d379a893ea5fb10445367080.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index8ee05578d379a893ea5fb10445367080.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
index8ee05578d379a893ea5fb10445367080.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index8ee05578d379a893ea5fb10445367080.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
    const index8ee05578d379a893ea5fb10445367080Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index8ee05578d379a893ea5fb10445367080.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
        index8ee05578d379a893ea5fb10445367080Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index8ee05578d379a893ea5fb10445367080.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/process'
 */
        index8ee05578d379a893ea5fb10445367080Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index8ee05578d379a893ea5fb10445367080.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index8ee05578d379a893ea5fb10445367080.form = index8ee05578d379a893ea5fb10445367080Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
const index744b80ff7a224584a3e4dc1e03598f84 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index744b80ff7a224584a3e4dc1e03598f84.url(options),
    method: 'get',
})

index744b80ff7a224584a3e4dc1e03598f84.definition = {
    methods: ["get","head"],
    url: '/maintenance-plan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
index744b80ff7a224584a3e4dc1e03598f84.url = (options?: RouteQueryOptions) => {
    return index744b80ff7a224584a3e4dc1e03598f84.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
index744b80ff7a224584a3e4dc1e03598f84.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index744b80ff7a224584a3e4dc1e03598f84.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
index744b80ff7a224584a3e4dc1e03598f84.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index744b80ff7a224584a3e4dc1e03598f84.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
    const index744b80ff7a224584a3e4dc1e03598f84Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index744b80ff7a224584a3e4dc1e03598f84.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
        index744b80ff7a224584a3e4dc1e03598f84Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index744b80ff7a224584a3e4dc1e03598f84.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-plan'
 */
        index744b80ff7a224584a3e4dc1e03598f84Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index744b80ff7a224584a3e4dc1e03598f84.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index744b80ff7a224584a3e4dc1e03598f84.form = index744b80ff7a224584a3e4dc1e03598f84Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
const index830bc33da63c7627cc654e70da90c043 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index830bc33da63c7627cc654e70da90c043.url(options),
    method: 'get',
})

index830bc33da63c7627cc654e70da90c043.definition = {
    methods: ["get","head"],
    url: '/maintenance-record',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
index830bc33da63c7627cc654e70da90c043.url = (options?: RouteQueryOptions) => {
    return index830bc33da63c7627cc654e70da90c043.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
index830bc33da63c7627cc654e70da90c043.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index830bc33da63c7627cc654e70da90c043.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
index830bc33da63c7627cc654e70da90c043.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index830bc33da63c7627cc654e70da90c043.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
    const index830bc33da63c7627cc654e70da90c043Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index830bc33da63c7627cc654e70da90c043.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
        index830bc33da63c7627cc654e70da90c043Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index830bc33da63c7627cc654e70da90c043.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/maintenance-record'
 */
        index830bc33da63c7627cc654e70da90c043Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index830bc33da63c7627cc654e70da90c043.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index830bc33da63c7627cc654e70da90c043.form = index830bc33da63c7627cc654e70da90c043Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
const index7522f226ac83f63f398245c5dc3e64b0 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index7522f226ac83f63f398245c5dc3e64b0.url(options),
    method: 'get',
})

index7522f226ac83f63f398245c5dc3e64b0.definition = {
    methods: ["get","head"],
    url: '/spare-part',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
index7522f226ac83f63f398245c5dc3e64b0.url = (options?: RouteQueryOptions) => {
    return index7522f226ac83f63f398245c5dc3e64b0.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
index7522f226ac83f63f398245c5dc3e64b0.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index7522f226ac83f63f398245c5dc3e64b0.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
index7522f226ac83f63f398245c5dc3e64b0.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index7522f226ac83f63f398245c5dc3e64b0.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
    const index7522f226ac83f63f398245c5dc3e64b0Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index7522f226ac83f63f398245c5dc3e64b0.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
        index7522f226ac83f63f398245c5dc3e64b0Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index7522f226ac83f63f398245c5dc3e64b0.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/spare-part'
 */
        index7522f226ac83f63f398245c5dc3e64b0Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index7522f226ac83f63f398245c5dc3e64b0.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index7522f226ac83f63f398245c5dc3e64b0.form = index7522f226ac83f63f398245c5dc3e64b0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
const index38f753b49404ae274d07155de6b79227 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index38f753b49404ae274d07155de6b79227.url(options),
    method: 'get',
})

index38f753b49404ae274d07155de6b79227.definition = {
    methods: ["get","head"],
    url: '/fmea',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
index38f753b49404ae274d07155de6b79227.url = (options?: RouteQueryOptions) => {
    return index38f753b49404ae274d07155de6b79227.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
index38f753b49404ae274d07155de6b79227.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index38f753b49404ae274d07155de6b79227.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
index38f753b49404ae274d07155de6b79227.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index38f753b49404ae274d07155de6b79227.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
    const index38f753b49404ae274d07155de6b79227Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index38f753b49404ae274d07155de6b79227.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
        index38f753b49404ae274d07155de6b79227Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index38f753b49404ae274d07155de6b79227.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea'
 */
        index38f753b49404ae274d07155de6b79227Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index38f753b49404ae274d07155de6b79227.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index38f753b49404ae274d07155de6b79227.form = index38f753b49404ae274d07155de6b79227Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
const indexded1b7801d5abbaf89e9319ecf31443c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexded1b7801d5abbaf89e9319ecf31443c.url(options),
    method: 'get',
})

indexded1b7801d5abbaf89e9319ecf31443c.definition = {
    methods: ["get","head"],
    url: '/fmea-item',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
indexded1b7801d5abbaf89e9319ecf31443c.url = (options?: RouteQueryOptions) => {
    return indexded1b7801d5abbaf89e9319ecf31443c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
indexded1b7801d5abbaf89e9319ecf31443c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexded1b7801d5abbaf89e9319ecf31443c.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
indexded1b7801d5abbaf89e9319ecf31443c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexded1b7801d5abbaf89e9319ecf31443c.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
    const indexded1b7801d5abbaf89e9319ecf31443cForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexded1b7801d5abbaf89e9319ecf31443c.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
        indexded1b7801d5abbaf89e9319ecf31443cForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexded1b7801d5abbaf89e9319ecf31443c.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/fmea-item'
 */
        indexded1b7801d5abbaf89e9319ecf31443cForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexded1b7801d5abbaf89e9319ecf31443c.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexded1b7801d5abbaf89e9319ecf31443c.form = indexded1b7801d5abbaf89e9319ecf31443cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
const indexa83145dddb5e4881b82e307353955ff6 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa83145dddb5e4881b82e307353955ff6.url(options),
    method: 'get',
})

indexa83145dddb5e4881b82e307353955ff6.definition = {
    methods: ["get","head"],
    url: '/customer-survey',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
indexa83145dddb5e4881b82e307353955ff6.url = (options?: RouteQueryOptions) => {
    return indexa83145dddb5e4881b82e307353955ff6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
indexa83145dddb5e4881b82e307353955ff6.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexa83145dddb5e4881b82e307353955ff6.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
indexa83145dddb5e4881b82e307353955ff6.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexa83145dddb5e4881b82e307353955ff6.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
    const indexa83145dddb5e4881b82e307353955ff6Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexa83145dddb5e4881b82e307353955ff6.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
        indexa83145dddb5e4881b82e307353955ff6Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexa83145dddb5e4881b82e307353955ff6.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/customer-survey'
 */
        indexa83145dddb5e4881b82e307353955ff6Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexa83145dddb5e4881b82e307353955ff6.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexa83145dddb5e4881b82e307353955ff6.form = indexa83145dddb5e4881b82e307353955ff6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
const indexd46a6f9d961f2964520d5fee70f1977b = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd46a6f9d961f2964520d5fee70f1977b.url(options),
    method: 'get',
})

indexd46a6f9d961f2964520d5fee70f1977b.definition = {
    methods: ["get","head"],
    url: '/msa-study',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
indexd46a6f9d961f2964520d5fee70f1977b.url = (options?: RouteQueryOptions) => {
    return indexd46a6f9d961f2964520d5fee70f1977b.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
indexd46a6f9d961f2964520d5fee70f1977b.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexd46a6f9d961f2964520d5fee70f1977b.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
indexd46a6f9d961f2964520d5fee70f1977b.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexd46a6f9d961f2964520d5fee70f1977b.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
    const indexd46a6f9d961f2964520d5fee70f1977bForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexd46a6f9d961f2964520d5fee70f1977b.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
        indexd46a6f9d961f2964520d5fee70f1977bForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd46a6f9d961f2964520d5fee70f1977b.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/msa-study'
 */
        indexd46a6f9d961f2964520d5fee70f1977bForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexd46a6f9d961f2964520d5fee70f1977b.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexd46a6f9d961f2964520d5fee70f1977b.form = indexd46a6f9d961f2964520d5fee70f1977bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
const indexbd504764a74c15cd73d6c9a75f4e5917 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexbd504764a74c15cd73d6c9a75f4e5917.url(options),
    method: 'get',
})

indexbd504764a74c15cd73d6c9a75f4e5917.definition = {
    methods: ["get","head"],
    url: '/production-lot',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
indexbd504764a74c15cd73d6c9a75f4e5917.url = (options?: RouteQueryOptions) => {
    return indexbd504764a74c15cd73d6c9a75f4e5917.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
indexbd504764a74c15cd73d6c9a75f4e5917.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexbd504764a74c15cd73d6c9a75f4e5917.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
indexbd504764a74c15cd73d6c9a75f4e5917.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexbd504764a74c15cd73d6c9a75f4e5917.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
    const indexbd504764a74c15cd73d6c9a75f4e5917Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexbd504764a74c15cd73d6c9a75f4e5917.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
        indexbd504764a74c15cd73d6c9a75f4e5917Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexbd504764a74c15cd73d6c9a75f4e5917.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::index
 * @see app/Http/Controllers/Register/RegisterController.php:33
 * @route '/production-lot'
 */
        indexbd504764a74c15cd73d6c9a75f4e5917Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexbd504764a74c15cd73d6c9a75f4e5917.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexbd504764a74c15cd73d6c9a75f4e5917.form = indexbd504764a74c15cd73d6c9a75f4e5917Form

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
    '/environmental-aspect': indexc3c47dc3cba01e02b072b0390fc61199,
    '/waste': index0bfba822f9197f137d3ece59584bfd35,
    '/consumption': indexd446dd1fea868e82c3b488effcc9342d,
    '/knowledge': index6ee0a66c1fd0b7f6be6a6765a13a8607,
    '/change-request': index2ce6bfb304abbb577d242b306af5776e,
    '/context-issue': index38a44290bd44843141a2a13388177439,
    '/interested-party': index8046c7eb2573408b5b23b51920956d26,
    '/process': index8ee05578d379a893ea5fb10445367080,
    '/maintenance-plan': index744b80ff7a224584a3e4dc1e03598f84,
    '/maintenance-record': index830bc33da63c7627cc654e70da90c043,
    '/spare-part': index7522f226ac83f63f398245c5dc3e64b0,
    '/fmea': index38f753b49404ae274d07155de6b79227,
    '/fmea-item': indexded1b7801d5abbaf89e9319ecf31443c,
    '/customer-survey': indexa83145dddb5e4881b82e307353955ff6,
    '/msa-study': indexd46a6f9d961f2964520d5fee70f1977b,
    '/production-lot': indexbd504764a74c15cd73d6c9a75f4e5917,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/legal-requirement'
 */
stored8ea2e086cfa14e4e78889804979f7dd.url = (options?: RouteQueryOptions) => {
    return stored8ea2e086cfa14e4e78889804979f7dd.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/legal-requirement'
 */
stored8ea2e086cfa14e4e78889804979f7dd.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/legal-requirement'
 */
    const stored8ea2e086cfa14e4e78889804979f7ddForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/legal-requirement'
 */
        stored8ea2e086cfa14e4e78889804979f7ddForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stored8ea2e086cfa14e4e78889804979f7dd.url(options),
            method: 'post',
        })
    
    stored8ea2e086cfa14e4e78889804979f7dd.form = stored8ea2e086cfa14e4e78889804979f7ddForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-incident'
 */
storea14e15f31332e2e111e1fe49e82ec5a6.url = (options?: RouteQueryOptions) => {
    return storea14e15f31332e2e111e1fe49e82ec5a6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-incident'
 */
storea14e15f31332e2e111e1fe49e82ec5a6.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-incident'
 */
    const storea14e15f31332e2e111e1fe49e82ec5a6Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-incident'
 */
        storea14e15f31332e2e111e1fe49e82ec5a6Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storea14e15f31332e2e111e1fe49e82ec5a6.url(options),
            method: 'post',
        })
    
    storea14e15f31332e2e111e1fe49e82ec5a6.form = storea14e15f31332e2e111e1fe49e82ec5a6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-risk-assessment'
 */
store343fec6a74a1af3eb2c29bf5687f12c1.url = (options?: RouteQueryOptions) => {
    return store343fec6a74a1af3eb2c29bf5687f12c1.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-risk-assessment'
 */
store343fec6a74a1af3eb2c29bf5687f12c1.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-risk-assessment'
 */
    const store343fec6a74a1af3eb2c29bf5687f12c1Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ohs-risk-assessment'
 */
        store343fec6a74a1af3eb2c29bf5687f12c1Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store343fec6a74a1af3eb2c29bf5687f12c1.url(options),
            method: 'post',
        })
    
    store343fec6a74a1af3eb2c29bf5687f12c1.form = store343fec6a74a1af3eb2c29bf5687f12c1Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ppe'
 */
store5f2454b16ae8e3c54f85f456090ed809.url = (options?: RouteQueryOptions) => {
    return store5f2454b16ae8e3c54f85f456090ed809.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ppe'
 */
store5f2454b16ae8e3c54f85f456090ed809.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store5f2454b16ae8e3c54f85f456090ed809.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ppe'
 */
    const store5f2454b16ae8e3c54f85f456090ed809Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store5f2454b16ae8e3c54f85f456090ed809.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/ppe'
 */
        store5f2454b16ae8e3c54f85f456090ed809Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store5f2454b16ae8e3c54f85f456090ed809.url(options),
            method: 'post',
        })
    
    store5f2454b16ae8e3c54f85f456090ed809.form = store5f2454b16ae8e3c54f85f456090ed809Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/health-examination'
 */
store042385e5c0a30da7b39cf9837e53bb94.url = (options?: RouteQueryOptions) => {
    return store042385e5c0a30da7b39cf9837e53bb94.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/health-examination'
 */
store042385e5c0a30da7b39cf9837e53bb94.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store042385e5c0a30da7b39cf9837e53bb94.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/health-examination'
 */
    const store042385e5c0a30da7b39cf9837e53bb94Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store042385e5c0a30da7b39cf9837e53bb94.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/health-examination'
 */
        store042385e5c0a30da7b39cf9837e53bb94Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store042385e5c0a30da7b39cf9837e53bb94.url(options),
            method: 'post',
        })
    
    store042385e5c0a30da7b39cf9837e53bb94.form = store042385e5c0a30da7b39cf9837e53bb94Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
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
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/emergency-drill'
 */
store74ef3d30aa23856a520620f2d6c85eb6.url = (options?: RouteQueryOptions) => {
    return store74ef3d30aa23856a520620f2d6c85eb6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/emergency-drill'
 */
store74ef3d30aa23856a520620f2d6c85eb6.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/emergency-drill'
 */
    const store74ef3d30aa23856a520620f2d6c85eb6Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/emergency-drill'
 */
        store74ef3d30aa23856a520620f2d6c85eb6Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store74ef3d30aa23856a520620f2d6c85eb6.url(options),
            method: 'post',
        })
    
    store74ef3d30aa23856a520620f2d6c85eb6.form = store74ef3d30aa23856a520620f2d6c85eb6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/environmental-aspect'
 */
const storec3c47dc3cba01e02b072b0390fc61199 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storec3c47dc3cba01e02b072b0390fc61199.url(options),
    method: 'post',
})

storec3c47dc3cba01e02b072b0390fc61199.definition = {
    methods: ["post"],
    url: '/environmental-aspect',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/environmental-aspect'
 */
storec3c47dc3cba01e02b072b0390fc61199.url = (options?: RouteQueryOptions) => {
    return storec3c47dc3cba01e02b072b0390fc61199.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/environmental-aspect'
 */
storec3c47dc3cba01e02b072b0390fc61199.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storec3c47dc3cba01e02b072b0390fc61199.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/environmental-aspect'
 */
    const storec3c47dc3cba01e02b072b0390fc61199Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storec3c47dc3cba01e02b072b0390fc61199.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/environmental-aspect'
 */
        storec3c47dc3cba01e02b072b0390fc61199Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storec3c47dc3cba01e02b072b0390fc61199.url(options),
            method: 'post',
        })
    
    storec3c47dc3cba01e02b072b0390fc61199.form = storec3c47dc3cba01e02b072b0390fc61199Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/waste'
 */
const store0bfba822f9197f137d3ece59584bfd35 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store0bfba822f9197f137d3ece59584bfd35.url(options),
    method: 'post',
})

store0bfba822f9197f137d3ece59584bfd35.definition = {
    methods: ["post"],
    url: '/waste',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/waste'
 */
store0bfba822f9197f137d3ece59584bfd35.url = (options?: RouteQueryOptions) => {
    return store0bfba822f9197f137d3ece59584bfd35.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/waste'
 */
store0bfba822f9197f137d3ece59584bfd35.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store0bfba822f9197f137d3ece59584bfd35.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/waste'
 */
    const store0bfba822f9197f137d3ece59584bfd35Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store0bfba822f9197f137d3ece59584bfd35.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/waste'
 */
        store0bfba822f9197f137d3ece59584bfd35Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store0bfba822f9197f137d3ece59584bfd35.url(options),
            method: 'post',
        })
    
    store0bfba822f9197f137d3ece59584bfd35.form = store0bfba822f9197f137d3ece59584bfd35Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/consumption'
 */
const stored446dd1fea868e82c3b488effcc9342d = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored446dd1fea868e82c3b488effcc9342d.url(options),
    method: 'post',
})

stored446dd1fea868e82c3b488effcc9342d.definition = {
    methods: ["post"],
    url: '/consumption',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/consumption'
 */
stored446dd1fea868e82c3b488effcc9342d.url = (options?: RouteQueryOptions) => {
    return stored446dd1fea868e82c3b488effcc9342d.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/consumption'
 */
stored446dd1fea868e82c3b488effcc9342d.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored446dd1fea868e82c3b488effcc9342d.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/consumption'
 */
    const stored446dd1fea868e82c3b488effcc9342dForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stored446dd1fea868e82c3b488effcc9342d.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/consumption'
 */
        stored446dd1fea868e82c3b488effcc9342dForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stored446dd1fea868e82c3b488effcc9342d.url(options),
            method: 'post',
        })
    
    stored446dd1fea868e82c3b488effcc9342d.form = stored446dd1fea868e82c3b488effcc9342dForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/knowledge'
 */
const store6ee0a66c1fd0b7f6be6a6765a13a8607 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
    method: 'post',
})

store6ee0a66c1fd0b7f6be6a6765a13a8607.definition = {
    methods: ["post"],
    url: '/knowledge',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/knowledge'
 */
store6ee0a66c1fd0b7f6be6a6765a13a8607.url = (options?: RouteQueryOptions) => {
    return store6ee0a66c1fd0b7f6be6a6765a13a8607.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/knowledge'
 */
store6ee0a66c1fd0b7f6be6a6765a13a8607.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/knowledge'
 */
    const store6ee0a66c1fd0b7f6be6a6765a13a8607Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/knowledge'
 */
        store6ee0a66c1fd0b7f6be6a6765a13a8607Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store6ee0a66c1fd0b7f6be6a6765a13a8607.url(options),
            method: 'post',
        })
    
    store6ee0a66c1fd0b7f6be6a6765a13a8607.form = store6ee0a66c1fd0b7f6be6a6765a13a8607Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/change-request'
 */
const store2ce6bfb304abbb577d242b306af5776e = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store2ce6bfb304abbb577d242b306af5776e.url(options),
    method: 'post',
})

store2ce6bfb304abbb577d242b306af5776e.definition = {
    methods: ["post"],
    url: '/change-request',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/change-request'
 */
store2ce6bfb304abbb577d242b306af5776e.url = (options?: RouteQueryOptions) => {
    return store2ce6bfb304abbb577d242b306af5776e.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/change-request'
 */
store2ce6bfb304abbb577d242b306af5776e.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store2ce6bfb304abbb577d242b306af5776e.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/change-request'
 */
    const store2ce6bfb304abbb577d242b306af5776eForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store2ce6bfb304abbb577d242b306af5776e.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/change-request'
 */
        store2ce6bfb304abbb577d242b306af5776eForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store2ce6bfb304abbb577d242b306af5776e.url(options),
            method: 'post',
        })
    
    store2ce6bfb304abbb577d242b306af5776e.form = store2ce6bfb304abbb577d242b306af5776eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
const store38a44290bd44843141a2a13388177439 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store38a44290bd44843141a2a13388177439.url(options),
    method: 'post',
})

store38a44290bd44843141a2a13388177439.definition = {
    methods: ["post"],
    url: '/context-issue',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
store38a44290bd44843141a2a13388177439.url = (options?: RouteQueryOptions) => {
    return store38a44290bd44843141a2a13388177439.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
store38a44290bd44843141a2a13388177439.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store38a44290bd44843141a2a13388177439.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
    const store38a44290bd44843141a2a13388177439Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store38a44290bd44843141a2a13388177439.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/context-issue'
 */
        store38a44290bd44843141a2a13388177439Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store38a44290bd44843141a2a13388177439.url(options),
            method: 'post',
        })
    
    store38a44290bd44843141a2a13388177439.form = store38a44290bd44843141a2a13388177439Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/interested-party'
 */
const store8046c7eb2573408b5b23b51920956d26 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store8046c7eb2573408b5b23b51920956d26.url(options),
    method: 'post',
})

store8046c7eb2573408b5b23b51920956d26.definition = {
    methods: ["post"],
    url: '/interested-party',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/interested-party'
 */
store8046c7eb2573408b5b23b51920956d26.url = (options?: RouteQueryOptions) => {
    return store8046c7eb2573408b5b23b51920956d26.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/interested-party'
 */
store8046c7eb2573408b5b23b51920956d26.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store8046c7eb2573408b5b23b51920956d26.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/interested-party'
 */
    const store8046c7eb2573408b5b23b51920956d26Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store8046c7eb2573408b5b23b51920956d26.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/interested-party'
 */
        store8046c7eb2573408b5b23b51920956d26Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store8046c7eb2573408b5b23b51920956d26.url(options),
            method: 'post',
        })
    
    store8046c7eb2573408b5b23b51920956d26.form = store8046c7eb2573408b5b23b51920956d26Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/process'
 */
const store8ee05578d379a893ea5fb10445367080 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store8ee05578d379a893ea5fb10445367080.url(options),
    method: 'post',
})

store8ee05578d379a893ea5fb10445367080.definition = {
    methods: ["post"],
    url: '/process',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/process'
 */
store8ee05578d379a893ea5fb10445367080.url = (options?: RouteQueryOptions) => {
    return store8ee05578d379a893ea5fb10445367080.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/process'
 */
store8ee05578d379a893ea5fb10445367080.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store8ee05578d379a893ea5fb10445367080.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/process'
 */
    const store8ee05578d379a893ea5fb10445367080Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store8ee05578d379a893ea5fb10445367080.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/process'
 */
        store8ee05578d379a893ea5fb10445367080Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store8ee05578d379a893ea5fb10445367080.url(options),
            method: 'post',
        })
    
    store8ee05578d379a893ea5fb10445367080.form = store8ee05578d379a893ea5fb10445367080Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-plan'
 */
const store744b80ff7a224584a3e4dc1e03598f84 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store744b80ff7a224584a3e4dc1e03598f84.url(options),
    method: 'post',
})

store744b80ff7a224584a3e4dc1e03598f84.definition = {
    methods: ["post"],
    url: '/maintenance-plan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-plan'
 */
store744b80ff7a224584a3e4dc1e03598f84.url = (options?: RouteQueryOptions) => {
    return store744b80ff7a224584a3e4dc1e03598f84.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-plan'
 */
store744b80ff7a224584a3e4dc1e03598f84.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store744b80ff7a224584a3e4dc1e03598f84.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-plan'
 */
    const store744b80ff7a224584a3e4dc1e03598f84Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store744b80ff7a224584a3e4dc1e03598f84.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-plan'
 */
        store744b80ff7a224584a3e4dc1e03598f84Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store744b80ff7a224584a3e4dc1e03598f84.url(options),
            method: 'post',
        })
    
    store744b80ff7a224584a3e4dc1e03598f84.form = store744b80ff7a224584a3e4dc1e03598f84Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-record'
 */
const store830bc33da63c7627cc654e70da90c043 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store830bc33da63c7627cc654e70da90c043.url(options),
    method: 'post',
})

store830bc33da63c7627cc654e70da90c043.definition = {
    methods: ["post"],
    url: '/maintenance-record',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-record'
 */
store830bc33da63c7627cc654e70da90c043.url = (options?: RouteQueryOptions) => {
    return store830bc33da63c7627cc654e70da90c043.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-record'
 */
store830bc33da63c7627cc654e70da90c043.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store830bc33da63c7627cc654e70da90c043.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-record'
 */
    const store830bc33da63c7627cc654e70da90c043Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store830bc33da63c7627cc654e70da90c043.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/maintenance-record'
 */
        store830bc33da63c7627cc654e70da90c043Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store830bc33da63c7627cc654e70da90c043.url(options),
            method: 'post',
        })
    
    store830bc33da63c7627cc654e70da90c043.form = store830bc33da63c7627cc654e70da90c043Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/spare-part'
 */
const store7522f226ac83f63f398245c5dc3e64b0 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store7522f226ac83f63f398245c5dc3e64b0.url(options),
    method: 'post',
})

store7522f226ac83f63f398245c5dc3e64b0.definition = {
    methods: ["post"],
    url: '/spare-part',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/spare-part'
 */
store7522f226ac83f63f398245c5dc3e64b0.url = (options?: RouteQueryOptions) => {
    return store7522f226ac83f63f398245c5dc3e64b0.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/spare-part'
 */
store7522f226ac83f63f398245c5dc3e64b0.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store7522f226ac83f63f398245c5dc3e64b0.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/spare-part'
 */
    const store7522f226ac83f63f398245c5dc3e64b0Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store7522f226ac83f63f398245c5dc3e64b0.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/spare-part'
 */
        store7522f226ac83f63f398245c5dc3e64b0Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store7522f226ac83f63f398245c5dc3e64b0.url(options),
            method: 'post',
        })
    
    store7522f226ac83f63f398245c5dc3e64b0.form = store7522f226ac83f63f398245c5dc3e64b0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea'
 */
const store38f753b49404ae274d07155de6b79227 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store38f753b49404ae274d07155de6b79227.url(options),
    method: 'post',
})

store38f753b49404ae274d07155de6b79227.definition = {
    methods: ["post"],
    url: '/fmea',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea'
 */
store38f753b49404ae274d07155de6b79227.url = (options?: RouteQueryOptions) => {
    return store38f753b49404ae274d07155de6b79227.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea'
 */
store38f753b49404ae274d07155de6b79227.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store38f753b49404ae274d07155de6b79227.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea'
 */
    const store38f753b49404ae274d07155de6b79227Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store38f753b49404ae274d07155de6b79227.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea'
 */
        store38f753b49404ae274d07155de6b79227Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store38f753b49404ae274d07155de6b79227.url(options),
            method: 'post',
        })
    
    store38f753b49404ae274d07155de6b79227.form = store38f753b49404ae274d07155de6b79227Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea-item'
 */
const storeded1b7801d5abbaf89e9319ecf31443c = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeded1b7801d5abbaf89e9319ecf31443c.url(options),
    method: 'post',
})

storeded1b7801d5abbaf89e9319ecf31443c.definition = {
    methods: ["post"],
    url: '/fmea-item',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea-item'
 */
storeded1b7801d5abbaf89e9319ecf31443c.url = (options?: RouteQueryOptions) => {
    return storeded1b7801d5abbaf89e9319ecf31443c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea-item'
 */
storeded1b7801d5abbaf89e9319ecf31443c.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeded1b7801d5abbaf89e9319ecf31443c.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea-item'
 */
    const storeded1b7801d5abbaf89e9319ecf31443cForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeded1b7801d5abbaf89e9319ecf31443c.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/fmea-item'
 */
        storeded1b7801d5abbaf89e9319ecf31443cForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeded1b7801d5abbaf89e9319ecf31443c.url(options),
            method: 'post',
        })
    
    storeded1b7801d5abbaf89e9319ecf31443c.form = storeded1b7801d5abbaf89e9319ecf31443cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
const storea83145dddb5e4881b82e307353955ff6 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea83145dddb5e4881b82e307353955ff6.url(options),
    method: 'post',
})

storea83145dddb5e4881b82e307353955ff6.definition = {
    methods: ["post"],
    url: '/customer-survey',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
storea83145dddb5e4881b82e307353955ff6.url = (options?: RouteQueryOptions) => {
    return storea83145dddb5e4881b82e307353955ff6.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
storea83145dddb5e4881b82e307353955ff6.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storea83145dddb5e4881b82e307353955ff6.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
    const storea83145dddb5e4881b82e307353955ff6Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storea83145dddb5e4881b82e307353955ff6.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/customer-survey'
 */
        storea83145dddb5e4881b82e307353955ff6Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storea83145dddb5e4881b82e307353955ff6.url(options),
            method: 'post',
        })
    
    storea83145dddb5e4881b82e307353955ff6.form = storea83145dddb5e4881b82e307353955ff6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/msa-study'
 */
const stored46a6f9d961f2964520d5fee70f1977b = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored46a6f9d961f2964520d5fee70f1977b.url(options),
    method: 'post',
})

stored46a6f9d961f2964520d5fee70f1977b.definition = {
    methods: ["post"],
    url: '/msa-study',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/msa-study'
 */
stored46a6f9d961f2964520d5fee70f1977b.url = (options?: RouteQueryOptions) => {
    return stored46a6f9d961f2964520d5fee70f1977b.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/msa-study'
 */
stored46a6f9d961f2964520d5fee70f1977b.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stored46a6f9d961f2964520d5fee70f1977b.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/msa-study'
 */
    const stored46a6f9d961f2964520d5fee70f1977bForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stored46a6f9d961f2964520d5fee70f1977b.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/msa-study'
 */
        stored46a6f9d961f2964520d5fee70f1977bForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stored46a6f9d961f2964520d5fee70f1977b.url(options),
            method: 'post',
        })
    
    stored46a6f9d961f2964520d5fee70f1977b.form = stored46a6f9d961f2964520d5fee70f1977bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/production-lot'
 */
const storebd504764a74c15cd73d6c9a75f4e5917 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storebd504764a74c15cd73d6c9a75f4e5917.url(options),
    method: 'post',
})

storebd504764a74c15cd73d6c9a75f4e5917.definition = {
    methods: ["post"],
    url: '/production-lot',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/production-lot'
 */
storebd504764a74c15cd73d6c9a75f4e5917.url = (options?: RouteQueryOptions) => {
    return storebd504764a74c15cd73d6c9a75f4e5917.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/production-lot'
 */
storebd504764a74c15cd73d6c9a75f4e5917.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storebd504764a74c15cd73d6c9a75f4e5917.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/production-lot'
 */
    const storebd504764a74c15cd73d6c9a75f4e5917Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storebd504764a74c15cd73d6c9a75f4e5917.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::store
 * @see app/Http/Controllers/Register/RegisterController.php:52
 * @route '/production-lot'
 */
        storebd504764a74c15cd73d6c9a75f4e5917Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storebd504764a74c15cd73d6c9a75f4e5917.url(options),
            method: 'post',
        })
    
    storebd504764a74c15cd73d6c9a75f4e5917.form = storebd504764a74c15cd73d6c9a75f4e5917Form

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
    '/environmental-aspect': storec3c47dc3cba01e02b072b0390fc61199,
    '/waste': store0bfba822f9197f137d3ece59584bfd35,
    '/consumption': stored446dd1fea868e82c3b488effcc9342d,
    '/knowledge': store6ee0a66c1fd0b7f6be6a6765a13a8607,
    '/change-request': store2ce6bfb304abbb577d242b306af5776e,
    '/context-issue': store38a44290bd44843141a2a13388177439,
    '/interested-party': store8046c7eb2573408b5b23b51920956d26,
    '/process': store8ee05578d379a893ea5fb10445367080,
    '/maintenance-plan': store744b80ff7a224584a3e4dc1e03598f84,
    '/maintenance-record': store830bc33da63c7627cc654e70da90c043,
    '/spare-part': store7522f226ac83f63f398245c5dc3e64b0,
    '/fmea': store38f753b49404ae274d07155de6b79227,
    '/fmea-item': storeded1b7801d5abbaf89e9319ecf31443c,
    '/customer-survey': storea83145dddb5e4881b82e307353955ff6,
    '/msa-study': stored46a6f9d961f2964520d5fee70f1977b,
    '/production-lot': storebd504764a74c15cd73d6c9a75f4e5917,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/legal-requirement/{id}'
 */
show34727aa48d9e1fb4032e82206c4ec85b.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/legal-requirement/{id}'
 */
show34727aa48d9e1fb4032e82206c4ec85b.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/legal-requirement/{id}'
 */
    const show34727aa48d9e1fb4032e82206c4ec85bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/legal-requirement/{id}'
 */
        show34727aa48d9e1fb4032e82206c4ec85bForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-incident/{id}'
 */
show8addd3f9679ec893c6e3596623bfa742.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-incident/{id}'
 */
show8addd3f9679ec893c6e3596623bfa742.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-incident/{id}'
 */
    const show8addd3f9679ec893c6e3596623bfa742Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-incident/{id}'
 */
        show8addd3f9679ec893c6e3596623bfa742Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show8addd3f9679ec893c6e3596623bfa742.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-risk-assessment/{id}'
 */
showfc2c2f25b4ebc519e053c4e8f20308a5.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-risk-assessment/{id}'
 */
showfc2c2f25b4ebc519e053c4e8f20308a5.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-risk-assessment/{id}'
 */
    const showfc2c2f25b4ebc519e053c4e8f20308a5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ohs-risk-assessment/{id}'
 */
        showfc2c2f25b4ebc519e053c4e8f20308a5Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ppe/{id}'
 */
show287a75c9ae515cdb8da09bbfaff79ba0.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ppe/{id}'
 */
show287a75c9ae515cdb8da09bbfaff79ba0.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ppe/{id}'
 */
    const show287a75c9ae515cdb8da09bbfaff79ba0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/ppe/{id}'
 */
        show287a75c9ae515cdb8da09bbfaff79ba0Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/health-examination/{id}'
 */
showfc2bc62ad9605385f450cc9c942fa7d8.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/health-examination/{id}'
 */
showfc2bc62ad9605385f450cc9c942fa7d8.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/health-examination/{id}'
 */
    const showfc2bc62ad9605385f450cc9c942fa7d8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/health-examination/{id}'
 */
        showfc2bc62ad9605385f450cc9c942fa7d8Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/emergency-drill/{id}'
 */
show2217a90165f24cafad180273bfb2199a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/emergency-drill/{id}'
 */
show2217a90165f24cafad180273bfb2199a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/emergency-drill/{id}'
 */
    const show2217a90165f24cafad180273bfb2199aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show2217a90165f24cafad180273bfb2199a.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/emergency-drill/{id}'
 */
        show2217a90165f24cafad180273bfb2199aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show2217a90165f24cafad180273bfb2199a.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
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
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
const show7800afb0fa899a680bd9481b5c9c5973 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'get',
})

show7800afb0fa899a680bd9481b5c9c5973.definition = {
    methods: ["get","head"],
    url: '/environmental-aspect/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
show7800afb0fa899a680bd9481b5c9c5973.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show7800afb0fa899a680bd9481b5c9c5973.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
show7800afb0fa899a680bd9481b5c9c5973.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
show7800afb0fa899a680bd9481b5c9c5973.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
    const show7800afb0fa899a680bd9481b5c9c5973Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show7800afb0fa899a680bd9481b5c9c5973.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
        show7800afb0fa899a680bd9481b5c9c5973Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show7800afb0fa899a680bd9481b5c9c5973.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/environmental-aspect/{id}'
 */
        show7800afb0fa899a680bd9481b5c9c5973Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show7800afb0fa899a680bd9481b5c9c5973.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show7800afb0fa899a680bd9481b5c9c5973.form = show7800afb0fa899a680bd9481b5c9c5973Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
const show1877a899304081da30e4eae2c2f24297 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'get',
})

show1877a899304081da30e4eae2c2f24297.definition = {
    methods: ["get","head"],
    url: '/waste/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
show1877a899304081da30e4eae2c2f24297.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show1877a899304081da30e4eae2c2f24297.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
show1877a899304081da30e4eae2c2f24297.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
show1877a899304081da30e4eae2c2f24297.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
    const show1877a899304081da30e4eae2c2f24297Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show1877a899304081da30e4eae2c2f24297.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
        show1877a899304081da30e4eae2c2f24297Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show1877a899304081da30e4eae2c2f24297.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/waste/{id}'
 */
        show1877a899304081da30e4eae2c2f24297Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show1877a899304081da30e4eae2c2f24297.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show1877a899304081da30e4eae2c2f24297.form = show1877a899304081da30e4eae2c2f24297Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
const show321e7d3f95b30f9295fbc4cff65b7b62 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'get',
})

show321e7d3f95b30f9295fbc4cff65b7b62.definition = {
    methods: ["get","head"],
    url: '/consumption/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
show321e7d3f95b30f9295fbc4cff65b7b62.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show321e7d3f95b30f9295fbc4cff65b7b62.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
show321e7d3f95b30f9295fbc4cff65b7b62.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
show321e7d3f95b30f9295fbc4cff65b7b62.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
    const show321e7d3f95b30f9295fbc4cff65b7b62Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
        show321e7d3f95b30f9295fbc4cff65b7b62Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/consumption/{id}'
 */
        show321e7d3f95b30f9295fbc4cff65b7b62Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show321e7d3f95b30f9295fbc4cff65b7b62.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show321e7d3f95b30f9295fbc4cff65b7b62.form = show321e7d3f95b30f9295fbc4cff65b7b62Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
const showefc4267b55b31f994c58db2d7e6e3f60 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'get',
})

showefc4267b55b31f994c58db2d7e6e3f60.definition = {
    methods: ["get","head"],
    url: '/knowledge/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
showefc4267b55b31f994c58db2d7e6e3f60.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showefc4267b55b31f994c58db2d7e6e3f60.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
showefc4267b55b31f994c58db2d7e6e3f60.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
showefc4267b55b31f994c58db2d7e6e3f60.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
    const showefc4267b55b31f994c58db2d7e6e3f60Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
        showefc4267b55b31f994c58db2d7e6e3f60Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/knowledge/{id}'
 */
        showefc4267b55b31f994c58db2d7e6e3f60Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showefc4267b55b31f994c58db2d7e6e3f60.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showefc4267b55b31f994c58db2d7e6e3f60.form = showefc4267b55b31f994c58db2d7e6e3f60Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
const show80857b20fe0b42fd05e4f7be8bd66bb4 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'get',
})

show80857b20fe0b42fd05e4f7be8bd66bb4.definition = {
    methods: ["get","head"],
    url: '/change-request/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
show80857b20fe0b42fd05e4f7be8bd66bb4.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show80857b20fe0b42fd05e4f7be8bd66bb4.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
show80857b20fe0b42fd05e4f7be8bd66bb4.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
show80857b20fe0b42fd05e4f7be8bd66bb4.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
    const show80857b20fe0b42fd05e4f7be8bd66bb4Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
        show80857b20fe0b42fd05e4f7be8bd66bb4Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/change-request/{id}'
 */
        show80857b20fe0b42fd05e4f7be8bd66bb4Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show80857b20fe0b42fd05e4f7be8bd66bb4.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show80857b20fe0b42fd05e4f7be8bd66bb4.form = show80857b20fe0b42fd05e4f7be8bd66bb4Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
const showa96cccd198d78cbd5db454f9f981240c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showa96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'get',
})

showa96cccd198d78cbd5db454f9f981240c.definition = {
    methods: ["get","head"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
showa96cccd198d78cbd5db454f9f981240c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showa96cccd198d78cbd5db454f9f981240c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
showa96cccd198d78cbd5db454f9f981240c.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showa96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
showa96cccd198d78cbd5db454f9f981240c.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showa96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
    const showa96cccd198d78cbd5db454f9f981240cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showa96cccd198d78cbd5db454f9f981240c.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
        showa96cccd198d78cbd5db454f9f981240cForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showa96cccd198d78cbd5db454f9f981240c.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/context-issue/{id}'
 */
        showa96cccd198d78cbd5db454f9f981240cForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showa96cccd198d78cbd5db454f9f981240c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showa96cccd198d78cbd5db454f9f981240c.form = showa96cccd198d78cbd5db454f9f981240cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
const show340a88654a6d180685ff43fde2a9700c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'get',
})

show340a88654a6d180685ff43fde2a9700c.definition = {
    methods: ["get","head"],
    url: '/interested-party/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
show340a88654a6d180685ff43fde2a9700c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show340a88654a6d180685ff43fde2a9700c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
show340a88654a6d180685ff43fde2a9700c.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
show340a88654a6d180685ff43fde2a9700c.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
    const show340a88654a6d180685ff43fde2a9700cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show340a88654a6d180685ff43fde2a9700c.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
        show340a88654a6d180685ff43fde2a9700cForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show340a88654a6d180685ff43fde2a9700c.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/interested-party/{id}'
 */
        show340a88654a6d180685ff43fde2a9700cForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show340a88654a6d180685ff43fde2a9700c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show340a88654a6d180685ff43fde2a9700c.form = show340a88654a6d180685ff43fde2a9700cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
const show724edcb05f3edba972e792e7fb0cb113 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'get',
})

show724edcb05f3edba972e792e7fb0cb113.definition = {
    methods: ["get","head"],
    url: '/process/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
show724edcb05f3edba972e792e7fb0cb113.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show724edcb05f3edba972e792e7fb0cb113.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
show724edcb05f3edba972e792e7fb0cb113.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
show724edcb05f3edba972e792e7fb0cb113.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
    const show724edcb05f3edba972e792e7fb0cb113Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show724edcb05f3edba972e792e7fb0cb113.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
        show724edcb05f3edba972e792e7fb0cb113Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show724edcb05f3edba972e792e7fb0cb113.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/process/{id}'
 */
        show724edcb05f3edba972e792e7fb0cb113Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show724edcb05f3edba972e792e7fb0cb113.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show724edcb05f3edba972e792e7fb0cb113.form = show724edcb05f3edba972e792e7fb0cb113Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
const showeb71a434cb1edb0ba3111c05661e76a8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'get',
})

showeb71a434cb1edb0ba3111c05661e76a8.definition = {
    methods: ["get","head"],
    url: '/maintenance-plan/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
showeb71a434cb1edb0ba3111c05661e76a8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showeb71a434cb1edb0ba3111c05661e76a8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
showeb71a434cb1edb0ba3111c05661e76a8.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
showeb71a434cb1edb0ba3111c05661e76a8.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
    const showeb71a434cb1edb0ba3111c05661e76a8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
        showeb71a434cb1edb0ba3111c05661e76a8Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-plan/{id}'
 */
        showeb71a434cb1edb0ba3111c05661e76a8Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showeb71a434cb1edb0ba3111c05661e76a8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showeb71a434cb1edb0ba3111c05661e76a8.form = showeb71a434cb1edb0ba3111c05661e76a8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
const showcc939afe58af6138004a472147cf8e0f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showcc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'get',
})

showcc939afe58af6138004a472147cf8e0f.definition = {
    methods: ["get","head"],
    url: '/maintenance-record/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
showcc939afe58af6138004a472147cf8e0f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return showcc939afe58af6138004a472147cf8e0f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
showcc939afe58af6138004a472147cf8e0f.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showcc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
showcc939afe58af6138004a472147cf8e0f.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showcc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
    const showcc939afe58af6138004a472147cf8e0fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showcc939afe58af6138004a472147cf8e0f.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
        showcc939afe58af6138004a472147cf8e0fForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showcc939afe58af6138004a472147cf8e0f.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/maintenance-record/{id}'
 */
        showcc939afe58af6138004a472147cf8e0fForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showcc939afe58af6138004a472147cf8e0f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showcc939afe58af6138004a472147cf8e0f.form = showcc939afe58af6138004a472147cf8e0fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
const show32663872579a13fd6e071bad1e24b548 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'get',
})

show32663872579a13fd6e071bad1e24b548.definition = {
    methods: ["get","head"],
    url: '/spare-part/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
show32663872579a13fd6e071bad1e24b548.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show32663872579a13fd6e071bad1e24b548.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
show32663872579a13fd6e071bad1e24b548.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
show32663872579a13fd6e071bad1e24b548.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
    const show32663872579a13fd6e071bad1e24b548Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show32663872579a13fd6e071bad1e24b548.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
        show32663872579a13fd6e071bad1e24b548Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show32663872579a13fd6e071bad1e24b548.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/spare-part/{id}'
 */
        show32663872579a13fd6e071bad1e24b548Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show32663872579a13fd6e071bad1e24b548.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show32663872579a13fd6e071bad1e24b548.form = show32663872579a13fd6e071bad1e24b548Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
const show72927eae8769234d07a0eb9ed083226f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'get',
})

show72927eae8769234d07a0eb9ed083226f.definition = {
    methods: ["get","head"],
    url: '/fmea/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
show72927eae8769234d07a0eb9ed083226f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show72927eae8769234d07a0eb9ed083226f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
show72927eae8769234d07a0eb9ed083226f.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
show72927eae8769234d07a0eb9ed083226f.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
    const show72927eae8769234d07a0eb9ed083226fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show72927eae8769234d07a0eb9ed083226f.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
        show72927eae8769234d07a0eb9ed083226fForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show72927eae8769234d07a0eb9ed083226f.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea/{id}'
 */
        show72927eae8769234d07a0eb9ed083226fForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show72927eae8769234d07a0eb9ed083226f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show72927eae8769234d07a0eb9ed083226f.form = show72927eae8769234d07a0eb9ed083226fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
const show2ad77b7f23b5d9f9df23c96e515fb413 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'get',
})

show2ad77b7f23b5d9f9df23c96e515fb413.definition = {
    methods: ["get","head"],
    url: '/fmea-item/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
show2ad77b7f23b5d9f9df23c96e515fb413.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show2ad77b7f23b5d9f9df23c96e515fb413.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
show2ad77b7f23b5d9f9df23c96e515fb413.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
show2ad77b7f23b5d9f9df23c96e515fb413.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
    const show2ad77b7f23b5d9f9df23c96e515fb413Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
        show2ad77b7f23b5d9f9df23c96e515fb413Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/fmea-item/{id}'
 */
        show2ad77b7f23b5d9f9df23c96e515fb413Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show2ad77b7f23b5d9f9df23c96e515fb413.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show2ad77b7f23b5d9f9df23c96e515fb413.form = show2ad77b7f23b5d9f9df23c96e515fb413Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
const show4f1a9413c8e74f404e62d7bf61947ba2 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'get',
})

show4f1a9413c8e74f404e62d7bf61947ba2.definition = {
    methods: ["get","head"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
show4f1a9413c8e74f404e62d7bf61947ba2.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show4f1a9413c8e74f404e62d7bf61947ba2.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
show4f1a9413c8e74f404e62d7bf61947ba2.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
show4f1a9413c8e74f404e62d7bf61947ba2.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
    const show4f1a9413c8e74f404e62d7bf61947ba2Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
        show4f1a9413c8e74f404e62d7bf61947ba2Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/customer-survey/{id}'
 */
        show4f1a9413c8e74f404e62d7bf61947ba2Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show4f1a9413c8e74f404e62d7bf61947ba2.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show4f1a9413c8e74f404e62d7bf61947ba2.form = show4f1a9413c8e74f404e62d7bf61947ba2Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
const show34dd1ec6a0db9195fffa5cc0c9df7b6e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'get',
})

show34dd1ec6a0db9195fffa5cc0c9df7b6e.definition = {
    methods: ["get","head"],
    url: '/msa-study/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
show34dd1ec6a0db9195fffa5cc0c9df7b6e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show34dd1ec6a0db9195fffa5cc0c9df7b6e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
show34dd1ec6a0db9195fffa5cc0c9df7b6e.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
show34dd1ec6a0db9195fffa5cc0c9df7b6e.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
    const show34dd1ec6a0db9195fffa5cc0c9df7b6eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
        show34dd1ec6a0db9195fffa5cc0c9df7b6eForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/msa-study/{id}'
 */
        show34dd1ec6a0db9195fffa5cc0c9df7b6eForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show34dd1ec6a0db9195fffa5cc0c9df7b6e.form = show34dd1ec6a0db9195fffa5cc0c9df7b6eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
const show0b6a73dfb8d71f0885b6f465ff267df5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'get',
})

show0b6a73dfb8d71f0885b6f465ff267df5.definition = {
    methods: ["get","head"],
    url: '/production-lot/{id}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
show0b6a73dfb8d71f0885b6f465ff267df5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return show0b6a73dfb8d71f0885b6f465ff267df5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
show0b6a73dfb8d71f0885b6f465ff267df5.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
show0b6a73dfb8d71f0885b6f465ff267df5.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
    const show0b6a73dfb8d71f0885b6f465ff267df5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
        show0b6a73dfb8d71f0885b6f465ff267df5Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::show
 * @see app/Http/Controllers/Register/RegisterController.php:70
 * @route '/production-lot/{id}'
 */
        show0b6a73dfb8d71f0885b6f465ff267df5Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show0b6a73dfb8d71f0885b6f465ff267df5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show0b6a73dfb8d71f0885b6f465ff267df5.form = show0b6a73dfb8d71f0885b6f465ff267df5Form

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
    '/environmental-aspect/{id}': show7800afb0fa899a680bd9481b5c9c5973,
    '/waste/{id}': show1877a899304081da30e4eae2c2f24297,
    '/consumption/{id}': show321e7d3f95b30f9295fbc4cff65b7b62,
    '/knowledge/{id}': showefc4267b55b31f994c58db2d7e6e3f60,
    '/change-request/{id}': show80857b20fe0b42fd05e4f7be8bd66bb4,
    '/context-issue/{id}': showa96cccd198d78cbd5db454f9f981240c,
    '/interested-party/{id}': show340a88654a6d180685ff43fde2a9700c,
    '/process/{id}': show724edcb05f3edba972e792e7fb0cb113,
    '/maintenance-plan/{id}': showeb71a434cb1edb0ba3111c05661e76a8,
    '/maintenance-record/{id}': showcc939afe58af6138004a472147cf8e0f,
    '/spare-part/{id}': show32663872579a13fd6e071bad1e24b548,
    '/fmea/{id}': show72927eae8769234d07a0eb9ed083226f,
    '/fmea-item/{id}': show2ad77b7f23b5d9f9df23c96e515fb413,
    '/customer-survey/{id}': show4f1a9413c8e74f404e62d7bf61947ba2,
    '/msa-study/{id}': show34dd1ec6a0db9195fffa5cc0c9df7b6e,
    '/production-lot/{id}': show0b6a73dfb8d71f0885b6f465ff267df5,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/legal-requirement/{id}/edit'
 */
editf77e3c485786512a8248b5b306b8ae1a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/legal-requirement/{id}/edit'
 */
editf77e3c485786512a8248b5b306b8ae1a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/legal-requirement/{id}/edit'
 */
    const editf77e3c485786512a8248b5b306b8ae1aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/legal-requirement/{id}/edit'
 */
        editf77e3c485786512a8248b5b306b8ae1aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editf77e3c485786512a8248b5b306b8ae1a.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-incident/{id}/edit'
 */
edit9e1aad8170bd5ec9184e1481eca17a35.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-incident/{id}/edit'
 */
edit9e1aad8170bd5ec9184e1481eca17a35.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-incident/{id}/edit'
 */
    const edit9e1aad8170bd5ec9184e1481eca17a35Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-incident/{id}/edit'
 */
        edit9e1aad8170bd5ec9184e1481eca17a35Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit9e1aad8170bd5ec9184e1481eca17a35.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-risk-assessment/{id}/edit'
 */
editbff55849c05ee10704153658de3f5b56.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editbff55849c05ee10704153658de3f5b56.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-risk-assessment/{id}/edit'
 */
editbff55849c05ee10704153658de3f5b56.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editbff55849c05ee10704153658de3f5b56.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-risk-assessment/{id}/edit'
 */
    const editbff55849c05ee10704153658de3f5b56Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editbff55849c05ee10704153658de3f5b56.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ohs-risk-assessment/{id}/edit'
 */
        editbff55849c05ee10704153658de3f5b56Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editbff55849c05ee10704153658de3f5b56.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ppe/{id}/edit'
 */
edite7cd5928fbe68176afec522ff77ba49f.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ppe/{id}/edit'
 */
edite7cd5928fbe68176afec522ff77ba49f.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ppe/{id}/edit'
 */
    const edite7cd5928fbe68176afec522ff77ba49fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/ppe/{id}/edit'
 */
        edite7cd5928fbe68176afec522ff77ba49fForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite7cd5928fbe68176afec522ff77ba49f.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/health-examination/{id}/edit'
 */
edit94ce2b6147f72246b4e9dbe1bf76e1e9.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/health-examination/{id}/edit'
 */
edit94ce2b6147f72246b4e9dbe1bf76e1e9.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/health-examination/{id}/edit'
 */
    const edit94ce2b6147f72246b4e9dbe1bf76e1e9Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/health-examination/{id}/edit'
 */
        edit94ce2b6147f72246b4e9dbe1bf76e1e9Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit94ce2b6147f72246b4e9dbe1bf76e1e9.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/emergency-drill/{id}/edit'
 */
edite40b115bc1bd075000f9c376b2e22d5e.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/emergency-drill/{id}/edit'
 */
edite40b115bc1bd075000f9c376b2e22d5e.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/emergency-drill/{id}/edit'
 */
    const edite40b115bc1bd075000f9c376b2e22d5eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/emergency-drill/{id}/edit'
 */
        edite40b115bc1bd075000f9c376b2e22d5eForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edite40b115bc1bd075000f9c376b2e22d5e.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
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
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
const edit44cf19bd38e52957ce981ba94a665824 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit44cf19bd38e52957ce981ba94a665824.url(args, options),
    method: 'get',
})

edit44cf19bd38e52957ce981ba94a665824.definition = {
    methods: ["get","head"],
    url: '/environmental-aspect/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
edit44cf19bd38e52957ce981ba94a665824.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit44cf19bd38e52957ce981ba94a665824.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
edit44cf19bd38e52957ce981ba94a665824.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit44cf19bd38e52957ce981ba94a665824.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
edit44cf19bd38e52957ce981ba94a665824.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit44cf19bd38e52957ce981ba94a665824.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
    const edit44cf19bd38e52957ce981ba94a665824Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit44cf19bd38e52957ce981ba94a665824.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
        edit44cf19bd38e52957ce981ba94a665824Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit44cf19bd38e52957ce981ba94a665824.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/environmental-aspect/{id}/edit'
 */
        edit44cf19bd38e52957ce981ba94a665824Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit44cf19bd38e52957ce981ba94a665824.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit44cf19bd38e52957ce981ba94a665824.form = edit44cf19bd38e52957ce981ba94a665824Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
const edit24ac024118d29155d3e6e3a55fe042b4 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit24ac024118d29155d3e6e3a55fe042b4.url(args, options),
    method: 'get',
})

edit24ac024118d29155d3e6e3a55fe042b4.definition = {
    methods: ["get","head"],
    url: '/waste/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
edit24ac024118d29155d3e6e3a55fe042b4.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit24ac024118d29155d3e6e3a55fe042b4.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
edit24ac024118d29155d3e6e3a55fe042b4.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit24ac024118d29155d3e6e3a55fe042b4.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
edit24ac024118d29155d3e6e3a55fe042b4.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit24ac024118d29155d3e6e3a55fe042b4.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
    const edit24ac024118d29155d3e6e3a55fe042b4Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit24ac024118d29155d3e6e3a55fe042b4.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
        edit24ac024118d29155d3e6e3a55fe042b4Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit24ac024118d29155d3e6e3a55fe042b4.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/waste/{id}/edit'
 */
        edit24ac024118d29155d3e6e3a55fe042b4Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit24ac024118d29155d3e6e3a55fe042b4.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit24ac024118d29155d3e6e3a55fe042b4.form = edit24ac024118d29155d3e6e3a55fe042b4Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
const edit284a8976d7309733ad77368fd3a0380a = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit284a8976d7309733ad77368fd3a0380a.url(args, options),
    method: 'get',
})

edit284a8976d7309733ad77368fd3a0380a.definition = {
    methods: ["get","head"],
    url: '/consumption/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
edit284a8976d7309733ad77368fd3a0380a.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit284a8976d7309733ad77368fd3a0380a.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
edit284a8976d7309733ad77368fd3a0380a.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit284a8976d7309733ad77368fd3a0380a.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
edit284a8976d7309733ad77368fd3a0380a.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit284a8976d7309733ad77368fd3a0380a.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
    const edit284a8976d7309733ad77368fd3a0380aForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit284a8976d7309733ad77368fd3a0380a.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
        edit284a8976d7309733ad77368fd3a0380aForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit284a8976d7309733ad77368fd3a0380a.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/consumption/{id}/edit'
 */
        edit284a8976d7309733ad77368fd3a0380aForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit284a8976d7309733ad77368fd3a0380a.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit284a8976d7309733ad77368fd3a0380a.form = edit284a8976d7309733ad77368fd3a0380aForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
const editdb057d5ee5963e3f2bb386e4df9f1f88 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, options),
    method: 'get',
})

editdb057d5ee5963e3f2bb386e4df9f1f88.definition = {
    methods: ["get","head"],
    url: '/knowledge/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
editdb057d5ee5963e3f2bb386e4df9f1f88.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editdb057d5ee5963e3f2bb386e4df9f1f88.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
editdb057d5ee5963e3f2bb386e4df9f1f88.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
editdb057d5ee5963e3f2bb386e4df9f1f88.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
    const editdb057d5ee5963e3f2bb386e4df9f1f88Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
        editdb057d5ee5963e3f2bb386e4df9f1f88Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/knowledge/{id}/edit'
 */
        editdb057d5ee5963e3f2bb386e4df9f1f88Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editdb057d5ee5963e3f2bb386e4df9f1f88.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editdb057d5ee5963e3f2bb386e4df9f1f88.form = editdb057d5ee5963e3f2bb386e4df9f1f88Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
const edit58cbbb3497b99ec90fc315e01d2a0ac5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, options),
    method: 'get',
})

edit58cbbb3497b99ec90fc315e01d2a0ac5.definition = {
    methods: ["get","head"],
    url: '/change-request/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
edit58cbbb3497b99ec90fc315e01d2a0ac5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit58cbbb3497b99ec90fc315e01d2a0ac5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
edit58cbbb3497b99ec90fc315e01d2a0ac5.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
edit58cbbb3497b99ec90fc315e01d2a0ac5.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
    const edit58cbbb3497b99ec90fc315e01d2a0ac5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
        edit58cbbb3497b99ec90fc315e01d2a0ac5Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/change-request/{id}/edit'
 */
        edit58cbbb3497b99ec90fc315e01d2a0ac5Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit58cbbb3497b99ec90fc315e01d2a0ac5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit58cbbb3497b99ec90fc315e01d2a0ac5.form = edit58cbbb3497b99ec90fc315e01d2a0ac5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
const editb698ee7b5a221e8bb4d04f6a2f2d2452 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, options),
    method: 'get',
})

editb698ee7b5a221e8bb4d04f6a2f2d2452.definition = {
    methods: ["get","head"],
    url: '/context-issue/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
editb698ee7b5a221e8bb4d04f6a2f2d2452.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editb698ee7b5a221e8bb4d04f6a2f2d2452.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
editb698ee7b5a221e8bb4d04f6a2f2d2452.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
editb698ee7b5a221e8bb4d04f6a2f2d2452.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
    const editb698ee7b5a221e8bb4d04f6a2f2d2452Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
        editb698ee7b5a221e8bb4d04f6a2f2d2452Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/context-issue/{id}/edit'
 */
        editb698ee7b5a221e8bb4d04f6a2f2d2452Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editb698ee7b5a221e8bb4d04f6a2f2d2452.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editb698ee7b5a221e8bb4d04f6a2f2d2452.form = editb698ee7b5a221e8bb4d04f6a2f2d2452Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
const edita981eeb73d7086031df984d84451cf8e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edita981eeb73d7086031df984d84451cf8e.url(args, options),
    method: 'get',
})

edita981eeb73d7086031df984d84451cf8e.definition = {
    methods: ["get","head"],
    url: '/interested-party/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
edita981eeb73d7086031df984d84451cf8e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edita981eeb73d7086031df984d84451cf8e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
edita981eeb73d7086031df984d84451cf8e.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edita981eeb73d7086031df984d84451cf8e.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
edita981eeb73d7086031df984d84451cf8e.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edita981eeb73d7086031df984d84451cf8e.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
    const edita981eeb73d7086031df984d84451cf8eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edita981eeb73d7086031df984d84451cf8e.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
        edita981eeb73d7086031df984d84451cf8eForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edita981eeb73d7086031df984d84451cf8e.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/interested-party/{id}/edit'
 */
        edita981eeb73d7086031df984d84451cf8eForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edita981eeb73d7086031df984d84451cf8e.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edita981eeb73d7086031df984d84451cf8e.form = edita981eeb73d7086031df984d84451cf8eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
const editdfd1798fe1396bf942bd83012e64d39b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editdfd1798fe1396bf942bd83012e64d39b.url(args, options),
    method: 'get',
})

editdfd1798fe1396bf942bd83012e64d39b.definition = {
    methods: ["get","head"],
    url: '/process/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
editdfd1798fe1396bf942bd83012e64d39b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editdfd1798fe1396bf942bd83012e64d39b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
editdfd1798fe1396bf942bd83012e64d39b.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editdfd1798fe1396bf942bd83012e64d39b.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
editdfd1798fe1396bf942bd83012e64d39b.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editdfd1798fe1396bf942bd83012e64d39b.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
    const editdfd1798fe1396bf942bd83012e64d39bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editdfd1798fe1396bf942bd83012e64d39b.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
        editdfd1798fe1396bf942bd83012e64d39bForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editdfd1798fe1396bf942bd83012e64d39b.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/process/{id}/edit'
 */
        editdfd1798fe1396bf942bd83012e64d39bForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editdfd1798fe1396bf942bd83012e64d39b.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editdfd1798fe1396bf942bd83012e64d39b.form = editdfd1798fe1396bf942bd83012e64d39bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
const edit4ce160688d890e7fd092bb2b399acff5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit4ce160688d890e7fd092bb2b399acff5.url(args, options),
    method: 'get',
})

edit4ce160688d890e7fd092bb2b399acff5.definition = {
    methods: ["get","head"],
    url: '/maintenance-plan/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
edit4ce160688d890e7fd092bb2b399acff5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit4ce160688d890e7fd092bb2b399acff5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
edit4ce160688d890e7fd092bb2b399acff5.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit4ce160688d890e7fd092bb2b399acff5.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
edit4ce160688d890e7fd092bb2b399acff5.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit4ce160688d890e7fd092bb2b399acff5.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
    const edit4ce160688d890e7fd092bb2b399acff5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit4ce160688d890e7fd092bb2b399acff5.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
        edit4ce160688d890e7fd092bb2b399acff5Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit4ce160688d890e7fd092bb2b399acff5.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-plan/{id}/edit'
 */
        edit4ce160688d890e7fd092bb2b399acff5Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit4ce160688d890e7fd092bb2b399acff5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit4ce160688d890e7fd092bb2b399acff5.form = edit4ce160688d890e7fd092bb2b399acff5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
const editcae7f4526acf9c6453be2b8f261b0410 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editcae7f4526acf9c6453be2b8f261b0410.url(args, options),
    method: 'get',
})

editcae7f4526acf9c6453be2b8f261b0410.definition = {
    methods: ["get","head"],
    url: '/maintenance-record/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
editcae7f4526acf9c6453be2b8f261b0410.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editcae7f4526acf9c6453be2b8f261b0410.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
editcae7f4526acf9c6453be2b8f261b0410.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editcae7f4526acf9c6453be2b8f261b0410.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
editcae7f4526acf9c6453be2b8f261b0410.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editcae7f4526acf9c6453be2b8f261b0410.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
    const editcae7f4526acf9c6453be2b8f261b0410Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editcae7f4526acf9c6453be2b8f261b0410.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
        editcae7f4526acf9c6453be2b8f261b0410Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editcae7f4526acf9c6453be2b8f261b0410.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/maintenance-record/{id}/edit'
 */
        editcae7f4526acf9c6453be2b8f261b0410Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editcae7f4526acf9c6453be2b8f261b0410.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editcae7f4526acf9c6453be2b8f261b0410.form = editcae7f4526acf9c6453be2b8f261b0410Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
const edit49a257facd49ae587f3b9c6ccf2a6f56 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, options),
    method: 'get',
})

edit49a257facd49ae587f3b9c6ccf2a6f56.definition = {
    methods: ["get","head"],
    url: '/spare-part/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
edit49a257facd49ae587f3b9c6ccf2a6f56.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit49a257facd49ae587f3b9c6ccf2a6f56.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
edit49a257facd49ae587f3b9c6ccf2a6f56.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
edit49a257facd49ae587f3b9c6ccf2a6f56.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
    const edit49a257facd49ae587f3b9c6ccf2a6f56Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
        edit49a257facd49ae587f3b9c6ccf2a6f56Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/spare-part/{id}/edit'
 */
        edit49a257facd49ae587f3b9c6ccf2a6f56Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit49a257facd49ae587f3b9c6ccf2a6f56.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit49a257facd49ae587f3b9c6ccf2a6f56.form = edit49a257facd49ae587f3b9c6ccf2a6f56Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
const editcdf40862f7505dc5001cfad5d159e36b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editcdf40862f7505dc5001cfad5d159e36b.url(args, options),
    method: 'get',
})

editcdf40862f7505dc5001cfad5d159e36b.definition = {
    methods: ["get","head"],
    url: '/fmea/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
editcdf40862f7505dc5001cfad5d159e36b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editcdf40862f7505dc5001cfad5d159e36b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
editcdf40862f7505dc5001cfad5d159e36b.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editcdf40862f7505dc5001cfad5d159e36b.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
editcdf40862f7505dc5001cfad5d159e36b.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editcdf40862f7505dc5001cfad5d159e36b.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
    const editcdf40862f7505dc5001cfad5d159e36bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editcdf40862f7505dc5001cfad5d159e36b.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
        editcdf40862f7505dc5001cfad5d159e36bForm.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editcdf40862f7505dc5001cfad5d159e36b.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea/{id}/edit'
 */
        editcdf40862f7505dc5001cfad5d159e36bForm.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editcdf40862f7505dc5001cfad5d159e36b.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editcdf40862f7505dc5001cfad5d159e36b.form = editcdf40862f7505dc5001cfad5d159e36bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
const edit55c26cd5337580b899c4a817a54a82f3 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit55c26cd5337580b899c4a817a54a82f3.url(args, options),
    method: 'get',
})

edit55c26cd5337580b899c4a817a54a82f3.definition = {
    methods: ["get","head"],
    url: '/fmea-item/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
edit55c26cd5337580b899c4a817a54a82f3.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit55c26cd5337580b899c4a817a54a82f3.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
edit55c26cd5337580b899c4a817a54a82f3.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit55c26cd5337580b899c4a817a54a82f3.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
edit55c26cd5337580b899c4a817a54a82f3.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit55c26cd5337580b899c4a817a54a82f3.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
    const edit55c26cd5337580b899c4a817a54a82f3Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit55c26cd5337580b899c4a817a54a82f3.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
        edit55c26cd5337580b899c4a817a54a82f3Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit55c26cd5337580b899c4a817a54a82f3.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/fmea-item/{id}/edit'
 */
        edit55c26cd5337580b899c4a817a54a82f3Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit55c26cd5337580b899c4a817a54a82f3.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit55c26cd5337580b899c4a817a54a82f3.form = edit55c26cd5337580b899c4a817a54a82f3Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
const editc4f6acd50bf6319d87b44ec6f18094f2 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, options),
    method: 'get',
})

editc4f6acd50bf6319d87b44ec6f18094f2.definition = {
    methods: ["get","head"],
    url: '/customer-survey/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
editc4f6acd50bf6319d87b44ec6f18094f2.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return editc4f6acd50bf6319d87b44ec6f18094f2.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
editc4f6acd50bf6319d87b44ec6f18094f2.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
editc4f6acd50bf6319d87b44ec6f18094f2.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
    const editc4f6acd50bf6319d87b44ec6f18094f2Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
        editc4f6acd50bf6319d87b44ec6f18094f2Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/customer-survey/{id}/edit'
 */
        editc4f6acd50bf6319d87b44ec6f18094f2Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: editc4f6acd50bf6319d87b44ec6f18094f2.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    editc4f6acd50bf6319d87b44ec6f18094f2.form = editc4f6acd50bf6319d87b44ec6f18094f2Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
const edit2555317eb57111d259d64c600be37aa0 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit2555317eb57111d259d64c600be37aa0.url(args, options),
    method: 'get',
})

edit2555317eb57111d259d64c600be37aa0.definition = {
    methods: ["get","head"],
    url: '/msa-study/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
edit2555317eb57111d259d64c600be37aa0.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit2555317eb57111d259d64c600be37aa0.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
edit2555317eb57111d259d64c600be37aa0.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit2555317eb57111d259d64c600be37aa0.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
edit2555317eb57111d259d64c600be37aa0.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit2555317eb57111d259d64c600be37aa0.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
    const edit2555317eb57111d259d64c600be37aa0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit2555317eb57111d259d64c600be37aa0.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
        edit2555317eb57111d259d64c600be37aa0Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit2555317eb57111d259d64c600be37aa0.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/msa-study/{id}/edit'
 */
        edit2555317eb57111d259d64c600be37aa0Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit2555317eb57111d259d64c600be37aa0.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit2555317eb57111d259d64c600be37aa0.form = edit2555317eb57111d259d64c600be37aa0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
const edit27f9c068d34d4d49efe181e4a697f348 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit27f9c068d34d4d49efe181e4a697f348.url(args, options),
    method: 'get',
})

edit27f9c068d34d4d49efe181e4a697f348.definition = {
    methods: ["get","head"],
    url: '/production-lot/{id}/edit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
edit27f9c068d34d4d49efe181e4a697f348.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return edit27f9c068d34d4d49efe181e4a697f348.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
edit27f9c068d34d4d49efe181e4a697f348.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit27f9c068d34d4d49efe181e4a697f348.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
edit27f9c068d34d4d49efe181e4a697f348.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit27f9c068d34d4d49efe181e4a697f348.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
    const edit27f9c068d34d4d49efe181e4a697f348Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit27f9c068d34d4d49efe181e4a697f348.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
        edit27f9c068d34d4d49efe181e4a697f348Form.get = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit27f9c068d34d4d49efe181e4a697f348.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Register\RegisterController::edit
 * @see app/Http/Controllers/Register/RegisterController.php:93
 * @route '/production-lot/{id}/edit'
 */
        edit27f9c068d34d4d49efe181e4a697f348Form.head = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit27f9c068d34d4d49efe181e4a697f348.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit27f9c068d34d4d49efe181e4a697f348.form = edit27f9c068d34d4d49efe181e4a697f348Form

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
    '/environmental-aspect/{id}/edit': edit44cf19bd38e52957ce981ba94a665824,
    '/waste/{id}/edit': edit24ac024118d29155d3e6e3a55fe042b4,
    '/consumption/{id}/edit': edit284a8976d7309733ad77368fd3a0380a,
    '/knowledge/{id}/edit': editdb057d5ee5963e3f2bb386e4df9f1f88,
    '/change-request/{id}/edit': edit58cbbb3497b99ec90fc315e01d2a0ac5,
    '/context-issue/{id}/edit': editb698ee7b5a221e8bb4d04f6a2f2d2452,
    '/interested-party/{id}/edit': edita981eeb73d7086031df984d84451cf8e,
    '/process/{id}/edit': editdfd1798fe1396bf942bd83012e64d39b,
    '/maintenance-plan/{id}/edit': edit4ce160688d890e7fd092bb2b399acff5,
    '/maintenance-record/{id}/edit': editcae7f4526acf9c6453be2b8f261b0410,
    '/spare-part/{id}/edit': edit49a257facd49ae587f3b9c6ccf2a6f56,
    '/fmea/{id}/edit': editcdf40862f7505dc5001cfad5d159e36b,
    '/fmea-item/{id}/edit': edit55c26cd5337580b899c4a817a54a82f3,
    '/customer-survey/{id}/edit': editc4f6acd50bf6319d87b44ec6f18094f2,
    '/msa-study/{id}/edit': edit2555317eb57111d259d64c600be37aa0,
    '/production-lot/{id}/edit': edit27f9c068d34d4d49efe181e4a697f348,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/legal-requirement/{id}'
 */
update34727aa48d9e1fb4032e82206c4ec85b.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/ohs-incident/{id}'
 */
update8addd3f9679ec893c6e3596623bfa742.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/ohs-risk-assessment/{id}'
 */
updatefc2c2f25b4ebc519e053c4e8f20308a5.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/ppe/{id}'
 */
update287a75c9ae515cdb8da09bbfaff79ba0.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/health-examination/{id}'
 */
updatefc2bc62ad9605385f450cc9c942fa7d8.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatefc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/emergency-drill/{id}'
 */
update2217a90165f24cafad180273bfb2199a.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
 * @see app/Http/Controllers/Register/RegisterController.php:100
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
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/environmental-aspect/{id}'
 */
const update7800afb0fa899a680bd9481b5c9c5973 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'put',
})

update7800afb0fa899a680bd9481b5c9c5973.definition = {
    methods: ["put"],
    url: '/environmental-aspect/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/environmental-aspect/{id}'
 */
update7800afb0fa899a680bd9481b5c9c5973.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update7800afb0fa899a680bd9481b5c9c5973.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/environmental-aspect/{id}'
 */
update7800afb0fa899a680bd9481b5c9c5973.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/environmental-aspect/{id}'
 */
    const update7800afb0fa899a680bd9481b5c9c5973Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update7800afb0fa899a680bd9481b5c9c5973.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/environmental-aspect/{id}'
 */
        update7800afb0fa899a680bd9481b5c9c5973Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update7800afb0fa899a680bd9481b5c9c5973.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update7800afb0fa899a680bd9481b5c9c5973.form = update7800afb0fa899a680bd9481b5c9c5973Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/waste/{id}'
 */
const update1877a899304081da30e4eae2c2f24297 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'put',
})

update1877a899304081da30e4eae2c2f24297.definition = {
    methods: ["put"],
    url: '/waste/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/waste/{id}'
 */
update1877a899304081da30e4eae2c2f24297.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update1877a899304081da30e4eae2c2f24297.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/waste/{id}'
 */
update1877a899304081da30e4eae2c2f24297.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/waste/{id}'
 */
    const update1877a899304081da30e4eae2c2f24297Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update1877a899304081da30e4eae2c2f24297.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/waste/{id}'
 */
        update1877a899304081da30e4eae2c2f24297Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update1877a899304081da30e4eae2c2f24297.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update1877a899304081da30e4eae2c2f24297.form = update1877a899304081da30e4eae2c2f24297Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/consumption/{id}'
 */
const update321e7d3f95b30f9295fbc4cff65b7b62 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'put',
})

update321e7d3f95b30f9295fbc4cff65b7b62.definition = {
    methods: ["put"],
    url: '/consumption/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/consumption/{id}'
 */
update321e7d3f95b30f9295fbc4cff65b7b62.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update321e7d3f95b30f9295fbc4cff65b7b62.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/consumption/{id}'
 */
update321e7d3f95b30f9295fbc4cff65b7b62.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/consumption/{id}'
 */
    const update321e7d3f95b30f9295fbc4cff65b7b62Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update321e7d3f95b30f9295fbc4cff65b7b62.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/consumption/{id}'
 */
        update321e7d3f95b30f9295fbc4cff65b7b62Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update321e7d3f95b30f9295fbc4cff65b7b62.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update321e7d3f95b30f9295fbc4cff65b7b62.form = update321e7d3f95b30f9295fbc4cff65b7b62Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/knowledge/{id}'
 */
const updateefc4267b55b31f994c58db2d7e6e3f60 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'put',
})

updateefc4267b55b31f994c58db2d7e6e3f60.definition = {
    methods: ["put"],
    url: '/knowledge/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/knowledge/{id}'
 */
updateefc4267b55b31f994c58db2d7e6e3f60.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateefc4267b55b31f994c58db2d7e6e3f60.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/knowledge/{id}'
 */
updateefc4267b55b31f994c58db2d7e6e3f60.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/knowledge/{id}'
 */
    const updateefc4267b55b31f994c58db2d7e6e3f60Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateefc4267b55b31f994c58db2d7e6e3f60.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/knowledge/{id}'
 */
        updateefc4267b55b31f994c58db2d7e6e3f60Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateefc4267b55b31f994c58db2d7e6e3f60.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateefc4267b55b31f994c58db2d7e6e3f60.form = updateefc4267b55b31f994c58db2d7e6e3f60Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/change-request/{id}'
 */
const update80857b20fe0b42fd05e4f7be8bd66bb4 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'put',
})

update80857b20fe0b42fd05e4f7be8bd66bb4.definition = {
    methods: ["put"],
    url: '/change-request/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/change-request/{id}'
 */
update80857b20fe0b42fd05e4f7be8bd66bb4.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update80857b20fe0b42fd05e4f7be8bd66bb4.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/change-request/{id}'
 */
update80857b20fe0b42fd05e4f7be8bd66bb4.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/change-request/{id}'
 */
    const update80857b20fe0b42fd05e4f7be8bd66bb4Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update80857b20fe0b42fd05e4f7be8bd66bb4.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/change-request/{id}'
 */
        update80857b20fe0b42fd05e4f7be8bd66bb4Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update80857b20fe0b42fd05e4f7be8bd66bb4.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update80857b20fe0b42fd05e4f7be8bd66bb4.form = update80857b20fe0b42fd05e4f7be8bd66bb4Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
const updatea96cccd198d78cbd5db454f9f981240c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatea96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'put',
})

updatea96cccd198d78cbd5db454f9f981240c.definition = {
    methods: ["put"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
updatea96cccd198d78cbd5db454f9f981240c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updatea96cccd198d78cbd5db454f9f981240c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
updatea96cccd198d78cbd5db454f9f981240c.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatea96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
    const updatea96cccd198d78cbd5db454f9f981240cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updatea96cccd198d78cbd5db454f9f981240c.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/context-issue/{id}'
 */
        updatea96cccd198d78cbd5db454f9f981240cForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updatea96cccd198d78cbd5db454f9f981240c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updatea96cccd198d78cbd5db454f9f981240c.form = updatea96cccd198d78cbd5db454f9f981240cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/interested-party/{id}'
 */
const update340a88654a6d180685ff43fde2a9700c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'put',
})

update340a88654a6d180685ff43fde2a9700c.definition = {
    methods: ["put"],
    url: '/interested-party/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/interested-party/{id}'
 */
update340a88654a6d180685ff43fde2a9700c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update340a88654a6d180685ff43fde2a9700c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/interested-party/{id}'
 */
update340a88654a6d180685ff43fde2a9700c.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/interested-party/{id}'
 */
    const update340a88654a6d180685ff43fde2a9700cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update340a88654a6d180685ff43fde2a9700c.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/interested-party/{id}'
 */
        update340a88654a6d180685ff43fde2a9700cForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update340a88654a6d180685ff43fde2a9700c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update340a88654a6d180685ff43fde2a9700c.form = update340a88654a6d180685ff43fde2a9700cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/process/{id}'
 */
const update724edcb05f3edba972e792e7fb0cb113 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'put',
})

update724edcb05f3edba972e792e7fb0cb113.definition = {
    methods: ["put"],
    url: '/process/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/process/{id}'
 */
update724edcb05f3edba972e792e7fb0cb113.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update724edcb05f3edba972e792e7fb0cb113.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/process/{id}'
 */
update724edcb05f3edba972e792e7fb0cb113.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/process/{id}'
 */
    const update724edcb05f3edba972e792e7fb0cb113Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update724edcb05f3edba972e792e7fb0cb113.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/process/{id}'
 */
        update724edcb05f3edba972e792e7fb0cb113Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update724edcb05f3edba972e792e7fb0cb113.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update724edcb05f3edba972e792e7fb0cb113.form = update724edcb05f3edba972e792e7fb0cb113Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-plan/{id}'
 */
const updateeb71a434cb1edb0ba3111c05661e76a8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'put',
})

updateeb71a434cb1edb0ba3111c05661e76a8.definition = {
    methods: ["put"],
    url: '/maintenance-plan/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-plan/{id}'
 */
updateeb71a434cb1edb0ba3111c05661e76a8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updateeb71a434cb1edb0ba3111c05661e76a8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-plan/{id}'
 */
updateeb71a434cb1edb0ba3111c05661e76a8.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-plan/{id}'
 */
    const updateeb71a434cb1edb0ba3111c05661e76a8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateeb71a434cb1edb0ba3111c05661e76a8.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-plan/{id}'
 */
        updateeb71a434cb1edb0ba3111c05661e76a8Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateeb71a434cb1edb0ba3111c05661e76a8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateeb71a434cb1edb0ba3111c05661e76a8.form = updateeb71a434cb1edb0ba3111c05661e76a8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-record/{id}'
 */
const updatecc939afe58af6138004a472147cf8e0f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatecc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'put',
})

updatecc939afe58af6138004a472147cf8e0f.definition = {
    methods: ["put"],
    url: '/maintenance-record/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-record/{id}'
 */
updatecc939afe58af6138004a472147cf8e0f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return updatecc939afe58af6138004a472147cf8e0f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-record/{id}'
 */
updatecc939afe58af6138004a472147cf8e0f.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatecc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-record/{id}'
 */
    const updatecc939afe58af6138004a472147cf8e0fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updatecc939afe58af6138004a472147cf8e0f.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/maintenance-record/{id}'
 */
        updatecc939afe58af6138004a472147cf8e0fForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updatecc939afe58af6138004a472147cf8e0f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updatecc939afe58af6138004a472147cf8e0f.form = updatecc939afe58af6138004a472147cf8e0fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/spare-part/{id}'
 */
const update32663872579a13fd6e071bad1e24b548 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'put',
})

update32663872579a13fd6e071bad1e24b548.definition = {
    methods: ["put"],
    url: '/spare-part/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/spare-part/{id}'
 */
update32663872579a13fd6e071bad1e24b548.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update32663872579a13fd6e071bad1e24b548.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/spare-part/{id}'
 */
update32663872579a13fd6e071bad1e24b548.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/spare-part/{id}'
 */
    const update32663872579a13fd6e071bad1e24b548Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update32663872579a13fd6e071bad1e24b548.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/spare-part/{id}'
 */
        update32663872579a13fd6e071bad1e24b548Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update32663872579a13fd6e071bad1e24b548.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update32663872579a13fd6e071bad1e24b548.form = update32663872579a13fd6e071bad1e24b548Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea/{id}'
 */
const update72927eae8769234d07a0eb9ed083226f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'put',
})

update72927eae8769234d07a0eb9ed083226f.definition = {
    methods: ["put"],
    url: '/fmea/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea/{id}'
 */
update72927eae8769234d07a0eb9ed083226f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update72927eae8769234d07a0eb9ed083226f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea/{id}'
 */
update72927eae8769234d07a0eb9ed083226f.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea/{id}'
 */
    const update72927eae8769234d07a0eb9ed083226fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update72927eae8769234d07a0eb9ed083226f.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea/{id}'
 */
        update72927eae8769234d07a0eb9ed083226fForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update72927eae8769234d07a0eb9ed083226f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update72927eae8769234d07a0eb9ed083226f.form = update72927eae8769234d07a0eb9ed083226fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea-item/{id}'
 */
const update2ad77b7f23b5d9f9df23c96e515fb413 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'put',
})

update2ad77b7f23b5d9f9df23c96e515fb413.definition = {
    methods: ["put"],
    url: '/fmea-item/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea-item/{id}'
 */
update2ad77b7f23b5d9f9df23c96e515fb413.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update2ad77b7f23b5d9f9df23c96e515fb413.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea-item/{id}'
 */
update2ad77b7f23b5d9f9df23c96e515fb413.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea-item/{id}'
 */
    const update2ad77b7f23b5d9f9df23c96e515fb413Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update2ad77b7f23b5d9f9df23c96e515fb413.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/fmea-item/{id}'
 */
        update2ad77b7f23b5d9f9df23c96e515fb413Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update2ad77b7f23b5d9f9df23c96e515fb413.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update2ad77b7f23b5d9f9df23c96e515fb413.form = update2ad77b7f23b5d9f9df23c96e515fb413Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
 */
const update4f1a9413c8e74f404e62d7bf61947ba2 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'put',
})

update4f1a9413c8e74f404e62d7bf61947ba2.definition = {
    methods: ["put"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
 */
update4f1a9413c8e74f404e62d7bf61947ba2.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update4f1a9413c8e74f404e62d7bf61947ba2.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
 */
update4f1a9413c8e74f404e62d7bf61947ba2.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
 */
    const update4f1a9413c8e74f404e62d7bf61947ba2Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update4f1a9413c8e74f404e62d7bf61947ba2.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/customer-survey/{id}'
 */
        update4f1a9413c8e74f404e62d7bf61947ba2Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update4f1a9413c8e74f404e62d7bf61947ba2.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update4f1a9413c8e74f404e62d7bf61947ba2.form = update4f1a9413c8e74f404e62d7bf61947ba2Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/msa-study/{id}'
 */
const update34dd1ec6a0db9195fffa5cc0c9df7b6e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'put',
})

update34dd1ec6a0db9195fffa5cc0c9df7b6e.definition = {
    methods: ["put"],
    url: '/msa-study/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/msa-study/{id}'
 */
update34dd1ec6a0db9195fffa5cc0c9df7b6e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update34dd1ec6a0db9195fffa5cc0c9df7b6e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/msa-study/{id}'
 */
update34dd1ec6a0db9195fffa5cc0c9df7b6e.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/msa-study/{id}'
 */
    const update34dd1ec6a0db9195fffa5cc0c9df7b6eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/msa-study/{id}'
 */
        update34dd1ec6a0db9195fffa5cc0c9df7b6eForm.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update34dd1ec6a0db9195fffa5cc0c9df7b6e.form = update34dd1ec6a0db9195fffa5cc0c9df7b6eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/production-lot/{id}'
 */
const update0b6a73dfb8d71f0885b6f465ff267df5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'put',
})

update0b6a73dfb8d71f0885b6f465ff267df5.definition = {
    methods: ["put"],
    url: '/production-lot/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/production-lot/{id}'
 */
update0b6a73dfb8d71f0885b6f465ff267df5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return update0b6a73dfb8d71f0885b6f465ff267df5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/production-lot/{id}'
 */
update0b6a73dfb8d71f0885b6f465ff267df5.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/production-lot/{id}'
 */
    const update0b6a73dfb8d71f0885b6f465ff267df5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update0b6a73dfb8d71f0885b6f465ff267df5.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::update
 * @see app/Http/Controllers/Register/RegisterController.php:100
 * @route '/production-lot/{id}'
 */
        update0b6a73dfb8d71f0885b6f465ff267df5Form.put = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update0b6a73dfb8d71f0885b6f465ff267df5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update0b6a73dfb8d71f0885b6f465ff267df5.form = update0b6a73dfb8d71f0885b6f465ff267df5Form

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
    '/environmental-aspect/{id}': update7800afb0fa899a680bd9481b5c9c5973,
    '/waste/{id}': update1877a899304081da30e4eae2c2f24297,
    '/consumption/{id}': update321e7d3f95b30f9295fbc4cff65b7b62,
    '/knowledge/{id}': updateefc4267b55b31f994c58db2d7e6e3f60,
    '/change-request/{id}': update80857b20fe0b42fd05e4f7be8bd66bb4,
    '/context-issue/{id}': updatea96cccd198d78cbd5db454f9f981240c,
    '/interested-party/{id}': update340a88654a6d180685ff43fde2a9700c,
    '/process/{id}': update724edcb05f3edba972e792e7fb0cb113,
    '/maintenance-plan/{id}': updateeb71a434cb1edb0ba3111c05661e76a8,
    '/maintenance-record/{id}': updatecc939afe58af6138004a472147cf8e0f,
    '/spare-part/{id}': update32663872579a13fd6e071bad1e24b548,
    '/fmea/{id}': update72927eae8769234d07a0eb9ed083226f,
    '/fmea-item/{id}': update2ad77b7f23b5d9f9df23c96e515fb413,
    '/customer-survey/{id}': update4f1a9413c8e74f404e62d7bf61947ba2,
    '/msa-study/{id}': update34dd1ec6a0db9195fffa5cc0c9df7b6e,
    '/production-lot/{id}': update0b6a73dfb8d71f0885b6f465ff267df5,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/legal-requirement/{id}'
 */
destroy34727aa48d9e1fb4032e82206c4ec85b.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy34727aa48d9e1fb4032e82206c4ec85b.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/ohs-incident/{id}'
 */
destroy8addd3f9679ec893c6e3596623bfa742.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy8addd3f9679ec893c6e3596623bfa742.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/ohs-risk-assessment/{id}'
 */
destroyfc2c2f25b4ebc519e053c4e8f20308a5.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2c2f25b4ebc519e053c4e8f20308a5.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/ppe/{id}'
 */
destroy287a75c9ae515cdb8da09bbfaff79ba0.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy287a75c9ae515cdb8da09bbfaff79ba0.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/health-examination/{id}'
 */
destroyfc2bc62ad9605385f450cc9c942fa7d8.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyfc2bc62ad9605385f450cc9c942fa7d8.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/emergency-drill/{id}'
 */
destroy2217a90165f24cafad180273bfb2199a.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy2217a90165f24cafad180273bfb2199a.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
 * @see app/Http/Controllers/Register/RegisterController.php:117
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
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/environmental-aspect/{id}'
 */
const destroy7800afb0fa899a680bd9481b5c9c5973 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'delete',
})

destroy7800afb0fa899a680bd9481b5c9c5973.definition = {
    methods: ["delete"],
    url: '/environmental-aspect/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/environmental-aspect/{id}'
 */
destroy7800afb0fa899a680bd9481b5c9c5973.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy7800afb0fa899a680bd9481b5c9c5973.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/environmental-aspect/{id}'
 */
destroy7800afb0fa899a680bd9481b5c9c5973.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy7800afb0fa899a680bd9481b5c9c5973.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/environmental-aspect/{id}'
 */
    const destroy7800afb0fa899a680bd9481b5c9c5973Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy7800afb0fa899a680bd9481b5c9c5973.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/environmental-aspect/{id}'
 */
        destroy7800afb0fa899a680bd9481b5c9c5973Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy7800afb0fa899a680bd9481b5c9c5973.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy7800afb0fa899a680bd9481b5c9c5973.form = destroy7800afb0fa899a680bd9481b5c9c5973Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/waste/{id}'
 */
const destroy1877a899304081da30e4eae2c2f24297 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'delete',
})

destroy1877a899304081da30e4eae2c2f24297.definition = {
    methods: ["delete"],
    url: '/waste/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/waste/{id}'
 */
destroy1877a899304081da30e4eae2c2f24297.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy1877a899304081da30e4eae2c2f24297.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/waste/{id}'
 */
destroy1877a899304081da30e4eae2c2f24297.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy1877a899304081da30e4eae2c2f24297.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/waste/{id}'
 */
    const destroy1877a899304081da30e4eae2c2f24297Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy1877a899304081da30e4eae2c2f24297.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/waste/{id}'
 */
        destroy1877a899304081da30e4eae2c2f24297Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy1877a899304081da30e4eae2c2f24297.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy1877a899304081da30e4eae2c2f24297.form = destroy1877a899304081da30e4eae2c2f24297Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/consumption/{id}'
 */
const destroy321e7d3f95b30f9295fbc4cff65b7b62 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'delete',
})

destroy321e7d3f95b30f9295fbc4cff65b7b62.definition = {
    methods: ["delete"],
    url: '/consumption/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/consumption/{id}'
 */
destroy321e7d3f95b30f9295fbc4cff65b7b62.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy321e7d3f95b30f9295fbc4cff65b7b62.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/consumption/{id}'
 */
destroy321e7d3f95b30f9295fbc4cff65b7b62.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy321e7d3f95b30f9295fbc4cff65b7b62.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/consumption/{id}'
 */
    const destroy321e7d3f95b30f9295fbc4cff65b7b62Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy321e7d3f95b30f9295fbc4cff65b7b62.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/consumption/{id}'
 */
        destroy321e7d3f95b30f9295fbc4cff65b7b62Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy321e7d3f95b30f9295fbc4cff65b7b62.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy321e7d3f95b30f9295fbc4cff65b7b62.form = destroy321e7d3f95b30f9295fbc4cff65b7b62Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/knowledge/{id}'
 */
const destroyefc4267b55b31f994c58db2d7e6e3f60 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'delete',
})

destroyefc4267b55b31f994c58db2d7e6e3f60.definition = {
    methods: ["delete"],
    url: '/knowledge/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/knowledge/{id}'
 */
destroyefc4267b55b31f994c58db2d7e6e3f60.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroyefc4267b55b31f994c58db2d7e6e3f60.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/knowledge/{id}'
 */
destroyefc4267b55b31f994c58db2d7e6e3f60.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyefc4267b55b31f994c58db2d7e6e3f60.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/knowledge/{id}'
 */
    const destroyefc4267b55b31f994c58db2d7e6e3f60Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyefc4267b55b31f994c58db2d7e6e3f60.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/knowledge/{id}'
 */
        destroyefc4267b55b31f994c58db2d7e6e3f60Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyefc4267b55b31f994c58db2d7e6e3f60.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyefc4267b55b31f994c58db2d7e6e3f60.form = destroyefc4267b55b31f994c58db2d7e6e3f60Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/change-request/{id}'
 */
const destroy80857b20fe0b42fd05e4f7be8bd66bb4 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'delete',
})

destroy80857b20fe0b42fd05e4f7be8bd66bb4.definition = {
    methods: ["delete"],
    url: '/change-request/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/change-request/{id}'
 */
destroy80857b20fe0b42fd05e4f7be8bd66bb4.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy80857b20fe0b42fd05e4f7be8bd66bb4.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/change-request/{id}'
 */
destroy80857b20fe0b42fd05e4f7be8bd66bb4.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy80857b20fe0b42fd05e4f7be8bd66bb4.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/change-request/{id}'
 */
    const destroy80857b20fe0b42fd05e4f7be8bd66bb4Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy80857b20fe0b42fd05e4f7be8bd66bb4.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/change-request/{id}'
 */
        destroy80857b20fe0b42fd05e4f7be8bd66bb4Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy80857b20fe0b42fd05e4f7be8bd66bb4.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy80857b20fe0b42fd05e4f7be8bd66bb4.form = destroy80857b20fe0b42fd05e4f7be8bd66bb4Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
const destroya96cccd198d78cbd5db454f9f981240c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroya96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'delete',
})

destroya96cccd198d78cbd5db454f9f981240c.definition = {
    methods: ["delete"],
    url: '/context-issue/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
destroya96cccd198d78cbd5db454f9f981240c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroya96cccd198d78cbd5db454f9f981240c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
destroya96cccd198d78cbd5db454f9f981240c.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroya96cccd198d78cbd5db454f9f981240c.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
    const destroya96cccd198d78cbd5db454f9f981240cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroya96cccd198d78cbd5db454f9f981240c.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/context-issue/{id}'
 */
        destroya96cccd198d78cbd5db454f9f981240cForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroya96cccd198d78cbd5db454f9f981240c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroya96cccd198d78cbd5db454f9f981240c.form = destroya96cccd198d78cbd5db454f9f981240cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/interested-party/{id}'
 */
const destroy340a88654a6d180685ff43fde2a9700c = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'delete',
})

destroy340a88654a6d180685ff43fde2a9700c.definition = {
    methods: ["delete"],
    url: '/interested-party/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/interested-party/{id}'
 */
destroy340a88654a6d180685ff43fde2a9700c.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy340a88654a6d180685ff43fde2a9700c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/interested-party/{id}'
 */
destroy340a88654a6d180685ff43fde2a9700c.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy340a88654a6d180685ff43fde2a9700c.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/interested-party/{id}'
 */
    const destroy340a88654a6d180685ff43fde2a9700cForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy340a88654a6d180685ff43fde2a9700c.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/interested-party/{id}'
 */
        destroy340a88654a6d180685ff43fde2a9700cForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy340a88654a6d180685ff43fde2a9700c.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy340a88654a6d180685ff43fde2a9700c.form = destroy340a88654a6d180685ff43fde2a9700cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/process/{id}'
 */
const destroy724edcb05f3edba972e792e7fb0cb113 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'delete',
})

destroy724edcb05f3edba972e792e7fb0cb113.definition = {
    methods: ["delete"],
    url: '/process/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/process/{id}'
 */
destroy724edcb05f3edba972e792e7fb0cb113.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy724edcb05f3edba972e792e7fb0cb113.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/process/{id}'
 */
destroy724edcb05f3edba972e792e7fb0cb113.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy724edcb05f3edba972e792e7fb0cb113.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/process/{id}'
 */
    const destroy724edcb05f3edba972e792e7fb0cb113Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy724edcb05f3edba972e792e7fb0cb113.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/process/{id}'
 */
        destroy724edcb05f3edba972e792e7fb0cb113Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy724edcb05f3edba972e792e7fb0cb113.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy724edcb05f3edba972e792e7fb0cb113.form = destroy724edcb05f3edba972e792e7fb0cb113Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-plan/{id}'
 */
const destroyeb71a434cb1edb0ba3111c05661e76a8 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'delete',
})

destroyeb71a434cb1edb0ba3111c05661e76a8.definition = {
    methods: ["delete"],
    url: '/maintenance-plan/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-plan/{id}'
 */
destroyeb71a434cb1edb0ba3111c05661e76a8.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroyeb71a434cb1edb0ba3111c05661e76a8.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-plan/{id}'
 */
destroyeb71a434cb1edb0ba3111c05661e76a8.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyeb71a434cb1edb0ba3111c05661e76a8.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-plan/{id}'
 */
    const destroyeb71a434cb1edb0ba3111c05661e76a8Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyeb71a434cb1edb0ba3111c05661e76a8.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-plan/{id}'
 */
        destroyeb71a434cb1edb0ba3111c05661e76a8Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyeb71a434cb1edb0ba3111c05661e76a8.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyeb71a434cb1edb0ba3111c05661e76a8.form = destroyeb71a434cb1edb0ba3111c05661e76a8Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-record/{id}'
 */
const destroycc939afe58af6138004a472147cf8e0f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroycc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'delete',
})

destroycc939afe58af6138004a472147cf8e0f.definition = {
    methods: ["delete"],
    url: '/maintenance-record/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-record/{id}'
 */
destroycc939afe58af6138004a472147cf8e0f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroycc939afe58af6138004a472147cf8e0f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-record/{id}'
 */
destroycc939afe58af6138004a472147cf8e0f.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroycc939afe58af6138004a472147cf8e0f.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-record/{id}'
 */
    const destroycc939afe58af6138004a472147cf8e0fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroycc939afe58af6138004a472147cf8e0f.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/maintenance-record/{id}'
 */
        destroycc939afe58af6138004a472147cf8e0fForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroycc939afe58af6138004a472147cf8e0f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroycc939afe58af6138004a472147cf8e0f.form = destroycc939afe58af6138004a472147cf8e0fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/spare-part/{id}'
 */
const destroy32663872579a13fd6e071bad1e24b548 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'delete',
})

destroy32663872579a13fd6e071bad1e24b548.definition = {
    methods: ["delete"],
    url: '/spare-part/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/spare-part/{id}'
 */
destroy32663872579a13fd6e071bad1e24b548.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy32663872579a13fd6e071bad1e24b548.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/spare-part/{id}'
 */
destroy32663872579a13fd6e071bad1e24b548.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy32663872579a13fd6e071bad1e24b548.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/spare-part/{id}'
 */
    const destroy32663872579a13fd6e071bad1e24b548Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy32663872579a13fd6e071bad1e24b548.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/spare-part/{id}'
 */
        destroy32663872579a13fd6e071bad1e24b548Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy32663872579a13fd6e071bad1e24b548.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy32663872579a13fd6e071bad1e24b548.form = destroy32663872579a13fd6e071bad1e24b548Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea/{id}'
 */
const destroy72927eae8769234d07a0eb9ed083226f = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'delete',
})

destroy72927eae8769234d07a0eb9ed083226f.definition = {
    methods: ["delete"],
    url: '/fmea/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea/{id}'
 */
destroy72927eae8769234d07a0eb9ed083226f.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy72927eae8769234d07a0eb9ed083226f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea/{id}'
 */
destroy72927eae8769234d07a0eb9ed083226f.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy72927eae8769234d07a0eb9ed083226f.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea/{id}'
 */
    const destroy72927eae8769234d07a0eb9ed083226fForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy72927eae8769234d07a0eb9ed083226f.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea/{id}'
 */
        destroy72927eae8769234d07a0eb9ed083226fForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy72927eae8769234d07a0eb9ed083226f.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy72927eae8769234d07a0eb9ed083226f.form = destroy72927eae8769234d07a0eb9ed083226fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea-item/{id}'
 */
const destroy2ad77b7f23b5d9f9df23c96e515fb413 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'delete',
})

destroy2ad77b7f23b5d9f9df23c96e515fb413.definition = {
    methods: ["delete"],
    url: '/fmea-item/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea-item/{id}'
 */
destroy2ad77b7f23b5d9f9df23c96e515fb413.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy2ad77b7f23b5d9f9df23c96e515fb413.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea-item/{id}'
 */
destroy2ad77b7f23b5d9f9df23c96e515fb413.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy2ad77b7f23b5d9f9df23c96e515fb413.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea-item/{id}'
 */
    const destroy2ad77b7f23b5d9f9df23c96e515fb413Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy2ad77b7f23b5d9f9df23c96e515fb413.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/fmea-item/{id}'
 */
        destroy2ad77b7f23b5d9f9df23c96e515fb413Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy2ad77b7f23b5d9f9df23c96e515fb413.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy2ad77b7f23b5d9f9df23c96e515fb413.form = destroy2ad77b7f23b5d9f9df23c96e515fb413Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
 */
const destroy4f1a9413c8e74f404e62d7bf61947ba2 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'delete',
})

destroy4f1a9413c8e74f404e62d7bf61947ba2.definition = {
    methods: ["delete"],
    url: '/customer-survey/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
 */
destroy4f1a9413c8e74f404e62d7bf61947ba2.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy4f1a9413c8e74f404e62d7bf61947ba2.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
 */
destroy4f1a9413c8e74f404e62d7bf61947ba2.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy4f1a9413c8e74f404e62d7bf61947ba2.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
 */
    const destroy4f1a9413c8e74f404e62d7bf61947ba2Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy4f1a9413c8e74f404e62d7bf61947ba2.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/customer-survey/{id}'
 */
        destroy4f1a9413c8e74f404e62d7bf61947ba2Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy4f1a9413c8e74f404e62d7bf61947ba2.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy4f1a9413c8e74f404e62d7bf61947ba2.form = destroy4f1a9413c8e74f404e62d7bf61947ba2Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/msa-study/{id}'
 */
const destroy34dd1ec6a0db9195fffa5cc0c9df7b6e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'delete',
})

destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.definition = {
    methods: ["delete"],
    url: '/msa-study/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/msa-study/{id}'
 */
destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/msa-study/{id}'
 */
destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/msa-study/{id}'
 */
    const destroy34dd1ec6a0db9195fffa5cc0c9df7b6eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/msa-study/{id}'
 */
        destroy34dd1ec6a0db9195fffa5cc0c9df7b6eForm.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy34dd1ec6a0db9195fffa5cc0c9df7b6e.form = destroy34dd1ec6a0db9195fffa5cc0c9df7b6eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/production-lot/{id}'
 */
const destroy0b6a73dfb8d71f0885b6f465ff267df5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'delete',
})

destroy0b6a73dfb8d71f0885b6f465ff267df5.definition = {
    methods: ["delete"],
    url: '/production-lot/{id}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/production-lot/{id}'
 */
destroy0b6a73dfb8d71f0885b6f465ff267df5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return destroy0b6a73dfb8d71f0885b6f465ff267df5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/production-lot/{id}'
 */
destroy0b6a73dfb8d71f0885b6f465ff267df5.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy0b6a73dfb8d71f0885b6f465ff267df5.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/production-lot/{id}'
 */
    const destroy0b6a73dfb8d71f0885b6f465ff267df5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy0b6a73dfb8d71f0885b6f465ff267df5.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::destroy
 * @see app/Http/Controllers/Register/RegisterController.php:117
 * @route '/production-lot/{id}'
 */
        destroy0b6a73dfb8d71f0885b6f465ff267df5Form.delete = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy0b6a73dfb8d71f0885b6f465ff267df5.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy0b6a73dfb8d71f0885b6f465ff267df5.form = destroy0b6a73dfb8d71f0885b6f465ff267df5Form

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
    '/environmental-aspect/{id}': destroy7800afb0fa899a680bd9481b5c9c5973,
    '/waste/{id}': destroy1877a899304081da30e4eae2c2f24297,
    '/consumption/{id}': destroy321e7d3f95b30f9295fbc4cff65b7b62,
    '/knowledge/{id}': destroyefc4267b55b31f994c58db2d7e6e3f60,
    '/change-request/{id}': destroy80857b20fe0b42fd05e4f7be8bd66bb4,
    '/context-issue/{id}': destroya96cccd198d78cbd5db454f9f981240c,
    '/interested-party/{id}': destroy340a88654a6d180685ff43fde2a9700c,
    '/process/{id}': destroy724edcb05f3edba972e792e7fb0cb113,
    '/maintenance-plan/{id}': destroyeb71a434cb1edb0ba3111c05661e76a8,
    '/maintenance-record/{id}': destroycc939afe58af6138004a472147cf8e0f,
    '/spare-part/{id}': destroy32663872579a13fd6e071bad1e24b548,
    '/fmea/{id}': destroy72927eae8769234d07a0eb9ed083226f,
    '/fmea-item/{id}': destroy2ad77b7f23b5d9f9df23c96e515fb413,
    '/customer-survey/{id}': destroy4f1a9413c8e74f404e62d7bf61947ba2,
    '/msa-study/{id}': destroy34dd1ec6a0db9195fffa5cc0c9df7b6e,
    '/production-lot/{id}': destroy0b6a73dfb8d71f0885b6f465ff267df5,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/legal-requirement/{id}/capa'
 */
raiseCapa12298dbe4330b76f45e2c57e55d1ce73.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/legal-requirement/{id}/capa'
 */
    const raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/legal-requirement/{id}/capa'
 */
        raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa12298dbe4330b76f45e2c57e55d1ce73.url(args, options),
            method: 'post',
        })
    
    raiseCapa12298dbe4330b76f45e2c57e55d1ce73.form = raiseCapa12298dbe4330b76f45e2c57e55d1ce73Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-incident/{id}/capa'
 */
raiseCapa771b198b62ea899adedbfcb912bf0ce6.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-incident/{id}/capa'
 */
    const raiseCapa771b198b62ea899adedbfcb912bf0ce6Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-incident/{id}/capa'
 */
        raiseCapa771b198b62ea899adedbfcb912bf0ce6Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa771b198b62ea899adedbfcb912bf0ce6.url(args, options),
            method: 'post',
        })
    
    raiseCapa771b198b62ea899adedbfcb912bf0ce6.form = raiseCapa771b198b62ea899adedbfcb912bf0ce6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-risk-assessment/{id}/capa'
 */
raiseCapa2cb58077f3ad390f3998672ad1966c08.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-risk-assessment/{id}/capa'
 */
    const raiseCapa2cb58077f3ad390f3998672ad1966c08Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ohs-risk-assessment/{id}/capa'
 */
        raiseCapa2cb58077f3ad390f3998672ad1966c08Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa2cb58077f3ad390f3998672ad1966c08.url(args, options),
            method: 'post',
        })
    
    raiseCapa2cb58077f3ad390f3998672ad1966c08.form = raiseCapa2cb58077f3ad390f3998672ad1966c08Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ppe/{id}/capa'
 */
raiseCapa683791cfaae98964dcf73e11df916c75.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ppe/{id}/capa'
 */
    const raiseCapa683791cfaae98964dcf73e11df916c75Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/ppe/{id}/capa'
 */
        raiseCapa683791cfaae98964dcf73e11df916c75Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa683791cfaae98964dcf73e11df916c75.url(args, options),
            method: 'post',
        })
    
    raiseCapa683791cfaae98964dcf73e11df916c75.form = raiseCapa683791cfaae98964dcf73e11df916c75Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/health-examination/{id}/capa'
 */
raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/health-examination/{id}/capa'
 */
    const raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/health-examination/{id}/capa'
 */
        raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.url(args, options),
            method: 'post',
        })
    
    raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87e.form = raiseCapaaa0b1bfc14574ce387cbd88a9e3ec87eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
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
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/emergency-drill/{id}/capa'
 */
raiseCapadc759d7d175fa7f880d90fa2a1e0321b.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/emergency-drill/{id}/capa'
 */
    const raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/emergency-drill/{id}/capa'
 */
        raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapadc759d7d175fa7f880d90fa2a1e0321b.url(args, options),
            method: 'post',
        })
    
    raiseCapadc759d7d175fa7f880d90fa2a1e0321b.form = raiseCapadc759d7d175fa7f880d90fa2a1e0321bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/environmental-aspect/{id}/capa'
 */
const raiseCapa8ea48fa854cafb506ce757f8a5bf1d13 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.url(args, options),
    method: 'post',
})

raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.definition = {
    methods: ["post"],
    url: '/environmental-aspect/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/environmental-aspect/{id}/capa'
 */
raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/environmental-aspect/{id}/capa'
 */
raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/environmental-aspect/{id}/capa'
 */
    const raiseCapa8ea48fa854cafb506ce757f8a5bf1d13Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/environmental-aspect/{id}/capa'
 */
        raiseCapa8ea48fa854cafb506ce757f8a5bf1d13Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.url(args, options),
            method: 'post',
        })
    
    raiseCapa8ea48fa854cafb506ce757f8a5bf1d13.form = raiseCapa8ea48fa854cafb506ce757f8a5bf1d13Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/waste/{id}/capa'
 */
const raiseCapaebc3a73195d9501db64b05d9aecd6489 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaebc3a73195d9501db64b05d9aecd6489.url(args, options),
    method: 'post',
})

raiseCapaebc3a73195d9501db64b05d9aecd6489.definition = {
    methods: ["post"],
    url: '/waste/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/waste/{id}/capa'
 */
raiseCapaebc3a73195d9501db64b05d9aecd6489.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapaebc3a73195d9501db64b05d9aecd6489.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/waste/{id}/capa'
 */
raiseCapaebc3a73195d9501db64b05d9aecd6489.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaebc3a73195d9501db64b05d9aecd6489.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/waste/{id}/capa'
 */
    const raiseCapaebc3a73195d9501db64b05d9aecd6489Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapaebc3a73195d9501db64b05d9aecd6489.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/waste/{id}/capa'
 */
        raiseCapaebc3a73195d9501db64b05d9aecd6489Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapaebc3a73195d9501db64b05d9aecd6489.url(args, options),
            method: 'post',
        })
    
    raiseCapaebc3a73195d9501db64b05d9aecd6489.form = raiseCapaebc3a73195d9501db64b05d9aecd6489Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/consumption/{id}/capa'
 */
const raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.url(args, options),
    method: 'post',
})

raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.definition = {
    methods: ["post"],
    url: '/consumption/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/consumption/{id}/capa'
 */
raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/consumption/{id}/capa'
 */
raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/consumption/{id}/capa'
 */
    const raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/consumption/{id}/capa'
 */
        raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.url(args, options),
            method: 'post',
        })
    
    raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6.form = raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/knowledge/{id}/capa'
 */
const raiseCapa581e8a6cc6e54da488b0f6a33211c49b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa581e8a6cc6e54da488b0f6a33211c49b.url(args, options),
    method: 'post',
})

raiseCapa581e8a6cc6e54da488b0f6a33211c49b.definition = {
    methods: ["post"],
    url: '/knowledge/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/knowledge/{id}/capa'
 */
raiseCapa581e8a6cc6e54da488b0f6a33211c49b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa581e8a6cc6e54da488b0f6a33211c49b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/knowledge/{id}/capa'
 */
raiseCapa581e8a6cc6e54da488b0f6a33211c49b.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa581e8a6cc6e54da488b0f6a33211c49b.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/knowledge/{id}/capa'
 */
    const raiseCapa581e8a6cc6e54da488b0f6a33211c49bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa581e8a6cc6e54da488b0f6a33211c49b.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/knowledge/{id}/capa'
 */
        raiseCapa581e8a6cc6e54da488b0f6a33211c49bForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa581e8a6cc6e54da488b0f6a33211c49b.url(args, options),
            method: 'post',
        })
    
    raiseCapa581e8a6cc6e54da488b0f6a33211c49b.form = raiseCapa581e8a6cc6e54da488b0f6a33211c49bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/change-request/{id}/capa'
 */
const raiseCapa720f3424e360ba6c9cff45dcf74a919e = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa720f3424e360ba6c9cff45dcf74a919e.url(args, options),
    method: 'post',
})

raiseCapa720f3424e360ba6c9cff45dcf74a919e.definition = {
    methods: ["post"],
    url: '/change-request/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/change-request/{id}/capa'
 */
raiseCapa720f3424e360ba6c9cff45dcf74a919e.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa720f3424e360ba6c9cff45dcf74a919e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/change-request/{id}/capa'
 */
raiseCapa720f3424e360ba6c9cff45dcf74a919e.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa720f3424e360ba6c9cff45dcf74a919e.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/change-request/{id}/capa'
 */
    const raiseCapa720f3424e360ba6c9cff45dcf74a919eForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa720f3424e360ba6c9cff45dcf74a919e.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/change-request/{id}/capa'
 */
        raiseCapa720f3424e360ba6c9cff45dcf74a919eForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa720f3424e360ba6c9cff45dcf74a919e.url(args, options),
            method: 'post',
        })
    
    raiseCapa720f3424e360ba6c9cff45dcf74a919e.form = raiseCapa720f3424e360ba6c9cff45dcf74a919eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
const raiseCapa1d4b6b042e90cc97f9687174f7a75ede = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa1d4b6b042e90cc97f9687174f7a75ede.url(args, options),
    method: 'post',
})

raiseCapa1d4b6b042e90cc97f9687174f7a75ede.definition = {
    methods: ["post"],
    url: '/context-issue/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
raiseCapa1d4b6b042e90cc97f9687174f7a75ede.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa1d4b6b042e90cc97f9687174f7a75ede.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
raiseCapa1d4b6b042e90cc97f9687174f7a75ede.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa1d4b6b042e90cc97f9687174f7a75ede.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
    const raiseCapa1d4b6b042e90cc97f9687174f7a75edeForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa1d4b6b042e90cc97f9687174f7a75ede.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/context-issue/{id}/capa'
 */
        raiseCapa1d4b6b042e90cc97f9687174f7a75edeForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa1d4b6b042e90cc97f9687174f7a75ede.url(args, options),
            method: 'post',
        })
    
    raiseCapa1d4b6b042e90cc97f9687174f7a75ede.form = raiseCapa1d4b6b042e90cc97f9687174f7a75edeForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/interested-party/{id}/capa'
 */
const raiseCapa8281619b115a7cb9cb79db218ded1de1 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa8281619b115a7cb9cb79db218ded1de1.url(args, options),
    method: 'post',
})

raiseCapa8281619b115a7cb9cb79db218ded1de1.definition = {
    methods: ["post"],
    url: '/interested-party/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/interested-party/{id}/capa'
 */
raiseCapa8281619b115a7cb9cb79db218ded1de1.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa8281619b115a7cb9cb79db218ded1de1.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/interested-party/{id}/capa'
 */
raiseCapa8281619b115a7cb9cb79db218ded1de1.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa8281619b115a7cb9cb79db218ded1de1.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/interested-party/{id}/capa'
 */
    const raiseCapa8281619b115a7cb9cb79db218ded1de1Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa8281619b115a7cb9cb79db218ded1de1.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/interested-party/{id}/capa'
 */
        raiseCapa8281619b115a7cb9cb79db218ded1de1Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa8281619b115a7cb9cb79db218ded1de1.url(args, options),
            method: 'post',
        })
    
    raiseCapa8281619b115a7cb9cb79db218ded1de1.form = raiseCapa8281619b115a7cb9cb79db218ded1de1Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/process/{id}/capa'
 */
const raiseCapac5c84d6107c0c4f85389c910effc5427 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapac5c84d6107c0c4f85389c910effc5427.url(args, options),
    method: 'post',
})

raiseCapac5c84d6107c0c4f85389c910effc5427.definition = {
    methods: ["post"],
    url: '/process/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/process/{id}/capa'
 */
raiseCapac5c84d6107c0c4f85389c910effc5427.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapac5c84d6107c0c4f85389c910effc5427.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/process/{id}/capa'
 */
raiseCapac5c84d6107c0c4f85389c910effc5427.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapac5c84d6107c0c4f85389c910effc5427.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/process/{id}/capa'
 */
    const raiseCapac5c84d6107c0c4f85389c910effc5427Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapac5c84d6107c0c4f85389c910effc5427.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/process/{id}/capa'
 */
        raiseCapac5c84d6107c0c4f85389c910effc5427Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapac5c84d6107c0c4f85389c910effc5427.url(args, options),
            method: 'post',
        })
    
    raiseCapac5c84d6107c0c4f85389c910effc5427.form = raiseCapac5c84d6107c0c4f85389c910effc5427Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-plan/{id}/capa'
 */
const raiseCapae8ee88800e94de5a2d8a73ebaffbce7b = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.url(args, options),
    method: 'post',
})

raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.definition = {
    methods: ["post"],
    url: '/maintenance-plan/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-plan/{id}/capa'
 */
raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-plan/{id}/capa'
 */
raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-plan/{id}/capa'
 */
    const raiseCapae8ee88800e94de5a2d8a73ebaffbce7bForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-plan/{id}/capa'
 */
        raiseCapae8ee88800e94de5a2d8a73ebaffbce7bForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.url(args, options),
            method: 'post',
        })
    
    raiseCapae8ee88800e94de5a2d8a73ebaffbce7b.form = raiseCapae8ee88800e94de5a2d8a73ebaffbce7bForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-record/{id}/capa'
 */
const raiseCapadcb47e6033a849d4d0afa9c52a8875ba = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapadcb47e6033a849d4d0afa9c52a8875ba.url(args, options),
    method: 'post',
})

raiseCapadcb47e6033a849d4d0afa9c52a8875ba.definition = {
    methods: ["post"],
    url: '/maintenance-record/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-record/{id}/capa'
 */
raiseCapadcb47e6033a849d4d0afa9c52a8875ba.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapadcb47e6033a849d4d0afa9c52a8875ba.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-record/{id}/capa'
 */
raiseCapadcb47e6033a849d4d0afa9c52a8875ba.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapadcb47e6033a849d4d0afa9c52a8875ba.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-record/{id}/capa'
 */
    const raiseCapadcb47e6033a849d4d0afa9c52a8875baForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapadcb47e6033a849d4d0afa9c52a8875ba.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/maintenance-record/{id}/capa'
 */
        raiseCapadcb47e6033a849d4d0afa9c52a8875baForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapadcb47e6033a849d4d0afa9c52a8875ba.url(args, options),
            method: 'post',
        })
    
    raiseCapadcb47e6033a849d4d0afa9c52a8875ba.form = raiseCapadcb47e6033a849d4d0afa9c52a8875baForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/spare-part/{id}/capa'
 */
const raiseCapa4337f329089b2c1a8de0e05b608d1fb7 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa4337f329089b2c1a8de0e05b608d1fb7.url(args, options),
    method: 'post',
})

raiseCapa4337f329089b2c1a8de0e05b608d1fb7.definition = {
    methods: ["post"],
    url: '/spare-part/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/spare-part/{id}/capa'
 */
raiseCapa4337f329089b2c1a8de0e05b608d1fb7.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa4337f329089b2c1a8de0e05b608d1fb7.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/spare-part/{id}/capa'
 */
raiseCapa4337f329089b2c1a8de0e05b608d1fb7.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa4337f329089b2c1a8de0e05b608d1fb7.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/spare-part/{id}/capa'
 */
    const raiseCapa4337f329089b2c1a8de0e05b608d1fb7Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa4337f329089b2c1a8de0e05b608d1fb7.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/spare-part/{id}/capa'
 */
        raiseCapa4337f329089b2c1a8de0e05b608d1fb7Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa4337f329089b2c1a8de0e05b608d1fb7.url(args, options),
            method: 'post',
        })
    
    raiseCapa4337f329089b2c1a8de0e05b608d1fb7.form = raiseCapa4337f329089b2c1a8de0e05b608d1fb7Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea/{id}/capa'
 */
const raiseCapaddb48aa36f49816c53c5a9da6446dbff = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaddb48aa36f49816c53c5a9da6446dbff.url(args, options),
    method: 'post',
})

raiseCapaddb48aa36f49816c53c5a9da6446dbff.definition = {
    methods: ["post"],
    url: '/fmea/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea/{id}/capa'
 */
raiseCapaddb48aa36f49816c53c5a9da6446dbff.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapaddb48aa36f49816c53c5a9da6446dbff.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea/{id}/capa'
 */
raiseCapaddb48aa36f49816c53c5a9da6446dbff.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapaddb48aa36f49816c53c5a9da6446dbff.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea/{id}/capa'
 */
    const raiseCapaddb48aa36f49816c53c5a9da6446dbffForm = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapaddb48aa36f49816c53c5a9da6446dbff.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea/{id}/capa'
 */
        raiseCapaddb48aa36f49816c53c5a9da6446dbffForm.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapaddb48aa36f49816c53c5a9da6446dbff.url(args, options),
            method: 'post',
        })
    
    raiseCapaddb48aa36f49816c53c5a9da6446dbff.form = raiseCapaddb48aa36f49816c53c5a9da6446dbffForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea-item/{id}/capa'
 */
const raiseCapab141d9715dc698f5539165092feefea0 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapab141d9715dc698f5539165092feefea0.url(args, options),
    method: 'post',
})

raiseCapab141d9715dc698f5539165092feefea0.definition = {
    methods: ["post"],
    url: '/fmea-item/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea-item/{id}/capa'
 */
raiseCapab141d9715dc698f5539165092feefea0.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapab141d9715dc698f5539165092feefea0.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea-item/{id}/capa'
 */
raiseCapab141d9715dc698f5539165092feefea0.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapab141d9715dc698f5539165092feefea0.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea-item/{id}/capa'
 */
    const raiseCapab141d9715dc698f5539165092feefea0Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapab141d9715dc698f5539165092feefea0.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/fmea-item/{id}/capa'
 */
        raiseCapab141d9715dc698f5539165092feefea0Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapab141d9715dc698f5539165092feefea0.url(args, options),
            method: 'post',
        })
    
    raiseCapab141d9715dc698f5539165092feefea0.form = raiseCapab141d9715dc698f5539165092feefea0Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
const raiseCapa3b0357e1b733815f63b85e3196bb0782 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa3b0357e1b733815f63b85e3196bb0782.url(args, options),
    method: 'post',
})

raiseCapa3b0357e1b733815f63b85e3196bb0782.definition = {
    methods: ["post"],
    url: '/customer-survey/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
raiseCapa3b0357e1b733815f63b85e3196bb0782.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa3b0357e1b733815f63b85e3196bb0782.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
raiseCapa3b0357e1b733815f63b85e3196bb0782.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa3b0357e1b733815f63b85e3196bb0782.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
    const raiseCapa3b0357e1b733815f63b85e3196bb0782Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa3b0357e1b733815f63b85e3196bb0782.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/customer-survey/{id}/capa'
 */
        raiseCapa3b0357e1b733815f63b85e3196bb0782Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa3b0357e1b733815f63b85e3196bb0782.url(args, options),
            method: 'post',
        })
    
    raiseCapa3b0357e1b733815f63b85e3196bb0782.form = raiseCapa3b0357e1b733815f63b85e3196bb0782Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/msa-study/{id}/capa'
 */
const raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.url(args, options),
    method: 'post',
})

raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.definition = {
    methods: ["post"],
    url: '/msa-study/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/msa-study/{id}/capa'
 */
raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/msa-study/{id}/capa'
 */
raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/msa-study/{id}/capa'
 */
    const raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/msa-study/{id}/capa'
 */
        raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.url(args, options),
            method: 'post',
        })
    
    raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7.form = raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/production-lot/{id}/capa'
 */
const raiseCapa23446aade960707fa1122ff295c3d8b5 = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa23446aade960707fa1122ff295c3d8b5.url(args, options),
    method: 'post',
})

raiseCapa23446aade960707fa1122ff295c3d8b5.definition = {
    methods: ["post"],
    url: '/production-lot/{id}/capa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/production-lot/{id}/capa'
 */
raiseCapa23446aade960707fa1122ff295c3d8b5.url = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return raiseCapa23446aade960707fa1122ff295c3d8b5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/production-lot/{id}/capa'
 */
raiseCapa23446aade960707fa1122ff295c3d8b5.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: raiseCapa23446aade960707fa1122ff295c3d8b5.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/production-lot/{id}/capa'
 */
    const raiseCapa23446aade960707fa1122ff295c3d8b5Form = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: raiseCapa23446aade960707fa1122ff295c3d8b5.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::raiseCapa
 * @see app/Http/Controllers/Register/RegisterController.php:158
 * @route '/production-lot/{id}/capa'
 */
        raiseCapa23446aade960707fa1122ff295c3d8b5Form.post = (args: { id: string | number } | [id: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: raiseCapa23446aade960707fa1122ff295c3d8b5.url(args, options),
            method: 'post',
        })
    
    raiseCapa23446aade960707fa1122ff295c3d8b5.form = raiseCapa23446aade960707fa1122ff295c3d8b5Form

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
    '/environmental-aspect/{id}/capa': raiseCapa8ea48fa854cafb506ce757f8a5bf1d13,
    '/waste/{id}/capa': raiseCapaebc3a73195d9501db64b05d9aecd6489,
    '/consumption/{id}/capa': raiseCapaa30cf5e60c4a29d13dff74f3f5ad82f6,
    '/knowledge/{id}/capa': raiseCapa581e8a6cc6e54da488b0f6a33211c49b,
    '/change-request/{id}/capa': raiseCapa720f3424e360ba6c9cff45dcf74a919e,
    '/context-issue/{id}/capa': raiseCapa1d4b6b042e90cc97f9687174f7a75ede,
    '/interested-party/{id}/capa': raiseCapa8281619b115a7cb9cb79db218ded1de1,
    '/process/{id}/capa': raiseCapac5c84d6107c0c4f85389c910effc5427,
    '/maintenance-plan/{id}/capa': raiseCapae8ee88800e94de5a2d8a73ebaffbce7b,
    '/maintenance-record/{id}/capa': raiseCapadcb47e6033a849d4d0afa9c52a8875ba,
    '/spare-part/{id}/capa': raiseCapa4337f329089b2c1a8de0e05b608d1fb7,
    '/fmea/{id}/capa': raiseCapaddb48aa36f49816c53c5a9da6446dbff,
    '/fmea-item/{id}/capa': raiseCapab141d9715dc698f5539165092feefea0,
    '/customer-survey/{id}/capa': raiseCapa3b0357e1b733815f63b85e3196bb0782,
    '/msa-study/{id}/capa': raiseCapa00f9c5c0a35bea4e76f172dbe307b3a7,
    '/production-lot/{id}/capa': raiseCapa23446aade960707fa1122ff295c3d8b5,
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/legal-requirement/{id}/action/{action}'
 */
const actionb421703bbce65b0b073e422a9cdb969e = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionb421703bbce65b0b073e422a9cdb969e.url(args, options),
    method: 'post',
})

actionb421703bbce65b0b073e422a9cdb969e.definition = {
    methods: ["post"],
    url: '/legal-requirement/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/legal-requirement/{id}/action/{action}'
 */
actionb421703bbce65b0b073e422a9cdb969e.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actionb421703bbce65b0b073e422a9cdb969e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/legal-requirement/{id}/action/{action}'
 */
actionb421703bbce65b0b073e422a9cdb969e.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionb421703bbce65b0b073e422a9cdb969e.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/legal-requirement/{id}/action/{action}'
 */
    const actionb421703bbce65b0b073e422a9cdb969eForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actionb421703bbce65b0b073e422a9cdb969e.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/legal-requirement/{id}/action/{action}'
 */
        actionb421703bbce65b0b073e422a9cdb969eForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actionb421703bbce65b0b073e422a9cdb969e.url(args, options),
            method: 'post',
        })
    
    actionb421703bbce65b0b073e422a9cdb969e.form = actionb421703bbce65b0b073e422a9cdb969eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-incident/{id}/action/{action}'
 */
const actionea7dfe835179ecb5f68fa6a56924b364 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionea7dfe835179ecb5f68fa6a56924b364.url(args, options),
    method: 'post',
})

actionea7dfe835179ecb5f68fa6a56924b364.definition = {
    methods: ["post"],
    url: '/ohs-incident/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-incident/{id}/action/{action}'
 */
actionea7dfe835179ecb5f68fa6a56924b364.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actionea7dfe835179ecb5f68fa6a56924b364.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-incident/{id}/action/{action}'
 */
actionea7dfe835179ecb5f68fa6a56924b364.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionea7dfe835179ecb5f68fa6a56924b364.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-incident/{id}/action/{action}'
 */
    const actionea7dfe835179ecb5f68fa6a56924b364Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actionea7dfe835179ecb5f68fa6a56924b364.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-incident/{id}/action/{action}'
 */
        actionea7dfe835179ecb5f68fa6a56924b364Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actionea7dfe835179ecb5f68fa6a56924b364.url(args, options),
            method: 'post',
        })
    
    actionea7dfe835179ecb5f68fa6a56924b364.form = actionea7dfe835179ecb5f68fa6a56924b364Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-risk-assessment/{id}/action/{action}'
 */
const actionfbe97983878516dc275bf416d0fd7e88 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionfbe97983878516dc275bf416d0fd7e88.url(args, options),
    method: 'post',
})

actionfbe97983878516dc275bf416d0fd7e88.definition = {
    methods: ["post"],
    url: '/ohs-risk-assessment/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-risk-assessment/{id}/action/{action}'
 */
actionfbe97983878516dc275bf416d0fd7e88.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actionfbe97983878516dc275bf416d0fd7e88.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-risk-assessment/{id}/action/{action}'
 */
actionfbe97983878516dc275bf416d0fd7e88.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionfbe97983878516dc275bf416d0fd7e88.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-risk-assessment/{id}/action/{action}'
 */
    const actionfbe97983878516dc275bf416d0fd7e88Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actionfbe97983878516dc275bf416d0fd7e88.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ohs-risk-assessment/{id}/action/{action}'
 */
        actionfbe97983878516dc275bf416d0fd7e88Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actionfbe97983878516dc275bf416d0fd7e88.url(args, options),
            method: 'post',
        })
    
    actionfbe97983878516dc275bf416d0fd7e88.form = actionfbe97983878516dc275bf416d0fd7e88Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ppe/{id}/action/{action}'
 */
const action170d4d968d2b9c9b19b3a3c46c249a07 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action170d4d968d2b9c9b19b3a3c46c249a07.url(args, options),
    method: 'post',
})

action170d4d968d2b9c9b19b3a3c46c249a07.definition = {
    methods: ["post"],
    url: '/ppe/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ppe/{id}/action/{action}'
 */
action170d4d968d2b9c9b19b3a3c46c249a07.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action170d4d968d2b9c9b19b3a3c46c249a07.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ppe/{id}/action/{action}'
 */
action170d4d968d2b9c9b19b3a3c46c249a07.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action170d4d968d2b9c9b19b3a3c46c249a07.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ppe/{id}/action/{action}'
 */
    const action170d4d968d2b9c9b19b3a3c46c249a07Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action170d4d968d2b9c9b19b3a3c46c249a07.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/ppe/{id}/action/{action}'
 */
        action170d4d968d2b9c9b19b3a3c46c249a07Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action170d4d968d2b9c9b19b3a3c46c249a07.url(args, options),
            method: 'post',
        })
    
    action170d4d968d2b9c9b19b3a3c46c249a07.form = action170d4d968d2b9c9b19b3a3c46c249a07Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/health-examination/{id}/action/{action}'
 */
const action6054dd58c0f08b34b372de3482a4496f = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action6054dd58c0f08b34b372de3482a4496f.url(args, options),
    method: 'post',
})

action6054dd58c0f08b34b372de3482a4496f.definition = {
    methods: ["post"],
    url: '/health-examination/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/health-examination/{id}/action/{action}'
 */
action6054dd58c0f08b34b372de3482a4496f.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action6054dd58c0f08b34b372de3482a4496f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/health-examination/{id}/action/{action}'
 */
action6054dd58c0f08b34b372de3482a4496f.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action6054dd58c0f08b34b372de3482a4496f.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/health-examination/{id}/action/{action}'
 */
    const action6054dd58c0f08b34b372de3482a4496fForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action6054dd58c0f08b34b372de3482a4496f.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/health-examination/{id}/action/{action}'
 */
        action6054dd58c0f08b34b372de3482a4496fForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action6054dd58c0f08b34b372de3482a4496f.url(args, options),
            method: 'post',
        })
    
    action6054dd58c0f08b34b372de3482a4496f.form = action6054dd58c0f08b34b372de3482a4496fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/emergency-drill/{id}/action/{action}'
 */
const action630db32f7bbe8061e2c457296c66627f = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action630db32f7bbe8061e2c457296c66627f.url(args, options),
    method: 'post',
})

action630db32f7bbe8061e2c457296c66627f.definition = {
    methods: ["post"],
    url: '/emergency-drill/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/emergency-drill/{id}/action/{action}'
 */
action630db32f7bbe8061e2c457296c66627f.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action630db32f7bbe8061e2c457296c66627f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/emergency-drill/{id}/action/{action}'
 */
action630db32f7bbe8061e2c457296c66627f.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action630db32f7bbe8061e2c457296c66627f.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/emergency-drill/{id}/action/{action}'
 */
    const action630db32f7bbe8061e2c457296c66627fForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action630db32f7bbe8061e2c457296c66627f.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/emergency-drill/{id}/action/{action}'
 */
        action630db32f7bbe8061e2c457296c66627fForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action630db32f7bbe8061e2c457296c66627f.url(args, options),
            method: 'post',
        })
    
    action630db32f7bbe8061e2c457296c66627f.form = action630db32f7bbe8061e2c457296c66627fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/environmental-aspect/{id}/action/{action}'
 */
const actione2a7c9c6df88911b60d7f93228dfa509 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actione2a7c9c6df88911b60d7f93228dfa509.url(args, options),
    method: 'post',
})

actione2a7c9c6df88911b60d7f93228dfa509.definition = {
    methods: ["post"],
    url: '/environmental-aspect/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/environmental-aspect/{id}/action/{action}'
 */
actione2a7c9c6df88911b60d7f93228dfa509.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actione2a7c9c6df88911b60d7f93228dfa509.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/environmental-aspect/{id}/action/{action}'
 */
actione2a7c9c6df88911b60d7f93228dfa509.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actione2a7c9c6df88911b60d7f93228dfa509.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/environmental-aspect/{id}/action/{action}'
 */
    const actione2a7c9c6df88911b60d7f93228dfa509Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actione2a7c9c6df88911b60d7f93228dfa509.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/environmental-aspect/{id}/action/{action}'
 */
        actione2a7c9c6df88911b60d7f93228dfa509Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actione2a7c9c6df88911b60d7f93228dfa509.url(args, options),
            method: 'post',
        })
    
    actione2a7c9c6df88911b60d7f93228dfa509.form = actione2a7c9c6df88911b60d7f93228dfa509Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/waste/{id}/action/{action}'
 */
const action2e1cec859098bd93fbd6770f58fdf14c = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action2e1cec859098bd93fbd6770f58fdf14c.url(args, options),
    method: 'post',
})

action2e1cec859098bd93fbd6770f58fdf14c.definition = {
    methods: ["post"],
    url: '/waste/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/waste/{id}/action/{action}'
 */
action2e1cec859098bd93fbd6770f58fdf14c.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action2e1cec859098bd93fbd6770f58fdf14c.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/waste/{id}/action/{action}'
 */
action2e1cec859098bd93fbd6770f58fdf14c.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action2e1cec859098bd93fbd6770f58fdf14c.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/waste/{id}/action/{action}'
 */
    const action2e1cec859098bd93fbd6770f58fdf14cForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action2e1cec859098bd93fbd6770f58fdf14c.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/waste/{id}/action/{action}'
 */
        action2e1cec859098bd93fbd6770f58fdf14cForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action2e1cec859098bd93fbd6770f58fdf14c.url(args, options),
            method: 'post',
        })
    
    action2e1cec859098bd93fbd6770f58fdf14c.form = action2e1cec859098bd93fbd6770f58fdf14cForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/consumption/{id}/action/{action}'
 */
const action23a7a1071a35dd449ad5107506ef5271 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action23a7a1071a35dd449ad5107506ef5271.url(args, options),
    method: 'post',
})

action23a7a1071a35dd449ad5107506ef5271.definition = {
    methods: ["post"],
    url: '/consumption/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/consumption/{id}/action/{action}'
 */
action23a7a1071a35dd449ad5107506ef5271.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action23a7a1071a35dd449ad5107506ef5271.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/consumption/{id}/action/{action}'
 */
action23a7a1071a35dd449ad5107506ef5271.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action23a7a1071a35dd449ad5107506ef5271.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/consumption/{id}/action/{action}'
 */
    const action23a7a1071a35dd449ad5107506ef5271Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action23a7a1071a35dd449ad5107506ef5271.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/consumption/{id}/action/{action}'
 */
        action23a7a1071a35dd449ad5107506ef5271Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action23a7a1071a35dd449ad5107506ef5271.url(args, options),
            method: 'post',
        })
    
    action23a7a1071a35dd449ad5107506ef5271.form = action23a7a1071a35dd449ad5107506ef5271Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/knowledge/{id}/action/{action}'
 */
const action598ab7cfe04489f10ee3dbb3c436da88 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action598ab7cfe04489f10ee3dbb3c436da88.url(args, options),
    method: 'post',
})

action598ab7cfe04489f10ee3dbb3c436da88.definition = {
    methods: ["post"],
    url: '/knowledge/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/knowledge/{id}/action/{action}'
 */
action598ab7cfe04489f10ee3dbb3c436da88.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action598ab7cfe04489f10ee3dbb3c436da88.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/knowledge/{id}/action/{action}'
 */
action598ab7cfe04489f10ee3dbb3c436da88.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action598ab7cfe04489f10ee3dbb3c436da88.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/knowledge/{id}/action/{action}'
 */
    const action598ab7cfe04489f10ee3dbb3c436da88Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action598ab7cfe04489f10ee3dbb3c436da88.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/knowledge/{id}/action/{action}'
 */
        action598ab7cfe04489f10ee3dbb3c436da88Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action598ab7cfe04489f10ee3dbb3c436da88.url(args, options),
            method: 'post',
        })
    
    action598ab7cfe04489f10ee3dbb3c436da88.form = action598ab7cfe04489f10ee3dbb3c436da88Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/change-request/{id}/action/{action}'
 */
const action4041baf0d20fdf96c56df8560f8ad0cd = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action4041baf0d20fdf96c56df8560f8ad0cd.url(args, options),
    method: 'post',
})

action4041baf0d20fdf96c56df8560f8ad0cd.definition = {
    methods: ["post"],
    url: '/change-request/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/change-request/{id}/action/{action}'
 */
action4041baf0d20fdf96c56df8560f8ad0cd.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action4041baf0d20fdf96c56df8560f8ad0cd.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/change-request/{id}/action/{action}'
 */
action4041baf0d20fdf96c56df8560f8ad0cd.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action4041baf0d20fdf96c56df8560f8ad0cd.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/change-request/{id}/action/{action}'
 */
    const action4041baf0d20fdf96c56df8560f8ad0cdForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action4041baf0d20fdf96c56df8560f8ad0cd.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/change-request/{id}/action/{action}'
 */
        action4041baf0d20fdf96c56df8560f8ad0cdForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action4041baf0d20fdf96c56df8560f8ad0cd.url(args, options),
            method: 'post',
        })
    
    action4041baf0d20fdf96c56df8560f8ad0cd.form = action4041baf0d20fdf96c56df8560f8ad0cdForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
const action30c070096212b0e8e7e30c70c1d247dc = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action30c070096212b0e8e7e30c70c1d247dc.url(args, options),
    method: 'post',
})

action30c070096212b0e8e7e30c70c1d247dc.definition = {
    methods: ["post"],
    url: '/context-issue/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
action30c070096212b0e8e7e30c70c1d247dc.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action30c070096212b0e8e7e30c70c1d247dc.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
action30c070096212b0e8e7e30c70c1d247dc.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action30c070096212b0e8e7e30c70c1d247dc.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
    const action30c070096212b0e8e7e30c70c1d247dcForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action30c070096212b0e8e7e30c70c1d247dc.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/context-issue/{id}/action/{action}'
 */
        action30c070096212b0e8e7e30c70c1d247dcForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action30c070096212b0e8e7e30c70c1d247dc.url(args, options),
            method: 'post',
        })
    
    action30c070096212b0e8e7e30c70c1d247dc.form = action30c070096212b0e8e7e30c70c1d247dcForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/interested-party/{id}/action/{action}'
 */
const actionbd220d3b56805758e3f0062ee1a8718d = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionbd220d3b56805758e3f0062ee1a8718d.url(args, options),
    method: 'post',
})

actionbd220d3b56805758e3f0062ee1a8718d.definition = {
    methods: ["post"],
    url: '/interested-party/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/interested-party/{id}/action/{action}'
 */
actionbd220d3b56805758e3f0062ee1a8718d.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actionbd220d3b56805758e3f0062ee1a8718d.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/interested-party/{id}/action/{action}'
 */
actionbd220d3b56805758e3f0062ee1a8718d.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionbd220d3b56805758e3f0062ee1a8718d.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/interested-party/{id}/action/{action}'
 */
    const actionbd220d3b56805758e3f0062ee1a8718dForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actionbd220d3b56805758e3f0062ee1a8718d.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/interested-party/{id}/action/{action}'
 */
        actionbd220d3b56805758e3f0062ee1a8718dForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actionbd220d3b56805758e3f0062ee1a8718d.url(args, options),
            method: 'post',
        })
    
    actionbd220d3b56805758e3f0062ee1a8718d.form = actionbd220d3b56805758e3f0062ee1a8718dForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/process/{id}/action/{action}'
 */
const action7df83608d2671813f1696a1e4eaa051f = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action7df83608d2671813f1696a1e4eaa051f.url(args, options),
    method: 'post',
})

action7df83608d2671813f1696a1e4eaa051f.definition = {
    methods: ["post"],
    url: '/process/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/process/{id}/action/{action}'
 */
action7df83608d2671813f1696a1e4eaa051f.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action7df83608d2671813f1696a1e4eaa051f.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/process/{id}/action/{action}'
 */
action7df83608d2671813f1696a1e4eaa051f.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action7df83608d2671813f1696a1e4eaa051f.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/process/{id}/action/{action}'
 */
    const action7df83608d2671813f1696a1e4eaa051fForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action7df83608d2671813f1696a1e4eaa051f.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/process/{id}/action/{action}'
 */
        action7df83608d2671813f1696a1e4eaa051fForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action7df83608d2671813f1696a1e4eaa051f.url(args, options),
            method: 'post',
        })
    
    action7df83608d2671813f1696a1e4eaa051f.form = action7df83608d2671813f1696a1e4eaa051fForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-plan/{id}/action/{action}'
 */
const action50e1d22b9a3dfae8d54ba20945a86b48 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action50e1d22b9a3dfae8d54ba20945a86b48.url(args, options),
    method: 'post',
})

action50e1d22b9a3dfae8d54ba20945a86b48.definition = {
    methods: ["post"],
    url: '/maintenance-plan/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-plan/{id}/action/{action}'
 */
action50e1d22b9a3dfae8d54ba20945a86b48.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action50e1d22b9a3dfae8d54ba20945a86b48.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-plan/{id}/action/{action}'
 */
action50e1d22b9a3dfae8d54ba20945a86b48.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action50e1d22b9a3dfae8d54ba20945a86b48.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-plan/{id}/action/{action}'
 */
    const action50e1d22b9a3dfae8d54ba20945a86b48Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action50e1d22b9a3dfae8d54ba20945a86b48.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-plan/{id}/action/{action}'
 */
        action50e1d22b9a3dfae8d54ba20945a86b48Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action50e1d22b9a3dfae8d54ba20945a86b48.url(args, options),
            method: 'post',
        })
    
    action50e1d22b9a3dfae8d54ba20945a86b48.form = action50e1d22b9a3dfae8d54ba20945a86b48Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-record/{id}/action/{action}'
 */
const action103ed46c4454ff3bd2ae1488207b38eb = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action103ed46c4454ff3bd2ae1488207b38eb.url(args, options),
    method: 'post',
})

action103ed46c4454ff3bd2ae1488207b38eb.definition = {
    methods: ["post"],
    url: '/maintenance-record/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-record/{id}/action/{action}'
 */
action103ed46c4454ff3bd2ae1488207b38eb.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action103ed46c4454ff3bd2ae1488207b38eb.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-record/{id}/action/{action}'
 */
action103ed46c4454ff3bd2ae1488207b38eb.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action103ed46c4454ff3bd2ae1488207b38eb.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-record/{id}/action/{action}'
 */
    const action103ed46c4454ff3bd2ae1488207b38ebForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action103ed46c4454ff3bd2ae1488207b38eb.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/maintenance-record/{id}/action/{action}'
 */
        action103ed46c4454ff3bd2ae1488207b38ebForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action103ed46c4454ff3bd2ae1488207b38eb.url(args, options),
            method: 'post',
        })
    
    action103ed46c4454ff3bd2ae1488207b38eb.form = action103ed46c4454ff3bd2ae1488207b38ebForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/spare-part/{id}/action/{action}'
 */
const action2e6ef2489e6f4020c1c9c999b2ad76df = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action2e6ef2489e6f4020c1c9c999b2ad76df.url(args, options),
    method: 'post',
})

action2e6ef2489e6f4020c1c9c999b2ad76df.definition = {
    methods: ["post"],
    url: '/spare-part/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/spare-part/{id}/action/{action}'
 */
action2e6ef2489e6f4020c1c9c999b2ad76df.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action2e6ef2489e6f4020c1c9c999b2ad76df.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/spare-part/{id}/action/{action}'
 */
action2e6ef2489e6f4020c1c9c999b2ad76df.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action2e6ef2489e6f4020c1c9c999b2ad76df.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/spare-part/{id}/action/{action}'
 */
    const action2e6ef2489e6f4020c1c9c999b2ad76dfForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action2e6ef2489e6f4020c1c9c999b2ad76df.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/spare-part/{id}/action/{action}'
 */
        action2e6ef2489e6f4020c1c9c999b2ad76dfForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action2e6ef2489e6f4020c1c9c999b2ad76df.url(args, options),
            method: 'post',
        })
    
    action2e6ef2489e6f4020c1c9c999b2ad76df.form = action2e6ef2489e6f4020c1c9c999b2ad76dfForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea/{id}/action/{action}'
 */
const action5ac0aba1a838633034646e490cc1d318 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action5ac0aba1a838633034646e490cc1d318.url(args, options),
    method: 'post',
})

action5ac0aba1a838633034646e490cc1d318.definition = {
    methods: ["post"],
    url: '/fmea/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea/{id}/action/{action}'
 */
action5ac0aba1a838633034646e490cc1d318.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action5ac0aba1a838633034646e490cc1d318.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea/{id}/action/{action}'
 */
action5ac0aba1a838633034646e490cc1d318.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action5ac0aba1a838633034646e490cc1d318.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea/{id}/action/{action}'
 */
    const action5ac0aba1a838633034646e490cc1d318Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action5ac0aba1a838633034646e490cc1d318.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea/{id}/action/{action}'
 */
        action5ac0aba1a838633034646e490cc1d318Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action5ac0aba1a838633034646e490cc1d318.url(args, options),
            method: 'post',
        })
    
    action5ac0aba1a838633034646e490cc1d318.form = action5ac0aba1a838633034646e490cc1d318Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea-item/{id}/action/{action}'
 */
const actioncb8d3607d4241a6bda0c41510017fab5 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actioncb8d3607d4241a6bda0c41510017fab5.url(args, options),
    method: 'post',
})

actioncb8d3607d4241a6bda0c41510017fab5.definition = {
    methods: ["post"],
    url: '/fmea-item/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea-item/{id}/action/{action}'
 */
actioncb8d3607d4241a6bda0c41510017fab5.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actioncb8d3607d4241a6bda0c41510017fab5.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea-item/{id}/action/{action}'
 */
actioncb8d3607d4241a6bda0c41510017fab5.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actioncb8d3607d4241a6bda0c41510017fab5.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea-item/{id}/action/{action}'
 */
    const actioncb8d3607d4241a6bda0c41510017fab5Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actioncb8d3607d4241a6bda0c41510017fab5.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/fmea-item/{id}/action/{action}'
 */
        actioncb8d3607d4241a6bda0c41510017fab5Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actioncb8d3607d4241a6bda0c41510017fab5.url(args, options),
            method: 'post',
        })
    
    actioncb8d3607d4241a6bda0c41510017fab5.form = actioncb8d3607d4241a6bda0c41510017fab5Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
const actioncb91fc5b69f0d598c52ce65e1f139f7e = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actioncb91fc5b69f0d598c52ce65e1f139f7e.url(args, options),
    method: 'post',
})

actioncb91fc5b69f0d598c52ce65e1f139f7e.definition = {
    methods: ["post"],
    url: '/customer-survey/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
actioncb91fc5b69f0d598c52ce65e1f139f7e.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actioncb91fc5b69f0d598c52ce65e1f139f7e.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
actioncb91fc5b69f0d598c52ce65e1f139f7e.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actioncb91fc5b69f0d598c52ce65e1f139f7e.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
    const actioncb91fc5b69f0d598c52ce65e1f139f7eForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actioncb91fc5b69f0d598c52ce65e1f139f7e.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/customer-survey/{id}/action/{action}'
 */
        actioncb91fc5b69f0d598c52ce65e1f139f7eForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actioncb91fc5b69f0d598c52ce65e1f139f7e.url(args, options),
            method: 'post',
        })
    
    actioncb91fc5b69f0d598c52ce65e1f139f7e.form = actioncb91fc5b69f0d598c52ce65e1f139f7eForm
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/msa-study/{id}/action/{action}'
 */
const action3f4d2c25e6346d921cf1ba0763faaa64 = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action3f4d2c25e6346d921cf1ba0763faaa64.url(args, options),
    method: 'post',
})

action3f4d2c25e6346d921cf1ba0763faaa64.definition = {
    methods: ["post"],
    url: '/msa-study/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/msa-study/{id}/action/{action}'
 */
action3f4d2c25e6346d921cf1ba0763faaa64.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return action3f4d2c25e6346d921cf1ba0763faaa64.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/msa-study/{id}/action/{action}'
 */
action3f4d2c25e6346d921cf1ba0763faaa64.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: action3f4d2c25e6346d921cf1ba0763faaa64.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/msa-study/{id}/action/{action}'
 */
    const action3f4d2c25e6346d921cf1ba0763faaa64Form = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: action3f4d2c25e6346d921cf1ba0763faaa64.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/msa-study/{id}/action/{action}'
 */
        action3f4d2c25e6346d921cf1ba0763faaa64Form.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: action3f4d2c25e6346d921cf1ba0763faaa64.url(args, options),
            method: 'post',
        })
    
    action3f4d2c25e6346d921cf1ba0763faaa64.form = action3f4d2c25e6346d921cf1ba0763faaa64Form
    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/production-lot/{id}/action/{action}'
 */
const actionadf509e75dc684c934b79547765524ec = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionadf509e75dc684c934b79547765524ec.url(args, options),
    method: 'post',
})

actionadf509e75dc684c934b79547765524ec.definition = {
    methods: ["post"],
    url: '/production-lot/{id}/action/{action}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/production-lot/{id}/action/{action}'
 */
actionadf509e75dc684c934b79547765524ec.url = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    id: args[0],
                    action: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        id: args.id,
                                action: args.action,
                }

    return actionadf509e75dc684c934b79547765524ec.definition.url
            .replace('{id}', parsedArgs.id.toString())
            .replace('{action}', parsedArgs.action.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/production-lot/{id}/action/{action}'
 */
actionadf509e75dc684c934b79547765524ec.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: actionadf509e75dc684c934b79547765524ec.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/production-lot/{id}/action/{action}'
 */
    const actionadf509e75dc684c934b79547765524ecForm = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: actionadf509e75dc684c934b79547765524ec.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Register\RegisterController::action
 * @see app/Http/Controllers/Register/RegisterController.php:135
 * @route '/production-lot/{id}/action/{action}'
 */
        actionadf509e75dc684c934b79547765524ecForm.post = (args: { id: string | number, action: string | number } | [id: string | number, action: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: actionadf509e75dc684c934b79547765524ec.url(args, options),
            method: 'post',
        })
    
    actionadf509e75dc684c934b79547765524ec.form = actionadf509e75dc684c934b79547765524ecForm

/**
* Multiple routes resolve to \App\Http\Controllers\Register\RegisterController::action, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `action['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const action = {
    '/legal-requirement/{id}/action/{action}': actionb421703bbce65b0b073e422a9cdb969e,
    '/ohs-incident/{id}/action/{action}': actionea7dfe835179ecb5f68fa6a56924b364,
    '/ohs-risk-assessment/{id}/action/{action}': actionfbe97983878516dc275bf416d0fd7e88,
    '/ppe/{id}/action/{action}': action170d4d968d2b9c9b19b3a3c46c249a07,
    '/health-examination/{id}/action/{action}': action6054dd58c0f08b34b372de3482a4496f,
    '/emergency-drill/{id}/action/{action}': action630db32f7bbe8061e2c457296c66627f,
    '/environmental-aspect/{id}/action/{action}': actione2a7c9c6df88911b60d7f93228dfa509,
    '/waste/{id}/action/{action}': action2e1cec859098bd93fbd6770f58fdf14c,
    '/consumption/{id}/action/{action}': action23a7a1071a35dd449ad5107506ef5271,
    '/knowledge/{id}/action/{action}': action598ab7cfe04489f10ee3dbb3c436da88,
    '/change-request/{id}/action/{action}': action4041baf0d20fdf96c56df8560f8ad0cd,
    '/context-issue/{id}/action/{action}': action30c070096212b0e8e7e30c70c1d247dc,
    '/interested-party/{id}/action/{action}': actionbd220d3b56805758e3f0062ee1a8718d,
    '/process/{id}/action/{action}': action7df83608d2671813f1696a1e4eaa051f,
    '/maintenance-plan/{id}/action/{action}': action50e1d22b9a3dfae8d54ba20945a86b48,
    '/maintenance-record/{id}/action/{action}': action103ed46c4454ff3bd2ae1488207b38eb,
    '/spare-part/{id}/action/{action}': action2e6ef2489e6f4020c1c9c999b2ad76df,
    '/fmea/{id}/action/{action}': action5ac0aba1a838633034646e490cc1d318,
    '/fmea-item/{id}/action/{action}': actioncb8d3607d4241a6bda0c41510017fab5,
    '/customer-survey/{id}/action/{action}': actioncb91fc5b69f0d598c52ce65e1f139f7e,
    '/msa-study/{id}/action/{action}': action3f4d2c25e6346d921cf1ba0763faaa64,
    '/production-lot/{id}/action/{action}': actionadf509e75dc684c934b79547765524ec,
}

const RegisterController = { index, store, show, edit, update, destroy, raiseCapa, action }

export default RegisterController