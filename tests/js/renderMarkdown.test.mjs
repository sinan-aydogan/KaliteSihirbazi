import r from '../../resources/js/Functions/renderMarkdown.js'
import assert from 'node:assert'
const t = (src, ...needles) => { const h = r(src); for (const n of needles) assert(h.includes(n), `missing ${n}\n--\n${h}`); return h }
const no = (src, ...needles) => { const h = r(src); for (const n of needles) assert(!h.includes(n), `unexpected ${n}\n--\n${h}`); return h }
// the real analysis shape
t('**Özet**\nADAY, deneyimi ile başvuruyor.\n\n**Pozisyonla uyum**\n- Güçlü yön: *kalite* deneyimi\n  - alt madde\n- İkinci\n\n1) Birinci\n2) İkinci', '<strong>Özet</strong>', '<em>kalite</em>', '<ul', '<li>Güçlü yön: <em>kalite</em> deneyimi<ul', '<ol')
t('## Başlık\n#### Küçük', '<h2', '<h4')
t('a\n\n---\n\nb', '<hr')
t('| a | b |\n|---|---|\n| 1 | 2 |', '<table')
t('```js\n<b>x</b>\n```', '&lt;b&gt;x&lt;/b&gt;')
t('2 * 3 * 4 ve snake_case_name', '2 * 3 * 4', 'snake_case_name'); no('2 * 3 * 4 ve snake_case_name', '<em>')
t('~~eski~~ __kalın__', '<del>eski</del>', '<strong>kalın</strong>')
// security
no('<script>alert(1)</script> <img src=x onerror=alert(1)>', '<script', '<img')
no('[x](javascript:alert(1))', 'href="javascript')
no('[x](data:text/html;base64,AAA)', 'href="data')
no('`<b>`', '<b>')
t('<https://example.com>', 'href="https://example.com"')
no('**<img src=x onerror=1>**', '<img')
assert.equal(r(null), ''); assert.equal(r(undefined), '')
// never loops forever on odd input
r('|\n|\n>\n-\n1.\n```\n* \n---\n____\n   ')
console.log('ok')
