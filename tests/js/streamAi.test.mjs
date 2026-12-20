import assert from 'node:assert'
import {parseEvents} from '../../resources/js/Functions/streamAi.js'

// whole events and an unfinished tail
let {events, rest} = parseEvents('event: status\ndata: {"state":"preparing"}\n\nevent: delta\ndata: {"text":"Mer"}\n\nevent: del')
assert.deepEqual(events, [{event: 'status', data: {state: 'preparing'}}, {event: 'delta', data: {text: 'Mer'}}])
assert.equal(rest, 'event: del')

// the tail completes in the next chunk
;({events, rest} = parseEvents(`${rest}ta\ndata: {"text":"haba"}\n\n`))
assert.deepEqual(events, [{event: 'delta', data: {text: 'haba'}}])
assert.equal(rest, '')

// Turkish text, newlines inside the text (JSON-escaped on the wire) and a malformed event
;({events} = parseEvents('event: delta\ndata: {"text":"ş\\nğ"}\n\nevent: delta\ndata: {bozuk\n\n'))
assert.equal(events[0].data.text, 'ş\nğ')
assert.equal(events[1].data, null)

console.log('ok')
