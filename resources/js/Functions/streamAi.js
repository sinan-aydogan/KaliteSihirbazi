/**
 * Reads an AI answer that the server writes piece by piece (server-sent events, see
 * App\Http\Responses\AiEventStream). axios cannot read a response while it is still arriving,
 * so this uses fetch.
 *
 *   await postEventStream(url, payload, {signal, onStatus, onDelta, onDone})
 *
 * Resolves after the "done" event. Rejects with an Error whose message is meant for the user:
 * a refusal the server sent as plain JSON (no agent, remote service not acknowledged ...), an
 * "error" event from the service, or a connection that ended before the answer was complete.
 * An aborted request rejects with the AbortError of fetch, so the caller can tell "stopped".
 */
const cookie = (name) => {
    const match = document.cookie.split('; ').find(row => row.startsWith(`${name}=`))
    return match ? decodeURIComponent(match.slice(name.length + 1)) : null
}

/** Splits the received text into complete events; whatever is left over is the unfinished tail. */
export const parseEvents = (buffer) => {
    const blocks = buffer.split('\n\n')
    const rest = blocks.pop()
    const events = blocks.map((block) => {
        let event = 'message'
        const data = []
        for (const line of block.split('\n')) {
            if (line.startsWith('event:')) event = line.slice(6).trim()
            else if (line.startsWith('data:')) data.push(line.slice(5).trimStart())
        }
        let payload = null
        try {
            payload = JSON.parse(data.join('\n'))
        } catch {
            // a malformed event is skipped rather than breaking the whole answer
        }
        return {event, data: payload}
    })

    return {events, rest}
}

export async function postEventStream(url, payload, {signal, onStatus, onDelta, onDone, fallbackMessage = 'AI yanıtı alınamadı.'} = {}) {
    const response = await fetch(url, {
        method: 'POST',
        signal,
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'text/event-stream',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': cookie('XSRF-TOKEN') ?? '',
        },
        body: JSON.stringify(payload),
    })

    if (!response.ok || !response.body) {
        const body = await response.json().catch(() => null)
        throw Object.assign(new Error(body?.message ?? fallbackMessage), {status: response.status, body})
    }

    const reader = response.body.getReader()
    const decoder = new TextDecoder()
    let buffer = ''
    let finished = false

    const handle = ({event, data}) => {
        if (event === 'status') onStatus?.(data)
        else if (event === 'delta') onDelta?.(data?.text ?? '')
        else if (event === 'done') {
            finished = true
            onDone?.(data)
        } else if (event === 'error') {
            throw new Error(data?.message ?? fallbackMessage)
        }
    }

    for (;;) {
        const {done, value} = await reader.read()
        if (done) break
        buffer += decoder.decode(value, {stream: true}).replaceAll('\r\n', '\n')
        const parsed = parseEvents(buffer)
        buffer = parsed.rest
        parsed.events.forEach(handle)
    }

    if (!finished) throw new Error('Bağlantı kesildi, yanıt tamamlanamadı.')
}
