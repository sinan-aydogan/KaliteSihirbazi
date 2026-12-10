/* Shared helpers of the generic register pages */

const same = (a, b) => a !== null && a !== '' && b !== null && b !== '' && !isNaN(a) && !isNaN(b) ? Number(a) === Number(b) : String(a) === String(b)
export const optionOf = (field, value) => field.options?.find(o => same(o.id, value))

export const BADGE = {
    red: 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300',
    orange: 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300',
    amber: 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
    green: 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
    blue: 'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300',
    purple: 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300',
    gray: 'bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300',
}

/* Text of a field value; relations are read from the loaded relation */
export const display = (field, record) => {
    const value = record?.[field.key]
    if (value === null || value === undefined || value === '') return ''
    switch (field.type) {
        case 'date':
            return new Date(value).toLocaleDateString('tr-TR')
        case 'datetime':
            return new Date(value).toLocaleString('tr-TR', {dateStyle: 'short', timeStyle: 'short'})
        case 'boolean':
            return value ? 'Evet' : 'Hayır'
        case 'number':
            return Number(value).toLocaleString('tr-TR', {maximumFractionDigits: 3})
        case 'select':
            return optionOf(field, value)?.label ?? value
        case 'models':
            return (Array.isArray(value) ? value : []).map(id => optionOf(field, id)?.label ?? id).join(', ')
        case 'user':
        case 'department':
        case 'employee':
        case 'model': {
            const related = field.relation ? record[field.relation] ?? record[toCamel(field.relation)] : null
            return related?.[field.relatedLabel] ?? optionOf(field, value)?.label ?? value
        }
        default:
            return String(value)
    }
}

export const badgeClass = (field, record) => {
    if (field.type !== 'select') return null
    const color = optionOf(field, record?.[field.key])?.color
    return color ? BADGE[color] ?? BADGE.gray : null
}

const toCamel = (s) => s.replace(/_([a-z])/g, (_, c) => c.toUpperCase())

/* Empty form values from the field schema */
export const blankForm = (fields) => {
    const values = {id: null}
    fields.filter(f => !f.readonly).forEach(f => {
        // default 'now' / 'today' is the moment the form opens (local time)
        if (f.default === 'now' || f.default === 'today') {
            const d = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString()
            values[f.key] = f.default === 'now' ? d.slice(0, 16) : d.slice(0, 10)
            return
        }
        values[f.key] = f.type === 'models' ? [...(f.default ?? [])] : f.default ?? (f.type === 'boolean' ? false : (['text', 'textarea'].includes(f.type) ? '' : null))
    })
    return values
}

export const formFromRecord = (fields, record) => {
    const values = {id: record.id}
    fields.filter(f => !f.readonly).forEach(f => {
        let v = record[f.key]
        if (f.type === 'date' && v) v = String(v).slice(0, 10)
        if (f.type === 'datetime' && v) v = String(v).replace(' ', 'T').slice(0, 16)
        // Keep the option's own id ("0.50" from the database is option 0.5)
        if (f.type !== 'models' && f.options?.length && v !== null && v !== undefined) v = optionOf(f, v)?.id ?? v
        if (['text', 'textarea'].includes(f.type) && v === null) v = ''
        if (f.type === 'models') v = Array.isArray(v) ? v.map(Number) : []
        values[f.key] = v
    })
    return values
}
