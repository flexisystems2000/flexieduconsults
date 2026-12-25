import {readFeed,readSource,readArticle,isFresh,normalizeTitle} from "./sources.ts";
function assert(value:unknown,message:string){if(!value)throw new Error(message);}
Deno.test("freshness rejects old and future items",()=>{
  const now=Date.parse("2026-12-25T12:00:00Z");
  const base={source:"Test",primary:false,title:"Education news",url:"https://example.org/a",summary:"summary"};
  assert(isFresh({...base,published:"2026-12-25T11:00:00Z"},now),"fresh item");
  assert(!isFresh({...base,published:"2026-12-22T11:00:00Z"},now),"old item");
  assert(!isFresh({...base,published:"2026-12-26T11:00:00Z"},now),"future item");
  assert(normalizeTitle("JAMB: UTME update!")===normalizeTitle("JAMB UTME update"),"normalization");
});
Deno.test("RSS parser accepts safe links and strips markup",async()=>{
  const original=globalThis.fetch;
  globalThis.fetch=()=>Promise.resolve(new Response(`<rss><channel><item><title>JAMB &amp; UTME update</title><link>https://example.org/news</link><description><![CDATA[<p>Important update</p>]]></description><pubDate>Fri, 25 Dec 2026 11:00:00 GMT</pubDate></item><item><title>Bad link</title><link>http://example.org/bad</link><pubDate>Fri, 25 Dec 2026 11:00:00 GMT</pubDate></item></channel></rss>`));
  try{const items=await readFeed({name:"Test",feed:"https://example.org/feed"});assert(items.length===1,"unsafe item rejected");assert(items[0].title==="JAMB & UTME update","entity decoded");assert(items[0].summary==="Important update","markup stripped");}
  finally{globalThis.fetch=original;}
});

Deno.test("auto mode falls back from invalid RSS to HTML and reads full article",async()=>{
  const original=globalThis.fetch;
  globalThis.fetch=(input)=>{
    const url=String(input);
    if(url.endsWith("/feed"))return Promise.resolve(new Response("not xml"));
    if(url.endsWith("/news"))return Promise.resolve(new Response('<article><a href="/story">JAMB announces important education update</a><time datetime="2026-12-25T11:00:00Z"></time></article>'));
    return Promise.resolve(new Response('<main><p>Verified article evidence about the education announcement.</p></main>'));
  };
  try{
    const source={name:"Test",feed:"https://example.org/feed",page:"https://example.org/news",mode:"auto" as const};
    const items=await readSource(source);
    assert(items.length===1,"HTML fallback");
    assert((await readArticle(items[0],source)).includes("Verified article evidence"),"full article");
    let rejected=false;
    try{await readArticle({...items[0],url:"https://other.example/story"},source);}catch{rejected=true;}
    assert(rejected,"cross-domain article rejected");
  }finally{globalThis.fetch=original;}
});
