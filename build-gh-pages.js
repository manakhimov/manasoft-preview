const fs = require('fs');
const path = require('path');
const { LANDINGS, renderServicesHub, renderLandingPage } = require('./server');

const ROOT = __dirname;
const DOCS = path.join(ROOT, 'docs');

function copyRecursive(src, dest) {
  const stat = fs.statSync(src);
  if (stat.isDirectory()) {
    fs.mkdirSync(dest, { recursive: true });
    for (const entry of fs.readdirSync(src)) {
      copyRecursive(path.join(src, entry), path.join(dest, entry));
    }
  } else {
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    fs.copyFileSync(src, dest);
  }
}

function rewriteRootPaths(html, depth) {
  const prefix = depth === 0 ? './' : '../'.repeat(depth);
  return html.replace(/\b(href|src)="\/(?!\/)([^"]*)"/g, (_, attr, rest) => `${attr}="${prefix}${rest}"`);
}

function writePage(relOutPath, rawHtml, depth) {
  const outPath = path.join(DOCS, relOutPath);
  fs.mkdirSync(path.dirname(outPath), { recursive: true });
  const finalHtml = rewriteRootPaths(rawHtml, depth);
  fs.writeFileSync(outPath, finalHtml, 'utf8');
  return outPath;
}

// 1. Clean & recreate docs/
fs.rmSync(DOCS, { recursive: true, force: true });
fs.mkdirSync(DOCS, { recursive: true });
fs.writeFileSync(path.join(DOCS, '.nojekyll'), '', 'utf8');

// 2. Copy static assets
for (const file of ['styles.css', 'concepts.css', 'clean.css', 'modernize.css', 'app.js']) {
  copyRecursive(path.join(ROOT, file), path.join(DOCS, file));
}
copyRecursive(path.join(ROOT, 'assets'), path.join(DOCS, 'assets'));
// 5 вариантов первого экрана (относительные пути, копируем как есть)
copyRecursive(path.join(ROOT, 'variants'), path.join(DOCS, 'variants'));

// 3. Render all HTML pages with depth-safe relative paths
const writtenPages = [];
writtenPages.push(writePage('index.html', fs.readFileSync(path.join(ROOT, 'index.html'), 'utf8'), 0));
writtenPages.push(writePage('modernize/index.html', fs.readFileSync(path.join(ROOT, 'modernize.html'), 'utf8'), 1));
writtenPages.push(writePage('uslugi/index.html', renderServicesHub(), 1));

for (const [route, landing] of Object.entries(LANDINGS)) {
  const cleanRel = route.replace(/^\/+/, ''); // e.g. 'uslugi/1c/'
  writtenPages.push(writePage(path.join(cleanRel, 'index.html'), renderLandingPage(landing), 2));
}

// 4. Integrity check across all generated HTML pages
const errors = [];
for (const pagePath of writtenPages) {
  const html = fs.readFileSync(pagePath, 'utf8');
  if (/\b(href|src)="\/(?!\/)/.test(html)) {
    errors.push(`Root-absolute path left in ${path.relative(ROOT, pagePath)}`);
  }
  const attrRe = /\b(?:href|src)="([^"]+)"/g;
  let m;
  while ((m = attrRe.exec(html)) !== null) {
    const val = m[1];
    if (/^(https?:|mailto:|tel:|#)/.test(val)) continue;
    const cleanVal = val.split('#')[0].split('?')[0];
    if (!cleanVal) continue;
    const target = path.resolve(path.dirname(pagePath), cleanVal);
    if (!fs.existsSync(target)) {
      errors.push(`Broken target "${val}" in ${path.relative(ROOT, pagePath)} -> ${target}`);
    }
  }
}

if (errors.length > 0) {
  console.error('GitHub Pages build errors:\n' + errors.join('\n'));
  process.exit(1);
}

console.log(`Built ${writtenPages.length} GitHub Pages HTML files cleanly into docs/`);
