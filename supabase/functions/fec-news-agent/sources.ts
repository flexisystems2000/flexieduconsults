/** Configured, HTTPS-only RSS/Atom discovery. Feed content is untrusted. */
export type Source = { name: string; feed: string; primary?: boolean; page?: string; mode?: "rss"|"html"|"auto"; articlePattern?: string };
export type Story = { source: string; primary: boolean; title: string; url: string; summary: string; published: string };
const entity: Record<string,string> = {amp:"&",lt:"<",gt:">",quot:'"',apos:"'"};
function decode(s:string):string {
  return s.replace(/<!\[CDATA\[([\s\S]*?)\]\]>/g,"$1").replace(/<[^>]*>/g," ").replace(/&(#x[0-9a-f]+|#\d+|amp|lt|gt|quot|apos);/gi,(_,v:string)=>{
    if(v[0]==="#"){const n=v[1].toLowerCase()==="x"?parseInt(v.slice(2),16):Number(v.slice(1)); return n>0&&n<=0x10ffff?String.fromCodePoint(n):" ";}
    return entity[v.toLowerCase()]??" ";
  }).replace(/\s+/g," ").trim();
}
function tag(block:string,name:string):string {
  const escaped=name.replace(/[.*+?^${}()|[\]\\]/g,"\\$&");
  return block.match(new RegExp("<"+escaped+"(?:\\s[^>]*)?>([\\s\\S]*?)<\\/"+escaped+"\\s*>","i"))?.[1]??"";
}
function link(block:string):string {
  return block.match(/<link\b[^>]*\bhref=["']([^"']+)["'][^>]*>/i)?.[1]??tag(block,"link");
}
function safeUrl(raw:string):string|null {
  try{const u=new URL(decode(raw)); if(u.protocol!=="https:"||u.username||u.password) return null; return u.href;}catch{return null;}
}
async function limitedText(response:Response,max:number):Promise<string>{
  if(!response.body) return ""; const reader=response.body.getReader(); const chunks:Uint8Array[]=[]; let size=0;
  try{while(true){const {done,value}=await reader.read();if(done)break;size+=value.length;if(size>max)throw new Error("Feed exceeds size limit");chunks.push(value);}}
  finally{reader.releaseLock();}
  const all=new Uint8Array(size);let pos=0;for(const c of chunks){all.set(c,pos);pos+=c.length;}return new TextDecoder().decode(all);
}
export async function readFeed(source:Source):Promise<Story[]>{
  const feed=safeUrl(source.feed);if(!feed)throw new Error("Invalid feed URL");
  const res=await fetch(feed,{redirect:"error",signal:AbortSignal.timeout(12000),headers:{accept:"application/rss+xml, application/atom+xml, application/xml, text/xml"}});
  if(!res.ok)throw new Error("Feed HTTP "+res.status);
  const xml=await limitedText(res,1_000_000);const blocks=xml.match(/<(?:item|entry)\b[\s\S]*?<\/(?:item|entry)\s*>/gi)??[];
  return blocks.slice(0,30).flatMap(block=>{
    const url=safeUrl(link(block));const title=decode(tag(block,"title")).slice(0,300);
    const published=decode(tag(block,"pubDate")||tag(block,"published")||tag(block,"updated"));
    const summary=decode(tag(block,"description")||tag(block,"summary")||tag(block,"content")).slice(0,2500);
    if(!url||!title||!Number.isFinite(Date.parse(published)))return [];
    return [{source:source.name,primary:source.primary===true,title,url,summary,published:new Date(published).toISOString()}];
  });
}
export function normalizeTitle(s:string):string{return s.toLowerCase().normalize("NFKD").replace(/[^a-z0-9]+/g," ").trim();}
export function isFresh(story:Story,now=Date.now()):boolean{const age=now-Date.parse(story.published);return age>=-300000&&age<=48*3600000;}

/** Hybrid HTML/RSS discovery. Configure HTML pages and optional selectors per source. */
export type HybridSource = Source;
function publicUrl(raw:string,base?:string):string|null{
  try{const u=new URL(raw,base);const h=u.hostname.toLowerCase();
    if(u.protocol!=="https:"||u.username||u.password||!h.includes(".")||h==="localhost"||h.endsWith(".local")||/^[\d.]+$/.test(h)||h.includes(":"))return null;
    return u.href;
  }catch{return null;}
}
function htmlText(s:string):string{return decode(s.replace(/<(script|style|nav|footer|header|aside)\b[^>]*>[\s\S]*?<\/\1\s*>/gi," ").replace(/<br\s*\/?>/gi," "));}
function attr(s:string,key:string):string{return s.match(new RegExp("\\b"+key+"\\s*=\\s*[\"']([^\"']+)[\"']","i"))?.[1]??"";}
function sameHost(url:string,base:string):boolean{return new URL(url).hostname===new URL(base).hostname;}
function articleBlocks(html:string):string[]{
  return html.match(/<article\b[^>]*>[\s\S]*?<\/article\s*>/gi)??[];
}
function htmlDate(block:string):string{
  const t=block.match(/<time\b[^>]*>/i)?.[0]??"";
  const meta=block.match(/<meta\b[^>]*(?:article:published_time|datePublished)[^>]*>/i)?.[0]??"";
  return attr(t,"datetime")||attr(meta,"content")||htmlText(block.match(/<time\b[^>]*>[\s\S]*?<\/time\s*>/i)?.[0]??"");
}
async function getHtml(url:string):Promise<string>{
  const res=await fetch(url,{redirect:"error",signal:AbortSignal.timeout(12000),headers:{accept:"text/html,application/xhtml+xml"}});
  if(!res.ok)throw new Error("HTML HTTP "+res.status);
  return limitedText(res,1_500_000);
}
export async function readHtml(source:HybridSource):Promise<Story[]>{
  const page=publicUrl(source.page||source.feed);if(!page)throw new Error("Invalid HTML source");
  const html=await getHtml(page);const blocks=articleBlocks(html);
  const candidates=blocks.length?blocks:[html];
  const found=new Map<string,Story>();
  const pattern=source.articlePattern?new RegExp(source.articlePattern):null;
  for(const block of candidates.slice(0,40)){
    const anchors=block.match(/<a\b[^>]*>[\s\S]*?<\/a\s*>/gi)??[];
    for(const a of anchors){
      const open=a.match(/<a\b[^>]*>/i)?.[0]??"";
      const url=publicUrl(attr(open,"href"),page);
      const title=htmlText(a).slice(0,300);
      if(!url||!sameHost(url,page)||title.length<20||url===page||found.has(url))continue;
      if(pattern&&!pattern.test(new URL(url).pathname))continue;
      const published=htmlDate(block);
      if(!Number.isFinite(Date.parse(published)))continue;
      const summary=htmlText(block).slice(0,2500);
      found.set(url,{source:source.name,primary:source.primary===true,title,url,summary,published:new Date(published).toISOString()});
    }
  }
  return [...found.values()].slice(0,30);
}
export async function readSource(source:HybridSource):Promise<Story[]>{
  if(source.mode==="html")return readHtml(source);
  if(source.mode==="rss"||!source.page)return readFeed(source);
  try{const stories=await readFeed(source);if(stories.length)return stories;}catch{/* HTML fallback */}
  return readHtml(source);
}
/** Retrieve article evidence without following redirects or leaving the approved source host. */
export async function readArticle(story:Story,source:HybridSource):Promise<string>{
  const page=publicUrl(source.page||source.feed);const url=publicUrl(story.url);
  if(!page||!url||!sameHost(url,page))throw new Error("Article outside approved source");
  const html=await getHtml(url);const blocks=articleBlocks(html);
  const body=blocks.sort((a,b)=>b.length-a.length)[0]??html.match(/<main\b[^>]*>[\s\S]*?<\/main\s*>/i)?.[0]??"";
  return htmlText(body).slice(0,18000);
}
