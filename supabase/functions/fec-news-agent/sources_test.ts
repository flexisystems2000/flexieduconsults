import {readFeed,isFresh,normalizeTitle} from "./sources.ts";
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
