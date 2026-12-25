-- Draft SQL only. Review and test in a non-production project before applying.
-- No changes to existing public.news columns or student MCP permissions.
begin;
create schema if not exists fec_news_private;
revoke all on schema fec_news_private from public, anon, authenticated;
create table if not exists fec_news_private.published_events (
  event_key text primary key check (event_key ~ '^[0-9a-f]{64}$'),
  article_id text not null references public.news(id),
  source_keys text[] not null check (cardinality(source_keys) > 0),
  created_at timestamptz not null default now()
);
alter table fec_news_private.published_events enable row level security;
create index if not exists fec_news_event_sources_gin on fec_news_private.published_events using gin(source_keys);
create or replace function public.fec_publish_news_agent(
  p_event_key text, p_source_keys text[], p_article jsonb
) returns jsonb
language plpgsql security definer set search_path = ''
as $$
declare v_id text; v_slug text; v_title text; v_existing text;
begin
  if p_event_key is null or p_event_key !~ '^[0-9a-f]{64}$'
    or p_source_keys is null or cardinality(p_source_keys) < 1
    or exists(select 1 from unnest(p_source_keys) s where s is null or s !~ '^[0-9a-f]{64}$')
    or jsonb_typeof(p_article) is distinct from 'object'
    or coalesce(length(p_article->>'title'),0) not between 10 and 180
    or coalesce(length(p_article->>'content'),0) not between 500 and 12000
    or coalesce(length(p_article->>'image_url'),0) < 20
    or coalesce(length(p_article->>'meta_description'),0) not between 1 and 160
    or coalesce(length(p_article->>'seo_title'),0) not between 1 and 100
    or coalesce(length(p_article->>'focus_keyword'),0) not between 2 and 120
  then raise exception 'Invalid news publication payload'; end if;
  -- Serialize publication, including overlapping source URLs and title variants.
  perform pg_advisory_xact_lock(73492618);
  v_title := trim(p_article->>'title');
  v_slug := trim(both '-' from regexp_replace(lower(v_title),'[^a-z0-9]+','-','g')) || '-' || left(p_event_key,12);
  select article_id into v_existing from fec_news_private.published_events
    where event_key=p_event_key or source_keys && p_source_keys limit 1;
  if v_existing is null then
    select id into v_existing from public.news
      where slug=v_slug or lower(trim(title))=lower(v_title) limit 1;
  end if;
  if v_existing is not null then return jsonb_build_object('status','duplicate','id',v_existing); end if;
  v_id := gen_random_uuid()::text;
  insert into public.news(id,title,content,image_url,timestamp,seo_title,meta_description,focus_keyword,slug,views)
    values(v_id,v_title,p_article->>'content',p_article->>'image_url',now(),
      p_article->>'seo_title',p_article->>'meta_description',p_article->>'focus_keyword',v_slug,0);
  insert into fec_news_private.published_events(event_key,article_id,source_keys)
    values(p_event_key,v_id,p_source_keys);
  return jsonb_build_object('status','published','id',v_id,'slug',v_slug);
end;
$$;
revoke all on function public.fec_publish_news_agent(text,text[],jsonb) from public, anon, authenticated;
grant execute on function public.fec_publish_news_agent(text,text[],jsonb) to service_role;
commit;
