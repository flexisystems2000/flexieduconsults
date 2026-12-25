/** Generates a generic, clearly labelled editorial illustration, never a news photograph. */
export async function generateNewsImage(prompt:string,apiKey:string,model:string):Promise<{bytes:Uint8Array;mime:string}>{
  if(!prompt.trim()||prompt.length>1000)throw new Error("Invalid image prompt");
  const instruction="Create a landscape editorial illustration for a Nigerian education news website. Clearly illustrative, not a photograph. No real identifiable people, no institutional logos, no readable text, no claims of depicting an actual event. Topic: "+prompt;
  const url="https://generativelanguage.googleapis.com/v1beta/models/"+encodeURIComponent(model)+":generateContent";
  const response=await fetch(url,{method:"POST",headers:{"Content-Type":"application/json","x-goog-api-key":apiKey},body:JSON.stringify({contents:[{parts:[{text:instruction}]}],generationConfig:{responseModalities:["TEXT","IMAGE"]}}),signal:AbortSignal.timeout(45000)});
  if(!response.ok)throw new Error("Image model HTTP "+response.status);
  const data=await response.json();
  const parts=data.candidates?.[0]?.content?.parts??[];
  const image=parts.map((p:{inlineData?:{mimeType:string;data:string}})=>p.inlineData).find((p:{mimeType:string;data:string}|undefined)=>p&&["image/png","image/jpeg","image/webp"].includes(p.mimeType));
  if(!image||typeof image.data!=="string"||image.data.length>12_000_000)throw new Error("Image model returned no valid image");
  const binary=atob(image.data);const bytes=Uint8Array.from(binary,c=>c.charCodeAt(0));
  if(bytes.length===0||bytes.length>8*1024*1024)throw new Error("Generated image exceeds upload limit");
  return {bytes,mime:image.mimeType};
}
