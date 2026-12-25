import type {Draft} from "./editor.ts";
export async function publishNews(eventKey:string,sourceKeys:string[],draft:Draft,imageUrl:string):Promise<{status:string;id:string;slug?:string}>{
  const base=Deno.env.get("SUPABASE_URL")??"";
  const key=Deno.env.get("SUPABASE_SERVICE_ROLE_KEY")??"";
  if(!base||!key)throw new Error("Supabase service credentials unavailable");
  const endpoint=new URL("/rest/v1/rpc/fec_publish_news_agent",base);
  if(endpoint.protocol!=="https:")throw new Error("Invalid Supabase endpoint");
  const res=await fetch(endpoint,{method:"POST",headers:{apikey:key,authorization:"Bearer "+key,"Content-Type":"application/json"},body:JSON.stringify({p_event_key:eventKey,p_source_keys:sourceKeys,p_article:{title:draft.title,content:draft.content,image_url:imageUrl,seo_title:draft.seo_title,meta_description:draft.meta_description,focus_keyword:draft.focus_keyword}}),signal:AbortSignal.timeout(15000)});
  if(!res.ok)throw new Error("Publishing RPC HTTP "+res.status);
  const data=await res.json();
  if(!data||!["published","duplicate"].includes(data.status)||typeof data.id!=="string")throw new Error("Invalid publishing RPC response");
  return data;
}
