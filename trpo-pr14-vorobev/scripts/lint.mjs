import { readFile, readdir } from 'node:fs/promises';
import path from 'node:path';

const roots = ['src'];
const files = [];
async function collect(directory) {
  for (const entry of await readdir(directory, { withFileTypes: true })) {
    const fullPath = path.join(directory, entry.name);
    if (entry.isDirectory()) await collect(fullPath);
    else if (/\.(vue|js)$/.test(entry.name)) files.push(fullPath);
  }
}
for (const root of roots) await collect(root);

const errors = [];
for (const file of files) {
  const source = await readFile(file, 'utf8');
  if (/:key\s*=\s*["']index["']/.test(source)) errors.push(`${file}: запрещён индекс в качестве key`);
  if (/props\.\w+\.\w+\s*=/.test(source)) errors.push(`${file}: возможная мутация props`);
  if (/querySelector\(|innerHTML\s*=/.test(source)) errors.push(`${file}: ручная манипуляция DOM`);
}
if (errors.length) {
  console.error(errors.join('\n'));
  process.exitCode = 1;
} else {
  console.log(`Статический анализ пройден: ${files.length} файлов, критических шаблонов не найдено.`);
}
