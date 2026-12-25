import {readSource,readArticle,isFresh,normalizeTitle,type Source} from "./sources.ts";
import {draftStory} from "./editor.ts";
import {generateNewsImage} from "./image.ts";
import {uploadNewsImage} from "./cloudinary.ts";
import {publishNews} from "./publish.ts";
const env=(k:string)=>Deno.env.get(k)??"";
function equalSecret(a:string,b:string):boolean{const x=new TextEncoder().encode(a),y=new TextEncoder().encode(b);let diff=x.length^y.length;for(let i=0;i<Math.max(x.length,y.length);i++)diff|=(x[i]??0)^(y[i]??0);return diff===0;}
async function hash(s:string):Promise<string>{const d=await crypto.subtle.digest("SHA-256",new TextEncoder().encode(s));return Array.from(new Uint8Array(d),v=>v.toString(16).padStart(2,"0")).join("");}
Deno.serve(async(req)=>{
  if(req.method!=="POST")return Response.json({error:"Method not allowed"},{status:405});
  const secret=env("FEC_NEWS_AGENT_SECRET");
  if(secret.length<32||!equalSecret(req.headers.get("x-fec-agent-secret")??"",secret))return Response.json({error:"Unauthorized"},{status:401});
  try{
    const sources:Source[]=JSON.parse(env("FEC_NEWS_SOURCES")||"[\n  {\n    \"name\": \"JAMB\",\n    \"feed\": \"https://www.jamb.gov.ng/News\",\n    \"primary\": true,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"WAEC\",\n    \"feed\": \"https://www.waecnigeria.org/news\",\n    \"primary\": true,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"NECO\",\n    \"feed\": \"https://neco.gov.ng/\",\n    \"primary\": true,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"Federal Ministry of Education\",\n    \"feed\": \"https://education.gov.ng/\",\n    \"primary\": true,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"NUC\",\n    \"feed\": \"https://www.nuc.edu.ng/category/news/\",\n    \"primary\": true,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"Myschool\",\n    \"feed\": \"https://myschool.ng/news/feeds\",\n    \"page\": \"https://myschool.ng/\",\n    \"primary\": false,\n    \"mode\": \"auto\"\n  },\n  {\n    \"name\": \"PUNCH Education\",\n    \"feed\": \"https://rss.punchng.com/v1/category/education\",\n    \"page\": \"https://punchng.com/topics/education/\",\n    \"primary\": false,\n    \"mode\": \"auto\"\n  },\n  {\n    \"name\": \"Premium Times\",\n    \"feed\": \"https://www.premiumtimesng.com/category/education/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"DTW Tutorials\",\n    \"feed\": \"https://dtwtutorials.com/category/academic/news/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"MySchoolGist\",\n    \"feed\": \"https://myschoolgist.com/section/education/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"Edugist\",\n    \"feed\": \"https://edugist.org/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"CampusInfo\",\n    \"feed\": \"https://www.campusinfo.com.ng/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"StudyPlace\",\n    \"feed\": \"https://studyplace.ng/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  },\n  {\n    \"name\": \"Daily Post\",\n    \"feed\": \"https://dailypost.ng/education/\",\n    \"primary\": false,\n    \"mode\": \"html\"\n  }\n]\n");
    if(!Array.isArray(sources)||sources.length===0||sources.length>20||sources.some(s=>!s||typeof s.name!=="string"||typeof s.feed!=="string"))return Response.json({error:"Configure 1–20 approved sources"},{status:503});
    const results=await Promise.allSettled(sources.map(readSource));
    const stories=results.flatMap(r=>r.status==="fulfilled"?r.value:[]).filter(story=>isFresh(story));
    const groups=new Map<string,typeof stories>();
    for(const s of stories){const key=normalizeTitle(s.title);if(key.length<15)continue;const group=groups.get(key)??[];if(!group.some(x=>x.source===s.source||new URL(x.url).hostname===new URL(s.url).hostname))group.push(s);groups.set(key,group);}
    const candidates=[...groups.values()].filter(g=>g.some(s=>s.primary)||g.length>=2).slice(0,5);
    const key=env("GEMINI_API_KEY");if(!key)return Response.json({error:"Editorial provider not configured",discovered:stories.length,candidates:candidates.length},{status:503});
    const model=env("FEC_NEWS_MODEL")||"gemini-2.5-flash";
    const live=env("FEC_NEWS_LIVE")!=="false";
    const drafts=[];
    const cloud={cloudName:env("CLOUDINARY_CLOUD_NAME"),apiKey:env("CLOUDINARY_API_KEY"),apiSecret:env("CLOUDINARY_API_SECRET")};
    if(live&&(!cloud.cloudName||!cloud.apiKey||!cloud.apiSecret))return Response.json({error:"Live image configuration missing"},{status:503});
    for(const group of candidates.slice(0,2)){
      try{
        const evidence=await Promise.all(group.map(async s=>{const source=sources.find(x=>x.name===s.source);if(!source)return null;try{const body=await readArticle(s,source);return body.length>=200?{...s,summary:body}:null;}catch{return null;}}));
        const verified=evidence.filter((s):s is NonNullable<typeof s>=>s!==null);
        if(!(verified.some(s=>s.primary)||verified.length>=2)){drafts.push({status:"insufficient-article-evidence"});continue;}
        const draft=await draftStory(verified,key,model);
        const article_key=await hash(normalizeTitle(group[0].title));
        if(!draft.publishable){drafts.push({article_key,status:"rejected",reason:draft.reason});continue;}
        if(!live){drafts.push({article_key,status:"dry-run",sources:group,draft});continue;}
        const sourceKeys=await Promise.all(verified.map(s=>hash(s.url)));
        const image=await generateNewsImage(draft.image_prompt,key,env("FEC_NEWS_IMAGE_MODEL")||"gemini-2.5-flash-image");
        const imageUrl=await uploadNewsImage(image.bytes,image.mime,article_key,cloud);
        const result=await publishNews(article_key,sourceKeys,draft,imageUrl);
        drafts.push({article_key,...result});
      }catch{drafts.push({status:"failed",sources:group.map(s=>s.url)});}
    }
    return Response.json({mode:live?"live":"dry-run",discovered:stories.length,candidates:candidates.length,feed_failures:results.filter(r=>r.status==="rejected").length,drafts});
  }catch{ return Response.json({error:"Agent configuration or processing failed"},{status:500}); }
});
