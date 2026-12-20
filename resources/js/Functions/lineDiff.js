/**
 * A line-by-line diff of two texts (longest common subsequence), for showing what changed between
 * two versions of an agent's instructions.
 *
 * lineDiff('a\nb', 'a\nc') -> [{type: 'same', text: 'a'}, {type: 'removed', text: 'b'}, {type: 'added', text: 'c'}]
 */
export const lineDiff = (before, after) => {
    const a = before == null || before === '' ? [] : String(before).split('\n')
    const b = after == null || after === '' ? [] : String(after).split('\n')

    // lengths[i][j]: length of the common part of a[i..] and b[j..]
    const lengths = Array.from({length: a.length + 1}, () => new Array(b.length + 1).fill(0))
    for (let i = a.length - 1; i >= 0; i--) {
        for (let j = b.length - 1; j >= 0; j--) {
            lengths[i][j] = a[i] === b[j] ? lengths[i + 1][j + 1] + 1 : Math.max(lengths[i + 1][j], lengths[i][j + 1])
        }
    }

    const result = []
    let i = 0
    let j = 0
    while (i < a.length && j < b.length) {
        if (a[i] === b[j]) {
            result.push({type: 'same', text: a[i]})
            i++
            j++
        } else if (lengths[i + 1][j] >= lengths[i][j + 1]) {
            result.push({type: 'removed', text: a[i++]})
        } else {
            result.push({type: 'added', text: b[j++]})
        }
    }
    while (i < a.length) result.push({type: 'removed', text: a[i++]})
    while (j < b.length) result.push({type: 'added', text: b[j++]})

    return result
}

/** The settings of a version that differ from another one (the instructions are diffed separately). */
export const changedFields = (older, newer) => {
    const keys = ['system_instructions', 'ai_provider_id', 'model', 'temperature', 'top_p', 'max_tokens']
    const changed = keys.filter(key => (older?.[key] ?? null) !== (newer?.[key] ?? null))
    if (JSON.stringify(older?.tools ?? null) !== JSON.stringify(newer?.tools ?? null)) changed.push('tools')
    if (JSON.stringify(older?.output_schema ?? null) !== JSON.stringify(newer?.output_schema ?? null)) changed.push('output_schema')
    if (JSON.stringify(older?.contexts ?? []) !== JSON.stringify(newer?.contexts ?? [])) changed.push('contexts')
    return changed
}
