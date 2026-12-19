/**
 * A small, safe Markdown renderer for the bundled guides (docs/yerel-ai/*.md).
 * Everything is HTML-escaped first, then only a fixed set of constructs is turned into
 * tags: headings, paragraphs, bullet/numbered lists, quotes, fenced code, pipe tables,
 * `code`, **bold**, [links](https://...) and <https://autolinks>. Links are limited to http(s).
 */
const escapeHtml = (text) => text
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')

const inline = (raw) => {
    let text = escapeHtml(raw)
    const codes = []
    text = text.replace(/`([^`]+)`/g, (_, code) => {
        codes.push(`<code class="rounded bg-slate-100 px-1 py-0.5 text-[0.85em] dark:bg-slate-700">${code}</code>`)
        return `\uE000${codes.length - 1}\uE001`
    })
    text = text
        .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
        .replace(/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer" class="text-sky-600 underline">$1</a>')
        .replace(/&lt;(https?:\/\/[^\s&]+)&gt;/g, '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-sky-600 underline">$1</a>')

    return text.replace(/\uE000(\d+)\uE001/g, (_, i) => codes[Number(i)])
}

const tableCells = (line) => line.trim().replace(/^\||\|$/g, '').split('|').map(cell => cell.trim())

export default function renderMarkdown(source) {
    const lines = source.replace(/\r\n/g, '\n').split('\n')
    const out = []
    let i = 0

    while (i < lines.length) {
        const line = lines[i]

        if (line.trim() === '') {
            i++
        } else if (line.startsWith('```')) {
            const code = []
            for (i++; i < lines.length && !lines[i].startsWith('```'); i++) code.push(lines[i])
            i++
            out.push(`<pre class="my-3 overflow-x-auto rounded bg-slate-900 p-3 text-xs text-slate-100"><code>${escapeHtml(code.join('\n'))}</code></pre>`)
        } else if (/^#{1,3}\s/.test(line)) {
            const level = line.match(/^#+/)[0].length
            const sizes = {1: 'text-xl font-bold mt-1 mb-3', 2: 'text-lg font-semibold mt-6 mb-2', 3: 'text-base font-semibold mt-4 mb-1'}
            out.push(`<h${level} class="${sizes[level]}">${inline(line.replace(/^#+\s*/, ''))}</h${level}>`)
            i++
        } else if (line.startsWith('>')) {
            const quote = []
            for (; i < lines.length && lines[i].startsWith('>'); i++) quote.push(lines[i].replace(/^>\s?/, ''))
            out.push(`<blockquote class="my-3 rounded border-l-4 border-amber-400 bg-amber-50 p-3 text-sm text-amber-900 dark:bg-amber-900/20 dark:text-amber-100">${inline(quote.join(' '))}</blockquote>`)
        } else if (line.trim().startsWith('|') && /^\s*\|?[\s:|-]+\|[\s:|-]*$/.test(lines[i + 1] ?? '')) {
            const head = tableCells(line)
            const rows = []
            for (i += 2; i < lines.length && lines[i].trim().startsWith('|'); i++) rows.push(tableCells(lines[i]))
            out.push(
                '<div class="my-3 overflow-x-auto"><table class="w-full border-collapse text-sm">'
                + `<thead><tr>${head.map(c => `<th class="border border-slate-200 bg-slate-50 px-2 py-1 text-left dark:border-slate-600 dark:bg-slate-700">${inline(c)}</th>`).join('')}</tr></thead>`
                + `<tbody>${rows.map(r => `<tr>${r.map(c => `<td class="border border-slate-200 px-2 py-1 align-top dark:border-slate-600">${inline(c)}</td>`).join('')}</tr>`).join('')}</tbody>`
                + '</table></div>',
            )
        } else if (/^\s*([-*]|\d+\.)\s/.test(line)) {
            const ordered = /^\s*\d+\./.test(line)
            const items = []
            for (; i < lines.length && /^\s*([-*]|\d+\.)\s/.test(lines[i]); i++) items.push(lines[i].replace(/^\s*([-*]|\d+\.)\s+/, ''))
            const tag = ordered ? 'ol' : 'ul'
            out.push(`<${tag} class="my-2 ml-5 space-y-1 ${ordered ? 'list-decimal' : 'list-disc'}">${items.map(item => `<li>${inline(item)}</li>`).join('')}</${tag}>`)
        } else {
            const paragraph = []
            for (; i < lines.length && lines[i].trim() !== '' && !/^(#{1,3}\s|```|>|\s*([-*]|\d+\.)\s)/.test(lines[i]) && !lines[i].trim().startsWith('|'); i++) paragraph.push(lines[i])
            if (paragraph.length === 0) paragraph.push(lines[i++]) // a stray line no block rule took: never stand still
            out.push(`<p class="my-2">${inline(paragraph.join(' '))}</p>`)
        }
    }

    return out.join('\n')
}
