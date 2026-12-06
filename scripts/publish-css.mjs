import { copyFileSync, mkdirSync, readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const manifestPath = resolve(root, 'public/build/manifest.json');
const manifest = JSON.parse(readFileSync(manifestPath, 'utf8'));
const entry = manifest['resources/css/app.css'];

if (!entry?.file) {
    throw new Error('resources/css/app.css was not found in the Vite manifest.');
}

const source = resolve(root, 'public/build', entry.file);
const target = resolve(root, 'public/css/app.css');

mkdirSync(dirname(target), { recursive: true });
copyFileSync(source, target);

console.log(`Published ${entry.file} to public/css/app.css`);
