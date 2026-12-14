"""Builds the article folders. Input: work.json (list of articles with block HTML) and media.json (WordPress media list).
Usage: python build_backup.py work.json media.json <folder with images> <output folder>"""
import json, re, sys, html, os, shutil, hashlib, urllib.request
work, media, imgdir, out = sys.argv[1:5]
M = {m['source_url'].split('/')[-1]: m for m in json.load(open(media, encoding='utf8'))}
txt = lambda h: html.unescape(re.sub(r'<[^>]+>', '', h)).strip()
def inline(h):
    h = re.sub(r'<a [^>]*href="([^"]*)"[^>]*>(.*?)</a>', r'[\2](\1)', h, flags=re.S)
    h = re.sub(r'</?(strong|b)>', '**', h); h = re.sub(r'</?(em|i)>', '*', h); h = re.sub(r'</?code>', '`', h)
    return html.unescape(re.sub(r'<[^>]+>', '', h)).strip()
def to_md(c):
    o = []
    for name, body in re.findall(r'<!-- wp:([\w-]+)[^\n]*?-->\n(.*?)\n<!-- /wp:\1 -->', c, re.S):
        if name == 'heading':
            n = int(re.search(r'<h(\d)', body)[1]); o.append('#' * n + ' ' + inline(body))
        elif name == 'paragraph': o.append(inline(body))
        elif name == 'list':
            tick = (lambda i: f'{i}. ') if '<ol' in body else (lambda i: '- ')
            o.append('\n'.join(tick(i) + inline(x) for i, x in enumerate(re.findall(r'<li[^>]*>(.*?)</li>', body, re.S), 1)))
        elif name == 'table':
            rows = [[inline(x) for x in re.findall(r'<t[hd][^>]*>(.*?)</t[hd]>', r, re.S)] for r in re.findall(r'<tr>(.*?)</tr>', body, re.S)]
            o.append('\n'.join(['| ' + ' | '.join(rows[0]) + ' |', '|' + ' --- |' * len(rows[0])] + ['| ' + ' | '.join(r) + ' |' for r in rows[1:]]))
        elif name == 'image':
            s = re.search(r'src="([^"]+)"', body)[1]; a = re.search(r'alt="([^"]*)"', body)[1]
            o.append(f'![{html.unescape(a)}]({s})\n\n*{txt(re.search(r"<figcaption[^>]*>(.*?)</figcaption>", body, re.S)[1])}*')
        else: o.append('```\n' + txt(body) + '\n```')
    return '\n\n'.join(o) + '\n'
index = []
for p in json.load(open(work, encoding='utf8')):
    d = os.path.join(out, p['folder']); shutil.rmtree(d, ignore_errors=True); os.makedirs(os.path.join(d, 'images'))
    c = p.pop('content'); imgs = []
    for f in dict.fromkeys(re.findall(r'src="[^"]*/([^"/]+)"', c)):
        m = M[f]; t = os.path.join(d, 'images', f); s = os.path.join(imgdir, f)
        if os.path.exists(s): shutil.copy(s, t)
        else:
            q = urllib.request.Request(m['source_url'], headers={'User-Agent': 'Mozilla/5.0'})
            open(t, 'wb').write(urllib.request.urlopen(q, timeout=60).read())
        assert os.path.getsize(t) > 20000, f
        imgs.append(dict(file=f, wp_id=m['id'], title=txt(m['title']['rendered']), alt=m['alt_text'], caption=txt(m['caption']['rendered']), description=txt(re.sub(r'<p class="attachment">.*?</p>', '', m['description']['rendered'], flags=re.S))))
        c = re.sub(r'src="[^"]*/' + re.escape(f) + '"', f'src="images/{f}"', c)
    p['images'] = imgs
    head = ['---', f'article: {p["article"]}', f'state: {p["state"]}', f'title: {json.dumps(p["title"], ensure_ascii=False)}', f'slug: {p["slug"]}', f'seo_title: {json.dumps(p["seo_title"], ensure_ascii=False)}', f'seo_description: {json.dumps(p["seo_description"], ensure_ascii=False)}', f'focus_keyword: {p["focus_keyword"]}', '---', '']
    cell = lambda v: str(v).replace('|', '/')
    seo = ['## SEO details', '', '| Field | Value |', '| --- | --- |'] + [f'| {k} | {cell(v)} |' for k, v in (('SEO title', p['seo_title']), ('Meta description', p['seo_description']), ('URL slug', p['slug']), ('Focus keyword', p['focus_keyword']), ('Post title (H1)', p['title']), ('Status', p['state']))]
    seo += ['', '## Image SEO', '', '| Image | Title | Alt text | Caption | Description |', '| --- | --- | --- | --- | --- |'] + [f'| ![](images/{i["file"]}) | {cell(i["title"])} | {cell(i["alt"])} | {cell(i["caption"])} | {cell(i["description"])} |' for i in imgs]
    for n, b in (('article.md', '\n'.join(head) + '\n' + to_md(c) + '\n---\n\n' + '\n'.join(seo) + '\n'), ('content.html', c), ('post.json', json.dumps(p, ensure_ascii=False, indent=2) + '\n')):
        open(os.path.join(d, n), 'w', encoding='utf8', newline='\n').write(b)
    print(p['article'], len(imgs), 'images', len(to_md(c).split()), 'words')
    index.append(dict(article=p['article'], folder=p['folder'], wp_id=p['wp_id'], state=p['state'], title=p['title'], hash=hashlib.sha256((c + json.dumps(p, sort_keys=True)).encode()).hexdigest()[:16]))
open(os.path.join(out, 'articles.json'), 'w', encoding='utf8', newline='\n').write(json.dumps(index, ensure_ascii=False, indent=2) + '\n')
row = lambda x: f"| {x['article']} | [{x['title']}](<{x['folder']}/article.md>) | {x['state']} |"
open(os.path.join(out, 'README.md'), 'w', encoding='utf8', newline='\n').write('# bbusiness.online articles\n\nBackup of every article with its images and SEO details. The number before the dot is the CRM (1 is Zoho CRM). The number after the dot is the article.\n\n| No. | Article | Status |\n| --- | --- | --- |\n' + '\n'.join(map(row, index)) + '\n\n## What is in each folder\n\n- **article.md**: the article to read, with images and SEO details\n- **content.html**: the exact WordPress content\n- **post.json**: title, slug, SEO fields and image details\n- **images**: the original screenshots\n\n## How an article goes back to the website\n\nThe small plugin in `bb-articles-sync` is written but not tested or installed yet. Once it is installed, in WordPress open **Tools > BB Articles** and press **Restore**. It brings back the text, images, slug and SEO fields as a draft. New articles added here arrive on the website as drafts. It never publishes anything.\n')
