import assert from 'node:assert/strict'
import {lineDiff, changedFields} from '../../resources/js/Functions/lineDiff.js'

const types = (diff) => diff.map(line => `${line.type[0]}:${line.text}`)

assert.deepEqual(types(lineDiff('a\nb\nc', 'a\nb\nc')), ['s:a', 's:b', 's:c'])
assert.deepEqual(types(lineDiff('a\nb\nc', 'a\nX\nc')), ['s:a', 'r:b', 'a:X', 's:c'])
assert.deepEqual(types(lineDiff('a\nc', 'a\nb\nc')), ['s:a', 'a:b', 's:c'])
assert.deepEqual(types(lineDiff('a\nb\nc', 'a\nc')), ['s:a', 'r:b', 's:c'])
assert.deepEqual(types(lineDiff('', 'a\nb')), ['a:a', 'a:b'])
assert.deepEqual(types(lineDiff('a\nb', null)), ['r:a', 'r:b'])
assert.deepEqual(lineDiff(null, ''), [])
// a moved line is a removal and an addition, nothing is lost
const moved = lineDiff('1\n2\n3', '3\n1\n2')
assert.equal(moved.filter(l => l.type !== 'removed').map(l => l.text).join(','), '3,1,2')
assert.equal(moved.filter(l => l.type !== 'added').map(l => l.text).join(','), '1,2,3')

const base = {system_instructions: 'x', model: 'm', temperature: 0.3, top_p: null, max_tokens: null, ai_provider_id: 1, contexts: []}
assert.deepEqual(changedFields(base, {...base}), [])
assert.deepEqual(changedFields(base, {...base, temperature: 0.7, top_p: 0.9}), ['temperature', 'top_p'])
assert.deepEqual(changedFields(base, {...base, contexts: [{title: 'a'}]}), ['contexts'])
assert.deepEqual(changedFields(null, base), ['system_instructions', 'ai_provider_id', 'model', 'temperature'])

console.log('ok')
