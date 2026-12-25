/** Configured, HTTPS-only RSS/Atom discovery. Feed content is untrusted. */
export type Source = { name: string; feed: string; primary?: boolean };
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
