import {readFeed,isFresh,normalizeTitle,type Source} from "./sources.ts";
import {draftStory} from "./editor.ts";
const env=(k:string)=>Deno.env.get(k)??"";
function equalSecret(a:string,b:string):boolean{const x=new TextEncoder().encode(a),y=new TextEncoder().encode(b);let diff=x.length^y.length;for(let i=0;i<Math.max(x.length,y.length);i++)diff|=(x[i]??0)^(y[i]??0);return diff===0;}
async function hash(s:string):Promise<string>{const d=await crypto.subtle.digest("SHA-256",new TextEncoder().encode(s));return Array.from(new Uint8Array(d),v=>v.toString(16).padStart(2,"0")).join("");}
Deno.serve(async(req)=>{
  if(req.method!=="POST")return Response.json({error:"Method not allowed"},{status:405});
  const secret=env("FEC_NEWS_AGENT_SECRET");
  if(secret.length<32||!equalSecret(req.headers.get("x-fec-agent-secret")??"",secret))return Response.json({error:"Unauthorized"},{status:401});
  try{
    const sources:Source[]=JSON.parse(env("FEC_NEWS_SOURCES")||"[]");
    if(!Array.isArray(sources)||sources.length===0||sources.length>12||sources.some(s=>!s||typeof s.name!=="string"||typeof s.feed!=="string"))return Response.json({error:"Configure 1–12 approved RSS sources"},{status:503});
    const results=await Promise.allSettled(sources.map(readFeed));
    const stories=results.flatMap(r=>r.status==="fulfilled"?r.value:[]).filter(story=>isFresh(story));
    const groups=new Map<string,typeof stories>();
    for(const s of stories){const key=normalizeTitle(s.title);if(key.length<15)continue;const group=groups.get(key)??[];if(!group.some(x=>x.source===s.source))group.push(s);groups.set(key,group);}
    const candidates=[...groups.values()].filter(g=>g.some(s=>s.primary)||g.length>=2).slice(0,5);
    const key=env("GEMINI_API_KEY");if(!key)return Response.json({error:"Editorial provider not configured",discovered:stories.length,candidates:candidates.length},{status:503});
    const model=env("FEC_NEWS_MODEL")||"gemini-2.5-flash";
    const drafts=[];
    for(const group of candidates){try{const draft=await draftStory(group,key,model);drafts.push({article_key:await hash(normalizeTitle(group[0].title)),sources:group,draft});}catch{drafts.push({error:"Draft rejected or unavailable",sources:group.map(s=>s.url)});}}
    // No production writes in this initial implementation. Image generation,
    // deduplication and atomic publication must be added before enabling live mode.
    return Response.json({mode:"dry-run",discovered:stories.length,candidates:candidates.length,feed_failures:results.filter(r=>r.status==="rejected").length,drafts});
  }catch{ return Response.json({error:"Agent configuration or processing failed"},{status:500}); }
});
