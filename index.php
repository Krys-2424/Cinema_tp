<?php
$ratingsFile = __DIR__ . '/ratings.json';
function loadRatings($f){if(file_exists($f)){$d=json_decode(file_get_contents($f),true);return is_array($d)?$d:[];}return[];}
function saveRatings($f,$r){file_put_contents($f,json_encode($r,JSON_PRETTY_PRINT));}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $in=json_decode(file_get_contents('php://input'),true);
  if(isset($in['movieId'],$in['rating'])){
    $r=loadRatings($ratingsFile);$id=preg_replace('/[^a-z0-9_]/','',  $in['movieId']);$n=max(1,min(10,(int)$in['rating']));
    if(!isset($r[$id]))$r[$id]=['total'=>0,'count'=>0];
    $r[$id]['total']+=$n;$r[$id]['count']++;saveRatings($ratingsFile,$r);
    header('Content-Type: application/json');
    echo json_encode(['success'=>true,'average'=>round($r[$id]['total']/$r[$id]['count'],1),'count'=>$r[$id]['count']]);exit;
  }
  header('Content-Type: application/json');echo json_encode(['success'=>false]);exit;
}
$init=[];foreach(loadRatings($ratingsFile) as $id=>$d){if($d['count']>0)$init[$id]=['average'=>round($d['total']/$d['count'],1),'count'=>$d['count']];}
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/><meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>CinéVault — Recommandations de Films</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;0,700;1,300;1,600&family=Barlow:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
:root{--bg:#080810;--bg2:#0f0f1a;--bg3:#161625;--card:#12121e;--gold:#c8a84b;--gold2:#e8c97a;--red:#e05252;--white:#f0ede6;--grey:#8a8a9a;--border:rgba(200,168,75,.18);--radius:12px;--ff-head:'Cormorant Garamond',Georgia,serif;--ff-body:'Barlow',sans-serif;--shadow:0 20px 60px rgba(0,0,0,.7)}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--white);font-family:var(--ff-body);font-size:15px;line-height:1.65;min-height:100vh;overflow-x:hidden}
a{color:inherit;text-decoration:none}button{cursor:pointer;border:none;background:none;font-family:var(--ff-body)}img{display:block}
body::before{content:'';position:fixed;inset:0;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");pointer-events:none;z-index:1000;opacity:.5}
/* HEADER */
header{position:relative;padding:60px 40px 50px;text-align:center;overflow:hidden}
header::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 50% -20%,rgba(200,168,75,.12) 0%,transparent 70%);pointer-events:none}
.filmstrip{display:flex;justify-content:center;margin-bottom:30px;opacity:.35}
.filmstrip-hole{width:20px;height:14px;border:2px solid var(--gold);border-radius:3px;margin:0 4px}
.site-logo{font-family:var(--ff-head);font-size:clamp(48px,8vw,96px);font-weight:700;letter-spacing:-.01em;line-height:1;background:linear-gradient(135deg,var(--gold2) 0%,var(--gold) 50%,#a07830 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:12px}
.site-tagline{font-weight:300;font-size:13px;letter-spacing:.3em;text-transform:uppercase;color:var(--grey)}
.gold-line{width:80px;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);margin:24px auto}
/* STATS */
.stats-bar{display:flex;gap:30px;padding:14px 40px;justify-content:center;flex-wrap:wrap;border-bottom:1px solid rgba(255,255,255,.04);margin-bottom:6px}
.stat-item{text-align:center}.stat-num{font-family:var(--ff-head);font-size:22px;font-weight:700;color:var(--gold)}.stat-label{font-size:11px;color:var(--grey);letter-spacing:.1em;text-transform:uppercase}
/* SEARCH */
.search-wrap{display:flex;justify-content:center;padding:20px 40px 8px}
.search-input{width:100%;max-width:520px;padding:12px 20px 12px 44px;background:var(--bg3);border:1px solid rgba(255,255,255,.07);border-radius:50px;color:var(--white);font-family:var(--ff-body);font-size:14px;outline:none;transition:border-color .25s;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24'%3E%3Cpath d='M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z' stroke='%238a8a9a' stroke-width='2' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:16px center}
.search-input:focus{border-color:var(--gold)}.search-input::placeholder{color:var(--grey)}
/* FILTERS */
.filters-wrap{display:flex;align-items:center;justify-content:center;flex-wrap:wrap;gap:8px;padding:16px 40px 36px}
.filter-btn{padding:7px 18px;border-radius:50px;border:1px solid var(--border);background:var(--bg3);color:var(--grey);font-size:11px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;transition:all .25s}
.filter-btn:hover{border-color:var(--gold);color:var(--gold)}.filter-btn.active{background:var(--gold);color:var(--bg);border-color:var(--gold);font-weight:600}
.section-count{font-size:12px;color:var(--grey);padding:0 40px 16px;text-align:right;opacity:.7}
/* GRID */
.movies-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:22px;padding:0 40px 60px;max-width:1700px;margin:0 auto}
.no-results{text-align:center;padding:60px 20px;color:var(--grey);font-size:15px;grid-column:1/-1}
/* CARD */
.movie-card{position:relative;border-radius:var(--radius);overflow:hidden;background:var(--card);border:1px solid rgba(255,255,255,.05);cursor:pointer;transition:transform .3s ease,box-shadow .3s ease;animation:fadeInUp .45s ease both}
.movie-card:hover{transform:translateY(-8px) scale(1.015);box-shadow:var(--shadow),0 0 0 1px var(--border)}
@keyframes fadeInUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
/* POSTER ZONE */
.card-poster{position:relative;width:100%;aspect-ratio:2/3;overflow:hidden;background:#12122a}
/* shimmer */
.card-shimmer{position:absolute;inset:0;background:linear-gradient(90deg,#12122a 0%,#1e1e3a 50%,#12122a 100%);background-size:200% 100%;animation:sh 1.6s infinite linear;z-index:1}
@keyframes sh{0%{background-position:200% 0}100%{background-position:-200% 0}}
/* placeholder text (shows after timeout) */
.card-ph-text{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:12px;text-align:center;z-index:2;opacity:0;transition:opacity .4s}
.card-ph-text.show{opacity:1}
.ph-icon{opacity:.22}
.ph-title{font-family:var(--ff-head);font-size:13px;font-weight:600;color:rgba(240,237,230,.5);line-height:1.3}
.ph-year{font-size:10px;color:var(--grey)}
/* image */
.card-poster img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:3;opacity:0;transition:opacity .5s ease}
.card-poster img.show{opacity:1}
.movie-card:hover .card-poster img.show{transform:scale(1.06);filter:brightness(.75);transition:transform .5s ease,filter .4s,opacity .5s ease}
/* overlay */
.card-overlay{position:absolute;inset:0;background:linear-gradient(0deg,rgba(8,8,16,.95) 0%,rgba(8,8,16,.3) 45%,transparent 70%);display:flex;flex-direction:column;justify-content:flex-end;padding:14px;opacity:0;transition:opacity .3s;z-index:4}
.movie-card:hover .card-overlay{opacity:1}
.card-play-btn{width:44px;height:44px;background:rgba(200,168,75,.9);border-radius:50%;display:flex;align-items:center;justify-content:center;align-self:center;margin-bottom:12px;box-shadow:0 4px 20px rgba(200,168,75,.4);transition:transform .2s}
.card-play-btn:hover{transform:scale(1.1);background:var(--gold2)}.card-play-btn svg{margin-left:3px}
.card-mini-synopsis{font-size:11px;color:rgba(240,237,230,.8);line-height:1.5;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.badge-classic{position:absolute;top:10px;right:10px;background:linear-gradient(135deg,var(--gold) 0%,#a07830 100%);color:var(--bg);font-size:8px;font-weight:600;letter-spacing:.15em;text-transform:uppercase;padding:3px 8px;border-radius:4px;z-index:5}
.badge-genre{position:absolute;top:10px;left:10px;background:rgba(8,8,16,.75);backdrop-filter:blur(8px);color:var(--grey);font-size:8px;font-weight:500;letter-spacing:.1em;text-transform:uppercase;padding:3px 8px;border-radius:4px;border:1px solid rgba(255,255,255,.1);z-index:5}
.badge-studio{position:absolute;bottom:10px;right:10px;font-size:8px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;padding:3px 8px;border-radius:4px;z-index:5}
.badge-studio.ghibli{background:rgba(71,133,87,.85);color:#b8f0c4}
.badge-studio.pixar{background:rgba(58,90,170,.85);color:#b8cbff}
.badge-studio.disney{background:rgba(10,60,140,.85);color:#b0d4ff}
.badge-studio.dreamworks{background:rgba(140,90,10,.85);color:#ffe4b0}
.badge-studio.spielberg{background:rgba(130,30,30,.85);color:#ffc0c0}
.badge-studio.tarantino{background:rgba(80,10,10,.85);color:#ffaaaa}
.badge-studio.france{background:rgba(0,50,120,.85);color:#aac8ff}
.card-info{padding:12px 14px 14px}
.card-title{font-family:var(--ff-head);font-size:16px;font-weight:600;line-height:1.25;margin-bottom:3px;color:var(--white)}
.card-meta{font-size:11px;color:var(--grey);letter-spacing:.04em;margin-bottom:8px}
.card-rating{display:flex;align-items:center;gap:8px}
.rating-stars-display{display:flex;gap:2px}
.star-dot{width:5px;height:5px;border-radius:50%;background:var(--bg3)}.star-dot.filled{background:var(--gold)}
.rating-text{font-size:11px;color:var(--grey)}.rating-score{font-family:var(--ff-head);font-size:15px;font-weight:600;color:var(--gold)}
/* MODAL */
.modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.85);backdrop-filter:blur(8px);z-index:500;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:opacity .35s}
.modal-backdrop.open{opacity:1;pointer-events:all}
.modal{background:var(--bg2);border:1px solid var(--border);border-radius:18px;width:100%;max-width:920px;max-height:90vh;overflow-y:auto;position:relative;transform:translateY(30px) scale(.97);transition:transform .35s ease;box-shadow:0 40px 100px rgba(0,0,0,.8)}
.modal-backdrop.open .modal{transform:translateY(0) scale(1)}
.modal-close{position:sticky;top:16px;float:right;margin:16px 16px 0 0;width:36px;height:36px;background:rgba(255,255,255,.08);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--grey);font-size:18px;transition:background .2s,color .2s;z-index:10}
.modal-close:hover{background:var(--red);color:#fff}
.modal-body{display:grid;grid-template-columns:230px 1fr;gap:0;clear:both}
/* modal poster */
.modal-poster-wrap{width:230px;flex-shrink:0;border-radius:0 0 0 18px;overflow:hidden;min-height:345px;background:#12122a;position:relative}
.modal-shimmer{position:absolute;inset:0;background:linear-gradient(90deg,#12122a 0%,#1e1e3a 50%,#12122a 100%);background-size:200% 100%;animation:sh 1.6s infinite linear}
.modal-ph-text{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:12px;padding:20px;text-align:center;opacity:0;transition:opacity .4s;z-index:2}
.modal-ph-text.show{opacity:1}
.modal-ph-text svg{opacity:.25}
.modal-ph-title{font-family:var(--ff-head);font-size:18px;font-weight:600;color:var(--white);line-height:1.3;margin-top:8px}
.modal-poster-wrap img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block;min-height:345px;z-index:3;opacity:0;transition:opacity .5s}
.modal-poster-wrap img.show{opacity:1}
.modal-content{padding:32px 32px 32px 28px}
.modal-genre-badge{font-size:11px;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:var(--gold);margin-bottom:8px}
.modal-studio-tag{display:none;font-size:10px;font-weight:600;letter-spacing:.15em;text-transform:uppercase;padding:3px 10px;border-radius:4px;margin-bottom:12px}
.modal-studio-tag.ghibli{background:rgba(71,133,87,.2);color:#6dcc82;border:1px solid rgba(71,133,87,.3)}
.modal-studio-tag.pixar{background:rgba(58,90,170,.2);color:#7aa0ff;border:1px solid rgba(58,90,170,.3)}
.modal-studio-tag.disney{background:rgba(10,60,140,.2);color:#6aabff;border:1px solid rgba(10,60,140,.3)}
.modal-studio-tag.dreamworks{background:rgba(140,90,10,.2);color:#ffb84d;border:1px solid rgba(140,90,10,.3)}
.modal-studio-tag.spielberg{background:rgba(130,30,30,.2);color:#ff8a8a;border:1px solid rgba(130,30,30,.3)}
.modal-studio-tag.tarantino{background:rgba(80,10,10,.2);color:#ff6060;border:1px solid rgba(80,10,10,.3)}
.modal-studio-tag.france{background:rgba(0,50,120,.2);color:#7ab0ff;border:1px solid rgba(0,50,120,.3)}
.modal-title{font-family:var(--ff-head);font-size:clamp(22px,4vw,34px);font-weight:700;line-height:1.1;margin-bottom:6px}
.modal-meta{color:var(--grey);font-size:13px;letter-spacing:.04em;margin-bottom:18px}
.divider{height:1px;background:linear-gradient(90deg,var(--border),transparent);margin:18px 0}
.synopsis-label{font-size:10px;font-weight:600;letter-spacing:.25em;text-transform:uppercase;color:var(--grey);margin-bottom:10px}
.synopsis-text{font-size:14px;color:rgba(240,237,230,.85);line-height:1.75}
.trailer-section{margin-top:22px}
.trailer-toggle{display:inline-flex;align-items:center;gap:10px;padding:10px 20px;background:linear-gradient(135deg,rgba(200,168,75,.15),rgba(200,168,75,.05));border:1px solid var(--border);border-radius:8px;color:var(--gold);font-size:13px;font-weight:500;letter-spacing:.06em;transition:all .25s;margin-bottom:14px}
.trailer-toggle:hover{background:rgba(200,168,75,.2);border-color:var(--gold)}
.trailer-embed{display:none;width:100%;aspect-ratio:16/9;border-radius:10px;overflow:hidden;background:#000}
.trailer-embed.visible{display:block}.trailer-embed iframe{width:100%;height:100%;border:0;display:block}
.rating-section{margin-top:22px}
.rating-section-label{font-size:10px;font-weight:600;letter-spacing:.25em;text-transform:uppercase;color:var(--grey);margin-bottom:12px}
.community-score{display:flex;align-items:baseline;gap:8px;margin-bottom:16px}
.community-score .big-score{font-family:var(--ff-head);font-size:40px;font-weight:700;color:var(--gold);line-height:1}
.community-score .score-sub{font-size:13px;color:var(--grey)}
.vote-count{font-size:12px;color:var(--grey);margin-bottom:16px}
.rate-label{font-size:12px;color:var(--grey);margin-bottom:10px}
.rating-buttons{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:14px}
.rate-btn{width:40px;height:40px;border-radius:8px;background:var(--bg3);border:1px solid rgba(255,255,255,.08);color:var(--white);font-family:var(--ff-head);font-size:16px;font-weight:600;transition:all .2s}
.rate-btn:hover{background:rgba(200,168,75,.2);border-color:var(--gold);color:var(--gold)}.rate-btn.selected{background:var(--gold);color:var(--bg);border-color:var(--gold)}
.submit-rating{padding:10px 28px;background:linear-gradient(135deg,var(--gold) 0%,#a07830 100%);border-radius:8px;color:var(--bg);font-size:13px;font-weight:600;letter-spacing:.06em;transition:all .25s;opacity:0;pointer-events:none}
.submit-rating.ready{opacity:1;pointer-events:all}.submit-rating:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(200,168,75,.35)}
.rating-confirm{display:none;align-items:center;gap:8px;font-size:13px;color:#6bcb77;margin-top:10px}.rating-confirm.show{display:flex}
footer{text-align:center;padding:40px;color:var(--grey);font-size:12px;letter-spacing:.12em;border-top:1px solid rgba(255,255,255,.04)}footer span{color:var(--gold)}
@media(max-width:720px){
  header{padding:40px 20px 30px}
  .movies-grid{padding:0 14px 50px;gap:14px;grid-template-columns:repeat(auto-fill,minmax(145px,1fr))}
  .filters-wrap,.search-wrap,.stats-bar{padding-left:14px;padding-right:14px}
  .modal-body{grid-template-columns:1fr}.modal-poster-wrap{width:100%;min-height:200px;border-radius:0}
  .modal-content{padding:18px}
}
::-webkit-scrollbar{width:6px}::-webkit-scrollbar-track{background:var(--bg2)}::-webkit-scrollbar-thumb{background:var(--border);border-radius:3px}
</style>
</head>
<body>
<header>
  <div class="filmstrip"><?php for($i=0;$i<16;$i++): ?><div class="filmstrip-hole"></div><?php endfor; ?></div>
  <h1 class="site-logo">CinéVault</h1><div class="gold-line"></div>
  <p class="site-tagline">Les films qui ont marqué l'histoire du cinéma</p>
</header>
<div class="stats-bar">
  <div class="stat-item"><div class="stat-num" id="statTotal">0</div><div class="stat-label">Films</div></div>
  <div class="stat-item"><div class="stat-num" id="statVotes">0</div><div class="stat-label">Votes</div></div>
  <div class="stat-item"><div class="stat-num" id="statBest">—</div><div class="stat-label">Mieux noté</div></div>
</div>
<div class="search-wrap">
  <input class="search-input" type="text" id="searchInput" placeholder="Titre, réalisateur, studio, année, genre…"/>
</div>
<div class="filters-wrap">
  <button class="filter-btn active" data-filter="all">Tous</button>
  <button class="filter-btn" data-filter="ghibli">🌿 Ghibli</button>
  <button class="filter-btn" data-filter="pixar">✨ Pixar</button>
  <button class="filter-btn" data-filter="disney">🏰 Disney</button>
  <button class="filter-btn" data-filter="dreamworks">🌙 DreamWorks</button>
  <button class="filter-btn" data-filter="spielberg">🎬 Spielberg</button>
  <button class="filter-btn" data-filter="tarantino">🩸 Tarantino</button>
  <button class="filter-btn" data-filter="france">🇫🇷 Cinéma FR</button>
  <button class="filter-btn" data-filter="classique">Classiques</button>
  <button class="filter-btn" data-filter="animation">Animation</button>
  <button class="filter-btn" data-filter="sci-fi">Sci-Fi</button>
  <button class="filter-btn" data-filter="thriller">Thriller</button>
  <button class="filter-btn" data-filter="drame">Drame</button>
  <button class="filter-btn" data-filter="crime">Crime</button>
  <button class="filter-btn" data-filter="aventure">Aventure</button>
</div>
<p class="section-count" id="sectionLabel">0 films</p>
<div class="movies-grid" id="moviesGrid"></div>
<div class="modal-backdrop" id="modalBackdrop">
  <div class="modal" role="dialog" aria-modal="true">
    <button class="modal-close" id="modalClose">✕</button>
    <div class="modal-body">
      <div class="modal-poster-wrap">
        <div class="modal-shimmer"></div>
        <div class="modal-ph-text" id="modalPhText">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="var(--gold)"><path d="M18 4H6C4.9 4 4 4.9 4 6v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zM6 6h12v8l-3.5-3.5-2.5 2.5L9.5 10.5 6 14V6z"/></svg>
          <div class="modal-ph-title" id="mpfTitle"></div>
        </div>
        <img id="modalPoster" src="" alt=""/>
      </div>
      <div class="modal-content">
        <p class="modal-genre-badge" id="modalGenre"></p>
        <div id="modalStudioTag" class="modal-studio-tag"></div>
        <h2 class="modal-title" id="modalTitle"></h2>
        <p class="modal-meta" id="modalMeta"></p>
        <div class="divider"></div>
        <p class="synopsis-label">Synopsis</p>
        <p class="synopsis-text" id="modalSynopsis"></p>
        <div class="trailer-section">
          <button class="trailer-toggle" id="trailerToggle">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Voir la bande-annonce
          </button>
          <div class="trailer-embed" id="trailerEmbed">
            <iframe id="trailerFrame" src="" allowfullscreen allow="autoplay; encrypted-media"></iframe>
          </div>
        </div>
        <div class="divider"></div>
        <div class="rating-section">
          <p class="rating-section-label">Note communautaire</p>
          <div class="community-score"><span class="big-score" id="bigScore">—</span><span class="score-sub">/ 10</span></div>
          <p class="vote-count" id="voteCount">Aucun vote pour l'instant</p>
          <p class="rate-label">Donner votre note :</p>
          <div class="rating-buttons" id="ratingButtons"></div>
          <button class="submit-rating" id="submitRating">Valider ma note</button>
          <div class="rating-confirm" id="ratingConfirm">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Note enregistrée !
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<footer><div class="gold-line" style="margin-bottom:20px"></div><p>© 2025 <span>CinéVault</span> — Affiches chargées via Wikipedia. Toutes marques déposées appartiennent à leurs ayants droit.</p></footer>

<script>
// ============================================================
//  WIKIPEDIA REST API POSTER LOADER
//  URL : https://en.wikipedia.org/api/rest_v1/page/summary/{title}
//  CORS activé nativement — aucune clé requise
//  On charge en parallèle tous les films, on applique au fil de l'eau
// ============================================================

// Titre Wikipedia exact pour chaque film
const WIKI_TITLES = {
  spirited:    'Spirited_Away',
  totoro:      'My_Neighbor_Totoro',
  mononoke:    'Princess_Mononoke',
  howl:        'Howl%27s_Moving_Castle_(film)',
  kiki:        'Kiki%27s_Delivery_Service',
  toystory:    'Toy_Story',
  walle:       'WALL-E',
  coco:        'Coco_(2017_film)',
  up:          'Up_(2009_film)',
  ratatouille: 'Ratatouille_(film)',
  lionking:    'The_Lion_King',
  beauty:      'Beauty_and_the_Beast_(1991_film)',
  aladdin:     'Aladdin_(1992_Disney_film)',
  mulan:       'Mulan_(1998_film)',
  frozen:      'Frozen_(2013_film)',
  zootopia:    'Zootopia',
  moana:       'Moana_(2016_film)',
  shrek:       'Shrek_(film)',
  kungfu:      'Kung_Fu_Panda',
  prince:      'The_Prince_of_Egypt',
  httyd:       'How_to_Train_Your_Dragon_(film)',
  madagascar:  'Madagascar_(2005_film)',
  spirit:      'Spirit:_Stallion_of_the_Cimarron',
  jaws:        'Jaws_(film)',
  indiana:     'Raiders_of_the_Lost_Ark',
  et:          'E.T._the_Extra-Terrestrial',
  jurassic:    'Jurassic_Park_(film)',
  ryan:        'Saving_Private_Ryan',
  schindler:   'Schindler%27s_List',
  pulpfiction: 'Pulp_Fiction',
  killbill:    'Kill_Bill:_Volume_1',
  basterds:    'Inglourious_Basterds',
  django:      'Django_Unchained',
  hateful8:    'The_Hateful_Eight',
  amelie:      'Am%C3%A9lie',
  azur:        'Azur_%26_Asmar',
  godfather:   'The_Godfather',
  psycho:      'Psycho_(1960_film)',
  odyssey:     '2001:_A_Space_Odyssey_(film)',
  casablanca:  'Casablanca_(film)',
  inception:   'Inception',
  darkknight:  'The_Dark_Knight',
  interstellar:'Interstellar_(film)',
  parasite:    'Parasite_(2019_film)',
  goodfellas:  'Goodfellas',
  matrix:      'The_Matrix',
  bladerunner: 'Blade_Runner_2049',
  alien:       'Alien_(film)',
  amadeus:     'Amadeus_(film)',
  everywhere:  'Everything_Everywhere_All_at_Once',
  lotr:        'The_Lord_of_the_Rings:_The_Return_of_the_King',
  fightclub:   'Fight_Club',
};

// Cache des images chargées {id: url}
const IMG_CACHE = {};

// Requête Wikipedia REST v1 summary pour un film
async function fetchWikiPoster(id) {
  const title = WIKI_TITLES[id];
  if (!title) return null;
  try {
    const r = await fetch(
      `https://en.wikipedia.org/api/rest_v1/page/summary/${title}`,
      { headers: { 'Accept': 'application/json' } }
    );
    if (!r.ok) return null;
    const d = await r.json();
    // Préférer originalimage (haute qualité) sinon thumbnail
    return (d.originalimage && d.originalimage.source)
      || (d.thumbnail && d.thumbnail.source)
      || null;
  } catch { return null; }
}

// Appliquer une URL d'image à un élément <img>
function applyImage(imgEl, phEl, url) {
  if (!url) {
    if (phEl) phEl.classList.add('show');
    return;
  }
  imgEl.onload = () => { imgEl.classList.add('show'); };
  imgEl.onerror = () => { imgEl.style.display = 'none'; if (phEl) phEl.classList.add('show'); };
  imgEl.src = url;
}

// ============================================================
//  FILMS DATA
// ============================================================
const SL = {ghibli:'Studio Ghibli',pixar:'Pixar',disney:'Disney',dreamworks:'DreamWorks',spielberg:'Steven Spielberg',tarantino:'Quentin Tarantino',france:'Cinéma Français'};

const MOVIES = [
{id:'spirited',studio:'ghibli',title:'Le Voyage de Chihiro',year:2001,director:'Hayao Miyazaki',duration:'2h 04min',genre:['animation','aventure','ghibli'],genreLabel:'Animation · Aventure',classic:false,trailer:'ByXuk9QqQkk',synopsis:'Chihiro, 10 ans, se retrouve piégée dans un monde fantastique peuplé de dieux et d\'esprits. Pour sauver ses parents transformés en cochons, elle doit travailler dans les thermes d\'une sorcière. Oscar du Meilleur Film d\'Animation 2003 — le chef-d\'œuvre absolu de Miyazaki.',miniSynopsis:'Une fillette piégée dans un monde fantastique cherche à sauver ses parents.'},
{id:'totoro',studio:'ghibli',title:'Mon Voisin Totoro',year:1988,director:'Hayao Miyazaki',duration:'1h 26min',genre:['animation','aventure','ghibli'],genreLabel:'Animation · Familial',classic:true,trailer:'92a7Hj0ijLs',synopsis:'Satsuki et Mei s\'installent à la campagne et rencontrent Totoro, un esprit de la forêt géant et bienveillant. L\'œuvre la plus tendre de Miyazaki, un hymne pur à l\'émerveillement de l\'enfance.',miniSynopsis:'Deux sœurs se lient d\'amitié avec Totoro, esprit géant de la forêt.'},
{id:'mononoke',studio:'ghibli',title:'Princesse Mononoké',year:1997,director:'Hayao Miyazaki',duration:'2h 14min',genre:['animation','aventure','drame','ghibli'],genreLabel:'Animation · Fantasy',classic:true,trailer:'4OiMsLSj3W4',synopsis:'Ashitaka, guerrier maudit, se retrouve au cœur d\'une guerre entre les dieux de la forêt et les humains. Miyazaki signe une épopée sombre et ambivalente — l\'un des films les plus profonds de l\'animation mondiale.',miniSynopsis:'Un guerrier tente de réconcilier hommes et dieux de la forêt en guerre.'},
{id:'howl',studio:'ghibli',title:'Le Château Ambulant',year:2004,director:'Hayao Miyazaki',duration:'1h 59min',genre:['animation','aventure','ghibli'],genreLabel:'Animation · Romance',classic:false,trailer:'iwROgK94zcM',synopsis:'Sophie, transformée en vieille femme par une sorcière, trouve refuge dans un château fantastique ambulant et rencontre le séduisant sorcier Hauru. Une ode baroque à l\'amour et au temps qui passe.',miniSynopsis:'Une jeune fille transformée en vieille femme trouve refuge dans un château magique.'},
{id:'kiki',studio:'ghibli',title:'Kiki la Petite Sorcière',year:1989,director:'Hayao Miyazaki',duration:'1h 43min',genre:['animation','aventure','ghibli'],genreLabel:'Animation · Aventure',classic:true,trailer:'4bG17OcCiGY',synopsis:'Kiki, 13 ans, quitte sa famille pour parfaire sa formation de sorcière dans une ville inconnue. Elle ouvre un service de livraison à balai et découvre les joies et les doutes de l\'indépendance. Un conte doux sur la confiance en soi.',miniSynopsis:'Une jeune sorcière s\'installe seule en ville et ouvre un service de livraison à balai.'},
{id:'toystory',studio:'pixar',title:'Toy Story',year:1995,director:'John Lasseter',duration:'1h 21min',genre:['animation','comedie','aventure','pixar'],genreLabel:'Animation · Comédie',classic:true,trailer:'KYz2wyBy3kc',synopsis:'Premier long métrage en images de synthèse, Toy Story révolutionne le cinéma d\'animation. Woody se retrouve menacé par l\'arrivée de Buzz l\'Éclair. Une amitié irrésistible qui change l\'histoire du cinéma.',miniSynopsis:'Un cowboy jaloux doit s\'allier à son rival, l\'astronaute Buzz.'},
{id:'walle',studio:'pixar',title:'WALL-E',year:2008,director:'Andrew Stanton',duration:'1h 38min',genre:['animation','sci-fi','aventure','pixar'],genreLabel:'Animation · Sci-Fi',classic:false,trailer:'alIq_wG9FNk',synopsis:'WALL-E, robot éboueur solitaire sur une Terre abandonnée, tombe amoureux d\'EVE, sonde venue de l\'espace. Une romance poétique sur la solitude, la surconsommation et l\'espoir.',miniSynopsis:'Un robot éboueur solitaire tombe amoureux d\'une sonde extraterrestre.'},
{id:'coco',studio:'pixar',title:'Coco',year:2017,director:'Lee Unkrich',duration:'1h 45min',genre:['animation','aventure','comedie','pixar'],genreLabel:'Animation · Familial',classic:false,trailer:'xlnPHQ3TLX8',synopsis:'Miguel, 12 ans, se retrouve le Jour des Morts dans le monde des âmes. Un chef-d\'œuvre visuel sur la mémoire, la famille et la passion musicale.',miniSynopsis:'Un enfant musicien se retrouve piégé dans le monde des morts.'},
{id:'up',studio:'pixar',title:'Là-Haut',year:2009,director:'Pete Docter',duration:'1h 36min',genre:['animation','aventure','comedie','pixar'],genreLabel:'Animation · Aventure',classic:false,trailer:'pkqzFAF_X8E',synopsis:'Carl Fredricksen, veuf de 78 ans, s\'envole avec sa maison et des milliers de ballons. Les 10 premières minutes comptent parmi les séquences les plus déchirantes du cinéma.',miniSynopsis:'Un vieux veuf s\'envole en Amérique du Sud avec sa maison et un jeune scout.'},
{id:'ratatouille',studio:'pixar',title:'Ratatouille',year:2007,director:'Brad Bird',duration:'1h 51min',genre:['animation','comedie','aventure','pixar'],genreLabel:'Animation · Comédie',classic:false,trailer:'2Sh5PC4BqIk',synopsis:'Remy, rat passionné de gastronomie, contrôle Linguini dans les cuisines du meilleur restaurant de Paris. Une déclaration d\'amour à la cuisine française et à la passion créatrice.',miniSynopsis:'Un rat passionné de cuisine contrôle un apprenti cuisinier dans un grand restaurant parisien.'},
{id:'lionking',studio:'disney',title:'Le Roi Lion',year:1994,director:'Roger Allers & Rob Minkoff',duration:'1h 28min',genre:['animation','aventure','drame','disney'],genreLabel:'Animation · Drame',classic:true,trailer:'4sj1MT05lAA',synopsis:'Simba voit son père assassiné par son oncle Scar et fuit. Inspiré de Hamlet, un sommet de l\'animation Disney avec la musique d\'Hans Zimmer.',miniSynopsis:'Un lionceau fuit après la mort de son père et doit un jour regagner son trône.'},
{id:'beauty',studio:'disney',title:'La Belle et la Bête',year:1991,director:'Gary Trousdale & Kirk Wise',duration:'1h 24min',genre:['animation','comedie','drame','disney'],genreLabel:'Animation · Romance',classic:true,trailer:'tMfKCVJBqGU',synopsis:'Belle se retrouve prisonnière dans le château d\'une Bête monstrueuse. Premier film d\'animation nommé aux Oscars Meilleur Film — une romance intemporelle avec la musique d\'Alan Menken.',miniSynopsis:'Une jeune femme découvre la bonté cachée derrière l\'apparence d\'une bête.'},
{id:'aladdin',studio:'disney',title:'Aladdin',year:1992,director:'Ron Clements & John Musker',duration:'1h 30min',genre:['animation','comedie','aventure','disney'],genreLabel:'Animation · Aventure',classic:true,trailer:'ePcQicQQYio',synopsis:'Aladdin découvre une lampe magique contenant un Génie. Robin Williams illumine le film de sa voix légendaire. L\'un des grands Disney des années 90.',miniSynopsis:'Un jeune voleur trouve une lampe magique et rêve de conquérir une princesse.'},
{id:'mulan',studio:'disney',title:'Mulan',year:1998,director:'Tony Bancroft & Barry Cook',duration:'1h 28min',genre:['animation','aventure','drame','disney'],genreLabel:'Animation · Action',classic:true,trailer:'1WmG7-yqnBU',synopsis:'Mulan s\'enrôle secrètement dans l\'armée impériale en se faisant passer pour un homme. Un film sur l\'honneur, le courage et l\'identité féminine.',miniSynopsis:'Une jeune femme se déguise en homme pour combattre à la place de son père âgé.'},
{id:'frozen',studio:'disney',title:'La Reine des Neiges',year:2013,director:'Chris Buck & Jennifer Lee',duration:'1h 42min',genre:['animation','comedie','aventure','disney'],genreLabel:'Animation · Musical',classic:false,trailer:'TbQm5doF_Uc',synopsis:'Elsa, dotée de pouvoirs de glace, s\'exile dans la montagne. Sa sœur Anna part la retrouver. "Let It Go" devient l\'un des airs les plus chantés de l\'histoire du cinéma.',miniSynopsis:'Une princesse part à la recherche de sa sœur aux pouvoirs glaciaux.'},
{id:'zootopia',studio:'disney',title:'Zootopia',year:2016,director:'Byron Howard & Rich Moore',duration:'1h 48min',genre:['animation','comedie','aventure','disney'],genreLabel:'Animation · Policier',classic:false,trailer:'jWM0ct-OLsM',synopsis:'Judy Hopps, première lapine policière, s\'associe à Nick Wilde pour résoudre une mystérieuse affaire. Une comédie policière brillante sur les préjugés et la discrimination.',miniSynopsis:'Une lapine policière et un renard escroc enquêtent sur une mystérieuse affaire.'},
{id:'moana',studio:'disney',title:'Vaiana',year:2016,director:'Ron Clements & John Musker',duration:'1h 43min',genre:['animation','aventure','disney'],genreLabel:'Animation · Aventure',classic:false,trailer:'LKFuXETZUsI',synopsis:'Vaiana part en mer avec le demi-dieu Maui pour sauver son île. Une célébration sublime de la culture polynésienne portée par une musique de Lin-Manuel Miranda.',miniSynopsis:'Une jeune insulaire part en mer pour sauver son île avec l\'aide du demi-dieu Maui.'},
{id:'shrek',studio:'dreamworks',title:'Shrek',year:2001,director:'Andrew Adamson & Vicky Jenson',duration:'1h 30min',genre:['animation','comedie','aventure','dreamworks'],genreLabel:'Animation · Comédie',classic:false,trailer:'W37DlG1i61s',synopsis:'Shrek, ogre solitaire, doit délivrer la princesse Fiona pour récupérer ses terres. Une déconstruction hilarante et tendre des contes classiques.',miniSynopsis:'Un ogre grognon part sauver une princesse pour récupérer son marécage.'},
{id:'kungfu',studio:'dreamworks',title:'Kung Fu Panda',year:2008,director:'Mark Osborne & John Stevenson',duration:'1h 32min',genre:['animation','comedie','aventure','dreamworks'],genreLabel:'Animation · Action',classic:false,trailer:'bhIZAnSPP9U',synopsis:'Po, panda maladroit, est désigné Guerrier Dragon par accident. Un film d\'une générosité communicative sur la confiance en soi.',miniSynopsis:'Un panda maladroit est élu Guerrier Dragon et doit protéger son village.'},
{id:'prince',studio:'dreamworks',title:'Le Prince d\'Égypte',year:1998,director:'Brenda Chapman & Steve Hickner',duration:'1h 39min',genre:['animation','aventure','drame','dreamworks'],genreLabel:'Animation · Épique',classic:true,trailer:'AAyQRbkBMpE',synopsis:'Moïse découvre ses origines hébraïques et affronte son frère Ramsès. Une fresque épique visuellement éblouissante — le sommet artistique de DreamWorks.',miniSynopsis:'Moïse, prince d\'Égypte, découvre ses origines et affronte son frère Ramsès.'},
{id:'httyd',studio:'dreamworks',title:'Dragons',year:2010,director:'Dean DeBlois & Chris Sanders',duration:'1h 38min',genre:['animation','aventure','comedie','dreamworks'],genreLabel:'Animation · Aventure',classic:false,trailer:'RfPDQyMqeF8',synopsis:'Harold, viking maladroit, soigne Krokmou, le dragon le plus redouté. Un film sur l\'amitié, le courage et le refus des préjugés.',miniSynopsis:'Un jeune viking se lie d\'amitié avec le dragon le plus redouté de son monde.'},
{id:'madagascar',studio:'dreamworks',title:'Madagascar',year:2005,director:'Eric Darnell & Tom McGrath',duration:'1h 26min',genre:['animation','comedie','aventure','dreamworks'],genreLabel:'Animation · Comédie',classic:false,trailer:'5F9idkDCzeU',synopsis:'Quatre animaux du zoo de New York se retrouvent sur l\'île de Madagascar. Une comédie pétillante portée par un quatuor de personnages irrésistibles.',miniSynopsis:'Quatre animaux du zoo de New York se retrouvent perdus sur l\'île de Madagascar.'},
{id:'spirit',studio:'dreamworks',title:'Spirit : L\'Étalon des Plaines',year:2002,director:'Kelly Asbury & Lorna Cook',duration:'1h 23min',genre:['animation','aventure','drame','dreamworks'],genreLabel:'Animation · Aventure',classic:false,trailer:'HfXOB3Zw6kM',synopsis:'Spirit, mustang sauvage, combat pour sa liberté à travers l\'Amérique du XIXe siècle avec la musique de Bryan Adams.',miniSynopsis:'Un mustang sauvage combat pour sa liberté dans les plaines de l\'Amérique sauvage.'},
{id:'jaws',studio:'spielberg',title:'Les Dents de la Mer',year:1975,director:'Steven Spielberg',duration:'2h 04min',genre:['thriller','aventure','classique','spielberg'],genreLabel:'Thriller · Horreur',classic:true,trailer:'U1fu_sA7XhE',synopsis:'Un grand requin blanc sème la terreur sur Amity Island. Spielberg invente le blockbuster d\'été et transforme l\'invisible en terreur absolue.',miniSynopsis:'Un grand requin blanc sème la terreur sur une plage balnéaire.'},
{id:'indiana',studio:'spielberg',title:'Les Aventuriers de l\'Arche Perdue',year:1981,director:'Steven Spielberg',duration:'1h 55min',genre:['aventure','classique','spielberg'],genreLabel:'Aventure · Action',classic:true,trailer:'XkkZgnPcZgQ',synopsis:'Indiana Jones cherche l\'Arche d\'Alliance avant les nazis. Une course-poursuite trépidante qui réinvente le film d\'aventure.',miniSynopsis:'Un archéologue aventurier cherche l\'Arche d\'Alliance avant les nazis.'},
{id:'et',studio:'spielberg',title:'E.T. l\'Extra-Terrestre',year:1982,director:'Steven Spielberg',duration:'1h 55min',genre:['sci-fi','comedie','classique','spielberg'],genreLabel:'Sci-Fi · Familial',classic:true,trailer:'qYAETtIIClk',synopsis:'Elliott, 10 ans, recueille un extraterrestre oublié par son vaisseau. Une amitié extraordinaire — le film le plus personnel de Spielberg.',miniSynopsis:'Un enfant solitaire cache un extraterrestre et l\'aide à rentrer chez lui.'},
{id:'jurassic',studio:'spielberg',title:'Jurassic Park',year:1993,director:'Steven Spielberg',duration:'2h 07min',genre:['sci-fi','aventure','thriller','spielberg'],genreLabel:'Sci-Fi · Aventure',classic:true,trailer:'QWBKEmWWL38',synopsis:'Des dinosaures recréés sèment la terreur. Spielberg révolutionne les effets visuels et crée les premières terreurs numériques du cinéma.',miniSynopsis:'Des dinosaures recréés par génie génétique sèment la terreur dans un parc.'},
{id:'ryan',studio:'spielberg',title:'Il faut sauver le soldat Ryan',year:1998,director:'Steven Spielberg',duration:'2h 49min',genre:['drame','aventure','classique','spielberg'],genreLabel:'Drame · Guerre',classic:true,trailer:'9CiW_DgxCnQ',synopsis:'Après le débarquement, un capitaine part retrouver le soldat Ryan. La reconstitution de guerre la plus viscérale de l\'histoire du cinéma.',miniSynopsis:'Une escouade risque sa vie pour retrouver un soldat dont tous les frères sont morts.'},
{id:'schindler',studio:'spielberg',title:'La Liste de Schindler',year:1993,director:'Steven Spielberg',duration:'3h 15min',genre:['drame','classique','spielberg'],genreLabel:'Drame · Histoire',classic:true,trailer:'gG22XNhtnoY',synopsis:'Oskar Schindler sauve plus de mille Juifs polonais pendant la Shoah. Un chef-d\'œuvre filmé en noir et blanc d\'une intensité bouleversante.',miniSynopsis:'Un industriel allemand sauve des centaines de Juifs pendant la Shoah.'},
{id:'pulpfiction',studio:'tarantino',title:'Pulp Fiction',year:1994,director:'Quentin Tarantino',duration:'2h 34min',genre:['crime','comedie','classique','tarantino'],genreLabel:'Crime · Comédie noire',classic:true,trailer:'tGpTpVyI_OQ',synopsis:'Trois histoires entrelacées dans l\'univers criminel de Los Angeles. Tarantino explose les conventions narratives. Palme d\'Or à Cannes 1994.',miniSynopsis:'Trois histoires entrelacées dans les bas-fonds de Los Angeles.'},
{id:'killbill',studio:'tarantino',title:'Kill Bill : Volume 1',year:2003,director:'Quentin Tarantino',duration:'1h 51min',genre:['thriller','crime','aventure','tarantino'],genreLabel:'Thriller · Action',classic:false,trailer:'KopWe0MX3E0',synopsis:'La Mariée revient à la vie pour se venger de ses anciens complices. Un hommage au cinéma de sabre japonais d\'une virtuosité stylistique éblouissante.',miniSynopsis:'Une ex-tueuse se réveille d\'un coma pour se venger de ceux qui l\'ont trahie.'},
{id:'basterds',studio:'tarantino',title:'Inglourious Basterds',year:2009,director:'Quentin Tarantino',duration:'2h 33min',genre:['drame','crime','thriller','tarantino'],genreLabel:'Drame · Guerre revisitée',classic:false,trailer:'KnrRy6kSFF0',synopsis:'Deux plans distincts pour assassiner Hitler dans Paris occupé. Tarantino réécrit l\'Histoire avec humour noir et tension insoutenable.',miniSynopsis:'Deux groupes complotent pour assassiner Hitler dans Paris occupé.'},
{id:'django',studio:'tarantino',title:'Django Unchained',year:2012,director:'Quentin Tarantino',duration:'2h 45min',genre:['drame','crime','aventure','tarantino'],genreLabel:'Western · Drame',classic:false,trailer:'eUdM9vrCbow',synopsis:'Django, esclave affranchi, s\'associe au Dr. Schultz pour libérer sa femme. Un western brutal et cathartique sur l\'esclavagisme américain.',miniSynopsis:'Un esclave affranchi et un chasseur de primes traquent les hommes qui retiennent sa femme.'},
{id:'hateful8',studio:'tarantino',title:'Les Huit Salopards',year:2015,director:'Quentin Tarantino',duration:'2h 47min',genre:['thriller','crime','tarantino'],genreLabel:'Thriller · Western',classic:false,trailer:'N3oBZ97mGn0',synopsis:'Huit étrangers bloqués dans une auberge enneigée se méfient tous les uns des autres. Un huis-clos paranoïaque et explosif signé Tarantino.',miniSynopsis:'Huit étrangers bloqués dans une auberge enneigée se méfient tous les uns des autres.'},
{id:'amelie',studio:'france',title:'Le Fabuleux Destin d\'Amélie Poulain',year:2001,director:'Jean-Pierre Jeunet',duration:'2h 02min',genre:['comedie','drame','france'],genreLabel:'Comédie · Romance',classic:false,trailer:'HpQZDpqM3Sc',synopsis:'Amélie Poulain décide d\'œuvrer pour le bonheur des autres dans un Paris féerique. Jeunet crée une ode à la fantaisie et au romantisme discret.',miniSynopsis:'Une jeune femme espiègle décide secrètement de faire le bonheur des autres.'},
{id:'azur',studio:'france',title:'Azur et Asmar',year:2006,director:'Michel Ocelot',duration:'1h 39min',genre:['animation','aventure','france'],genreLabel:'Animation · Conte',classic:false,trailer:'F_LuFEuBWS0',synopsis:'Azur et Asmar, deux frères de lait aux origines opposées, partent chacun à la recherche de la Fée des Djinns. Michel Ocelot livre une œuvre d\'une beauté visuelle éblouissante, célébration de la fraternité entre les cultures.',miniSynopsis:'Deux frères de lait rivaux partent en quête de la légendaire Fée des Djinns.'},
{id:'godfather',studio:null,title:'Le Parrain',year:1972,director:'Francis Ford Coppola',duration:'2h 55min',genre:['drame','crime','classique'],genreLabel:'Crime · Drame',classic:true,trailer:'sY1S34973zA',synopsis:'Le patriarche Corleone transfère son empire à son fils réticent. Ce chef-d\'œuvre de Coppola explore la corruption du pouvoir et le poids d\'un héritage criminel.',miniSynopsis:'Un chef mafieux lègue son empire à son fils dans une fresque criminelle épique.'},
{id:'psycho',studio:null,title:'Psychose',year:1960,director:'Alfred Hitchcock',duration:'1h 49min',genre:['thriller','classique'],genreLabel:'Thriller · Horreur',classic:true,trailer:'zIwWszGOtlo',synopsis:'Marion Crane s\'arrête dans le motel isolé de Norman Bates. Hitchcock redéfinit le thriller et crée la figure de l\'anti-héros torturé. L\'une des œuvres les plus influentes du cinéma.',miniSynopsis:'Une fugitive disparaît dans un motel tenu par un étrange jeune homme.'},
{id:'odyssey',studio:null,title:'2001 : L\'Odyssée de l\'Espace',year:1968,director:'Stanley Kubrick',duration:'2h 29min',genre:['sci-fi','classique','aventure'],genreLabel:'Sci-Fi · Aventure',classic:true,trailer:'oR_e9y-bka0',synopsis:'De la préhistoire à l\'infini, une odyssée philosophique. Kubrick pose la question fondamentale : qu\'est-ce que l\'humanité face à l\'univers ?',miniSynopsis:'Une exploration philosophique de l\'humanité, de ses origines à l\'infini.'},
{id:'casablanca',studio:null,title:'Casablanca',year:1942,director:'Michael Curtiz',duration:'1h 42min',genre:['drame','classique'],genreLabel:'Drame · Romance',classic:true,trailer:'3GIUHnPL5dU',synopsis:'Rick Blaine tient un café à Casablanca. Son ancien amour Ilsa réapparaît. Un choix déchirant entre amour et devoir. Monument romantique du cinéma.',miniSynopsis:'Un amour impossible au cœur de la Seconde Guerre mondiale à Casablanca.'},
{id:'inception',studio:null,title:'Inception',year:2010,director:'Christopher Nolan',duration:'2h 28min',genre:['sci-fi','thriller'],genreLabel:'Sci-Fi · Thriller',classic:false,trailer:'YoHD9XEInc0',synopsis:'Dom Cobb, voleur de rêves, doit planter une idée dans l\'esprit d\'une cible. Un thriller vertigineux aux architectures mentales labyrinthiques.',miniSynopsis:'Un voleur s\'infiltre dans les rêves pour y planter une idée.'},
{id:'darkknight',studio:null,title:'The Dark Knight',year:2008,director:'Christopher Nolan',duration:'2h 32min',genre:['thriller','crime','drame'],genreLabel:'Thriller · Action',classic:false,trailer:'EXeTwQWrcwY',synopsis:'Batman affronte le Joker. Heath Ledger incarne le méchant le plus mémorable du cinéma contemporain dans ce thriller nihiliste.',miniSynopsis:'Batman affronte le Joker dans une guerre totale pour l\'âme de Gotham.'},
{id:'interstellar',studio:null,title:'Interstellar',year:2014,director:'Christopher Nolan',duration:'2h 49min',genre:['sci-fi','drame','aventure'],genreLabel:'Sci-Fi · Drame',classic:false,trailer:'zSWdZVtXT7E',synopsis:'Des astronautes traversent un trou de ver en quête d\'une planète habitable. Un voyage épique explorant l\'amour filial et ce que signifie être humain.',miniSynopsis:'Des astronautes explorent des galaxies lointaines pour sauver l\'humanité.'},
{id:'parasite',studio:null,title:'Parasite',year:2019,director:'Bong Joon-ho',duration:'2h 12min',genre:['thriller','drame','comedie'],genreLabel:'Thriller · Comédie noire',classic:false,trailer:'5xH0HfJHsaY',synopsis:'La famille Kim s\'infiltre dans la vie de la famille Park. Première Palme d\'Or coréenne, une dissection des inégalités de classe avec humour noir.',miniSynopsis:'Une famille pauvre s\'infiltre subtilement dans la vie d\'une famille riche.'},
{id:'goodfellas',studio:null,title:'Les Affranchis',year:1990,director:'Martin Scorsese',duration:'2h 25min',genre:['crime','drame','classique'],genreLabel:'Crime · Drame',classic:true,trailer:'qo5jnBJDxaY',synopsis:'L\'ascension et la chute d\'Henry Hill dans la mafia. Scorsese signe un chef-d\'œuvre sublimé par Ray Liotta, De Niro et Joe Pesci.',miniSynopsis:'L\'ascension et la chute d\'un gangster dans la mafia new-yorkaise.'},
{id:'matrix',studio:null,title:'Matrix',year:1999,director:'Lana & Lilly Wachowski',duration:'2h 16min',genre:['sci-fi','thriller','aventure'],genreLabel:'Sci-Fi · Action',classic:false,trailer:'m8e-FF8MsqU',synopsis:'Neo découvre que le monde n\'est qu\'une simulation. Une révolution du cinéma d\'action qui a redéfini l\'esthétique de la science-fiction.',miniSynopsis:'Un hacker découvre que la réalité n\'est qu\'une simulation informatique.'},
{id:'bladerunner',studio:null,title:'Blade Runner 2049',year:2017,director:'Denis Villeneuve',duration:'2h 44min',genre:['sci-fi','thriller','drame'],genreLabel:'Sci-Fi · Neo-noir',classic:false,trailer:'gD6zjby9_xc',synopsis:'Un blade runner découvre un secret enfoui. Villeneuve signe un poème visuel sur l\'identité et la mémoire, sublimé par la photographie de Roger Deakins.',miniSynopsis:'Un blade runner découvre un secret qui pourrait changer le monde.'},
{id:'alien',studio:null,title:'Alien',year:1979,director:'Ridley Scott',duration:'1h 57min',genre:['sci-fi','thriller','classique'],genreLabel:'Sci-Fi · Horreur',classic:true,trailer:'LjLamj-b0I8',synopsis:'L\'équipage du Nostromo est traqué par une créature parasite. Ridley Scott définit les codes du film de science-fiction horrifique.',miniSynopsis:'L\'équipage d\'un vaisseau spatial est traqué par une créature extraterrestre.'},
{id:'amadeus',studio:null,title:'Amadeus',year:1984,director:'Miloš Forman',duration:'2h 40min',genre:['drame','classique'],genreLabel:'Drame · Biopic',classic:true,trailer:'YSET1fKTqK4',synopsis:'Salieri raconte sa rivalité avec Mozart. Huit Oscars dont Meilleur Film. Une méditation sombre sur le talent et la grâce divine.',miniSynopsis:'Un compositeur jaloux raconte sa rivalité avec le génie Mozart.'},
{id:'everywhere',studio:null,title:'Everything Everywhere All At Once',year:2022,director:'The Daniels',duration:'2h 19min',genre:['sci-fi','comedie','drame'],genreLabel:'Sci-Fi · Comédie',classic:false,trailer:'wxN1T1uxQ2g',synopsis:'Evelyn Wang doit explorer des univers parallèles pour sauver le monde. Une explosion créative mélangeant absurde et tendresse familiale. Oscar du meilleur film 2023.',miniSynopsis:'Une lavandière doit traverser des multivers pour sauver l\'humanité.'},
{id:'lotr',studio:null,title:'Le Seigneur des Anneaux : Le Retour du Roi',year:2003,director:'Peter Jackson',duration:'3h 21min',genre:['aventure','classique'],genreLabel:'Aventure · Fantasy',classic:true,trailer:'r5X-hFf6Rxw',synopsis:'L\'ultime combat pour la Terre du Milieu. 11 Oscars dont Meilleur Film — la plus grande épopée du cinéma fantastique.',miniSynopsis:'La bataille finale pour sauver la Terre du Milieu du seigneur des ténèbres.'},
{id:'fightclub',studio:null,title:'Fight Club',year:1999,director:'David Fincher',duration:'2h 19min',genre:['thriller','drame'],genreLabel:'Thriller · Drame',classic:false,trailer:'SUXWAEX2jlg',synopsis:'Un cadre insomniaque et Tyler Durden fondent un club de combat qui devient un mouvement anarchiste. Fincher livre un film subversif et inventif.',miniSynopsis:'Un homme sans repères fonde un club de combat qui devient une révolution souterraine.'},
];

const seen=new Set(),FILMS=MOVIES.filter(m=>{if(seen.has(m.id))return false;seen.add(m.id);return true;});
let communityRatings=<?php echo json_encode($init); ?>;
let currentMovie=null,selectedRating=null,trailerVisible=false,currentFilter='all',searchQuery='';

// ============================================================
//  CHARGEMENT DES IMAGES (parallèle, progressif)
// ============================================================
function startLoadingPosters() {
  FILMS.forEach(m => {
    fetchWikiPoster(m.id).then(url => {
      if (url) {
        IMG_CACHE[m.id] = url;
        // Mettre à jour toutes les images visibles pour ce film
        const imgEl = document.getElementById('img_' + m.id);
        const phEl  = document.getElementById('ph_'  + m.id);
        if (imgEl) applyImage(imgEl, phEl, url);
      } else {
        // Afficher placeholder
        const phEl = document.getElementById('ph_' + m.id);
        if (phEl) phEl.classList.add('show');
      }
    });
  });
}

// ============================================================
//  STATS
// ============================================================
function updateStats(){
  const v=Object.values(communityRatings).reduce((s,r)=>s+r.count,0);
  document.getElementById('statVotes').textContent=v;
  let best=null,bs=0;
  Object.entries(communityRatings).forEach(([id,r])=>{if(r.count>=1&&r.average>bs){bs=r.average;const m=FILMS.find(x=>x.id===id);best=m?m.title:null;}});
  document.getElementById('statBest').textContent=best?bs+' — '+best.split(':')[0].trim().substring(0,12):'—';
}

// ============================================================
//  BUILD GRID
// ============================================================
function buildGrid(){
  const grid=document.getElementById('moviesGrid');grid.innerHTML='';
  const q=searchQuery.toLowerCase();let n=0;
  FILMS.forEach(m=>{
    const sm=currentFilter==='all'||m.genre.includes(currentFilter)||(m.studio&&m.studio===currentFilter);
    if(!sm)return;
    if(q&&!(m.title.toLowerCase().includes(q)||m.director.toLowerCase().includes(q)||m.genre.some(g=>g.includes(q))||String(m.year).includes(q)||(m.studio&&m.studio.includes(q))))return;
    n++;
    const r=communityRatings[m.id],avg=r?r.average:null;
    const card=document.createElement('div');
    card.className='movie-card';card.style.animationDelay=(n*.03)+'s';
    card.innerHTML=`<div class="card-poster">
      <div class="card-shimmer"></div>
      <div class="card-ph-text" id="ph_${m.id}">
        <svg class="ph-icon" width="26" height="26" viewBox="0 0 24 24" fill="var(--gold)"><path d="M18 4H6C4.9 4 4 4.9 4 6v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zM6 6h12v8l-3.5-3.5-2.5 2.5L9.5 10.5 6 14V6z"/></svg>
        <div class="ph-title">${m.title}</div><div class="ph-year">${m.year}</div>
      </div>
      <img id="img_${m.id}" src="" alt="${m.title}"/>
      <div class="card-overlay">
        <button class="card-play-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="#080810"><path d="M8 5v14l11-7z"/></svg></button>
        <p class="card-mini-synopsis">${m.miniSynopsis}</p>
      </div>
      ${m.classic?'<span class="badge-classic">Classique</span>':''}
      <span class="badge-genre">${m.genre[0]}</span>
      ${m.studio?`<span class="badge-studio ${m.studio}">${SL[m.studio]}</span>`:''}
    </div>
    <div class="card-info">
      <h3 class="card-title">${m.title}</h3>
      <p class="card-meta">${m.year} · ${m.director}</p>
      <div class="card-rating"><div class="rating-stars-display">${dots(avg)}</div>${avg?`<span class="rating-score">${avg}</span><span class="rating-text">/ 10 · ${r.count}v</span>`:'<span class="rating-text">Pas encore noté</span>'}</div>
    </div>`;
    card.addEventListener('click',()=>openModal(m));
    grid.appendChild(card);
    // Si l'image est déjà en cache, l'appliquer immédiatement
    if(IMG_CACHE[m.id]){
      applyImage(document.getElementById('img_'+m.id),document.getElementById('ph_'+m.id),IMG_CACHE[m.id]);
    }
  });
  if(n===0)grid.innerHTML='<div class="no-results">Aucun film trouvé.</div>';
  document.getElementById('sectionLabel').textContent=`${n} film${n>1?'s':''} affiché${n>1?'s':''}`;
  document.getElementById('statTotal').textContent=n;
  updateStats();
}

function dots(avg){let h='';for(let i=1;i<=10;i++)h+=`<span class="star-dot ${avg&&i<=Math.round(avg)?'filled':''}"></span>`;return h;}

// ============================================================
//  MODAL
// ============================================================
function openModal(m){
  currentMovie=m;selectedRating=null;trailerVisible=false;
  document.getElementById('mpfTitle').textContent=m.title;
  document.getElementById('modalPhText').classList.remove('show');
  const img=document.getElementById('modalPoster');
  img.className='';img.src='';
  if(IMG_CACHE[m.id]){
    applyImage(img,document.getElementById('modalPhText'),IMG_CACHE[m.id]);
  } else {
    // Lancer le fetch si pas encore en cache
    fetchWikiPoster(m.id).then(url=>{
      if(url){IMG_CACHE[m.id]=url;applyImage(img,document.getElementById('modalPhText'),url);}
      else document.getElementById('modalPhText').classList.add('show');
    });
  }
  document.getElementById('modalGenre').textContent=m.genreLabel.toUpperCase();
  const st=document.getElementById('modalStudioTag');
  if(m.studio){st.style.display='inline-block';st.className='modal-studio-tag '+m.studio;st.textContent=SL[m.studio];}else{st.style.display='none';}
  document.getElementById('modalTitle').textContent=m.title;
  document.getElementById('modalMeta').textContent=`${m.year}  ·  ${m.director}  ·  ${m.duration}`;
  document.getElementById('modalSynopsis').textContent=m.synopsis;
  document.getElementById('trailerEmbed').classList.remove('visible');
  document.getElementById('trailerFrame').src='';
  document.getElementById('trailerToggle').innerHTML='<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Voir la bande-annonce';
  updateModalRatings();
  const wrap=document.getElementById('ratingButtons');wrap.innerHTML='';
  for(let i=1;i<=10;i++){const b=document.createElement('button');b.className='rate-btn';b.textContent=i;b.dataset.val=i;b.addEventListener('click',()=>selectRating(i));wrap.appendChild(b);}
  document.getElementById('ratingConfirm').classList.remove('show');
  document.getElementById('submitRating').classList.remove('ready');
  document.getElementById('modalBackdrop').classList.add('open');
  document.body.style.overflow='hidden';
}
function updateModalRatings(){if(!currentMovie)return;const r=communityRatings[currentMovie.id];document.getElementById('bigScore').textContent=r?r.average:'—';document.getElementById('voteCount').textContent=r?`${r.count} vote${r.count>1?'s':''} de la communauté`:'Aucun vote pour l\'instant';}
function selectRating(val){selectedRating=val;document.querySelectorAll('.rate-btn').forEach(b=>b.classList.toggle('selected',+b.dataset.val===val));document.getElementById('submitRating').classList.add('ready');}
function closeModal(){document.getElementById('modalBackdrop').classList.remove('open');document.getElementById('trailerFrame').src='';document.body.style.overflow='';currentMovie=null;}

document.getElementById('submitRating').addEventListener('click',async()=>{
  if(!currentMovie||!selectedRating)return;
  const btn=document.getElementById('submitRating');btn.textContent='…';btn.disabled=true;
  try{const res=await fetch(window.location.pathname,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({movieId:currentMovie.id,rating:selectedRating})});const data=await res.json();if(data.success){communityRatings[currentMovie.id]={average:data.average,count:data.count};updateModalRatings();buildGrid();document.getElementById('ratingConfirm').classList.add('show');btn.classList.remove('ready');}}catch(e){}
  btn.textContent='Valider ma note';btn.disabled=false;
});
document.getElementById('trailerToggle').addEventListener('click',()=>{
  trailerVisible=!trailerVisible;const embed=document.getElementById('trailerEmbed'),frame=document.getElementById('trailerFrame'),btn=document.getElementById('trailerToggle');
  if(trailerVisible){frame.src=`https://www.youtube.com/embed/${currentMovie.trailer}?autoplay=1&rel=0`;embed.classList.add('visible');btn.innerHTML='<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg> Masquer';}
  else{frame.src='';embed.classList.remove('visible');btn.innerHTML='<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg> Voir la bande-annonce';}
});
document.getElementById('modalClose').addEventListener('click',closeModal);
document.getElementById('modalBackdrop').addEventListener('click',e=>{if(e.target===document.getElementById('modalBackdrop'))closeModal();});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeModal();});
document.querySelectorAll('.filter-btn').forEach(btn=>{btn.addEventListener('click',()=>{document.querySelectorAll('.filter-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');currentFilter=btn.dataset.filter;buildGrid();});});
document.getElementById('searchInput').addEventListener('input',function(){searchQuery=this.value.trim();buildGrid();});

// ============================================================
//  INIT : grille immédiate + chargement images en parallèle
// ============================================================
buildGrid();
startLoadingPosters();
</script>
</body>
</html>
