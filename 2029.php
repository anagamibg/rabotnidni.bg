<?php
$pageYear = 2029;
$pageTitle = 'Работни дни 2029 | Календар с почивни дни и официални празници | rabotnidni.bg';
$pageDescription = 'Пълен календар за 2029 г. с всички 249 работни дни, почивни дни, официални празници и идеи за отпуски. Великден 2029 е на 8 април.';
$pageUrl = 'https://rabotnidni.bg/2029';
$canonicalUrl = 'https://rabotnidni.bg/2029';

$jsonLd = json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'WebPage',
  'name' => 'Работни дни 2029 – Календар с почивни дни и празници',
  'description' => $pageDescription,
  'url' => $pageUrl,
  'inLanguage' => 'bg',
  'isPartOf' => ['@type' => 'WebSite', 'name' => 'rabotnidni.bg', 'url' => 'https://rabotnidni.bg/'],
  'about' => [
    '@type' => 'Event',
    'name' => 'Работни дни в България 2029',
    'startDate' => '2029-01-01',
    'endDate' => '2029-12-31',
    'location' => ['@type' => 'Country', 'name' => 'България']
  ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$breadcrumbLd = json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Начало', 'item' => 'https://rabotnidni.bg/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Работни дни 2029', 'item' => $pageUrl]
  ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$faqLd = json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => [
    [
      '@type' => 'Question',
      'name' => 'Колко работни дни има през 2029 г.?',
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'През 2029 г. има 249 работни дни и 1992 работни часа.']
    ],
    [
      '@type' => 'Question',
      'name' => 'Кога е Великден 2029?',
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Великден (Възкресение Христово) през 2029 г. е на 8 април.']
    ],
    [
      '@type' => 'Question',
      'name' => 'Какви са официалните празници в България през 2029 г.?',
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Официалните празници през 2029 г. включват: 1 януари (Нова година), 3 и 5 март (Ден на Освобождението), 6-9 април (Великден), 1 май (Ден на труда), 6-7 май (Гергьовден), 24 май (Ден на просветата), 6 септември (Съединението), 22 и 24 септември (Ден на независимостта), 24-26 декември (Коледа).']
    ]
  ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<nav class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left py-4" aria-label="Breadcrumb">
  <ol class="flex items-center gap-2 text-sm text-gray-500" itemscope itemtype="https://schema.org/BreadcrumbList">
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
      <a href="/" itemprop="item" class="hover:text-brand-600 transition-colors"><span itemprop="name">Начало</span></a>
      <meta itemprop="position" content="1">
    </li>
    <li class="text-gray-400">/</li>
    <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
      <span itemprop="name" class="text-gray-800 font-semibold">Работни дни 2029</span>
      <meta itemprop="position" content="2">
    </li>
  </ol>
</nav>

<!-- Page Header -->
<div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left pb-6">
  <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-3">Работни дни, почивни дни и официални празници &ndash; календар за 2029 г.</h1>
</div>

<!-- Stats Bar -->
<div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left mb-8">
  <div class="flex flex-wrap gap-x-8 gap-y-2 text-sm text-gray-600">
    <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">249</span> работни дни</div>
    <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">1992</span> работни часа</div>
    <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">15</span> почивни дни</div>
    <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">8 апр</span> Великден</div>
  </div>
</div>

<!-- Main Content -->
<div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left pb-10">
  <div class="grid grid-cols-1 lg:grid-cols-[60%_1fr] gap-8 lg:gap-10">

    <!-- Calendar -->
    <div class="">
      <div class="pk-calendars">
        <div class="pk-legend">
          <div class="pk-lg-item"><div class="pk-lg-dot h"></div>Официални почивни дни</div>
          <div class="pk-lg-item"><div class="pk-lg-dot v"></div>Идея за отпуск</div>
          <div class="pk-lg-item"><div class="pk-lg-dot e"></div>Великден 2029 &rarr; 8 април</div>
          <div class="pk-lg-item"><div class="pk-lg-dot s"></div>Неучебни дни / Ученически ваканции</div>
        </div>
        <div id="pkCal"></div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="">
      <div class="pk-sidebar">
        <div class="pk-hcard">
          <div class="pk-hcard-head"><h2>Официални празници и почивни дни през 2029 г.</h2></div>
          <div class="pk-hcard-body" id="pkHbody2029"></div>
        </div>
        <div class="pk-videas" id="pkVid2029">
          <h2>Идеи за пускане на отпуски 2029</h2>
        </div>
        <div class="mt-8">
          <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Други години</h3>
          <div class="flex flex-col gap-2">
            <a href="/2026" class="flex items-center justify-between px-4 py-3 bg-white border border-gray-200 rounded-lg hover:border-brand-500 hover:bg-brand-50 transition-colors"><span class="font-semibold text-gray-700">Календар 2026</span><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
            <a href="/2027" class="flex items-center justify-between px-4 py-3 bg-white border border-gray-200 rounded-lg hover:border-brand-500 hover:bg-brand-50 transition-colors"><span class="font-semibold text-gray-700">Календар 2027</span><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
            <a href="/2028" class="flex items-center justify-between px-4 py-3 bg-white border border-gray-200 rounded-lg hover:border-brand-500 hover:bg-brand-50 transition-colors"><span class="font-semibold text-gray-700">Календар 2028</span><svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- FAQ -->
<section class="bg-white border-t border-gray-200 py-14 sm:py-16">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left max-w-4xl">
    <h2 class="text-xl font-bold text-gray-800 mb-8">Често задавани въпроси за 2029 г.</h2>
    <div class="space-y-5">
      <details class="border border-gray-200 rounded-lg" open>
        <summary class="px-4 py-3 font-semibold text-gray-700 cursor-pointer hover:bg-gray-50">Колко работни дни има през 2029 г.?</summary>
        <div class="px-4 pb-4 text-gray-600">През 2029 г. има <strong>249 работни дни</strong> и <strong>1992 работни часа</strong> (при 8-часов работен ден).</div>
      </details>
      <details class="border border-gray-200 rounded-lg">
        <summary class="px-4 py-3 font-semibold text-gray-700 cursor-pointer hover:bg-gray-50">Кога е Великден 2029?</summary>
        <div class="px-4 pb-4 text-gray-600">Великден (Възкресение Христово) през 2029 г. е на <strong>8 април</strong> (неделя). Великденските празници включват Велики петък (6 април), Велика събота (7 април) и Великденски понеделник (9 април).</div>
      </details>
      <details class="border border-gray-200 rounded-lg">
        <summary class="px-4 py-3 font-semibold text-gray-700 cursor-pointer hover:bg-gray-50">Какви са официалните празници в България през 2029 г.?</summary>
        <div class="px-4 pb-4 text-gray-600">
          <ul class="list-disc list-inside space-y-1 mt-2">
            <li>1 януари – Нова година</li>
            <li>3 и 5 март – Ден на Освобождението</li>
            <li>6–9 април – Великден</li>
            <li>1 май – Ден на труда</li>
            <li>6–7 май – Гергьовден</li>
            <li>24 май – Ден на просветата</li>
            <li>6 септември – Съединението</li>
            <li>22 и 24 септември – Ден на независимостта</li>
            <li>24–26 декември – Коледа</li>
          </ul>
        </div>
      </details>
    </div>
  </div>
</section>

<!-- Calendar Script -->
<script>
(function(){
var YEAR=2029;
var M=['Януари','Февруари','Март','Април','Май','Юни','Юли','Август','Септември','Октомври','Ноември','Декември'];
var DH=['П','В','С','Ч','П','С','Н'];
var WD=[22,20,21,19,20,21,22,23,18,23,22,18];

var hol={
  '0-1':'Нова година',
  '2-3':'Ден на Освобождението','2-5':'Почивен ден (Ден на Освобождението)',
  '3-6':'Велики петък','3-7':'Велика събота','3-9':'Великден (понеделник)',
  '4-1':'Ден на труда','4-6':'Гергьовден','4-7':'Почивен ден (Гергьовден)',
  '4-24':'Ден на просветата и културата',
  '8-6':'Съединението на България','8-22':'Ден на независимостта','8-24':'Почивен ден (Ден на независимостта)',
  '11-24':'Бъдни вечер','11-25':'Коледа','11-26':'Коледа (втори ден)'
};
var east={'3-8':'Великден – Възкресение Христово'};
var vac={
  '2-6':1,'2-7':1,'2-8':1,'2-9':1,
  '3-2':1,'3-3':1,'3-4':1,'3-5':1,'3-30':1,
  '4-2':1,'4-3':1,'4-4':1,
  '4-21':1,'4-22':1,'4-23':1,'4-25':1,
  '8-3':1,'8-4':1,'8-5':1,'8-7':1,
  '8-21':1,
  '11-27':1,'11-28':1,'11-31':1
};

function bld(m){
  var dim=new Date(YEAR,m+1,0).getDate(),sd=new Date(YEAR,m,1).getDay();sd=sd===0?6:sd-1;
  var wd=WD[m],hr=wd*8;
  var h='<div class="pk-month"><div class="pk-month-name">'+M[m]+'</div><table class="pk-tbl"><thead><tr>';
  for(var i=0;i<7;i++) h+='<th>'+DH[i]+'</th>';
  h+='</tr></thead><tbody><tr>';
  for(var i=0;i<sd;i++) h+='<td></td>';
  var c=sd;
  for(var d=1;d<=dim;d++){
    var k=m+'-'+d,dt=new Date(YEAR,m,d),dw=dt.getDay(),cls=[],tip='';
    if(east[k]){cls.push('pk-east');tip=east[k]}
    else if(hol[k]){cls.push('pk-hol');tip=hol[k]}
    else if(vac[k]){cls.push('pk-vac');tip='Предложение за отпуск'}
    if(dw===0)cls.push('pk-sun');if(dw===6)cls.push('pk-sat');
    var now=new Date();if(now.getFullYear()===YEAR&&now.getMonth()===m&&now.getDate()===d)cls.push('pk-today');
    h+='<td'+(cls.length?' class="'+cls.join(' ')+'"':'')+'><span class="pk-d">'+d+'</span>';
    if(tip)h+='<span class="pk-tip">'+tip+'</span>';
    h+='</td>';c++;if(c%7===0&&d<dim)h+='</tr><tr>';
  }
  while(c%7!==0){h+='<td></td>';c++}
  h+='</tr></tbody></table><div class="pk-foot">'+wd+' работни дни / '+hr+' часа</div></div>';
  return h;
}

var el=document.getElementById('pkCal'),out='';
for(var i=0;i<12;i+=2) out+='<div class="pk-row">'+bld(i)+bld(i+1)+'</div>';
el.innerHTML=out;
})();

(function(){
var hl=[
  {d:'1 ЯНУ',n:'Нова година'},
  {d:'3 МАР',n:'Ден на Освобождението на България от османско робство'},
  {d:'8 АПР',n:'Великден – Възкресение Христово'},
  {d:'1 МАЙ',n:'Ден на труда и на международната работническа солидарност'},
  {d:'6 МАЙ',n:'Гергьовден, Ден на храбростта и Българската армия'},
  {d:'24 МАЙ',n:'Ден на българската просвета и култура и на славянската писменост'},
  {d:'6 СЕП',n:'Съединението на България'},
  {d:'22 СЕП',n:'Ден на независимостта на България'},
  {d:'24–26 ДЕК',n:'Коледа'}
];
var hb=document.getElementById('pkHbody2029'),hh='';
for(var i=0;i<hl.length;i++) hh+='<div class="pk-hi"><span class="pk-hi-date">'+hl[i].d+'</span><span class="pk-hi-name">'+hl[i].n+'</span></div>';
hb.innerHTML=hh;

var ideas=[
  {p:'Март',t:'3 март – дълъг уикенд',d:'Вземете 4 дни отпуск (6–9 март) и получавате 9 дни почивка!',l:'4 дни',o:'9 дни'},
  {p:'Април',t:'Великден – мега ваканция',d:'Вземете 4 дни (2–5 април) и получете 10 дни непрекъсната почивка!',l:'4 дни',o:'10 дни'},
  {p:'Април – Май',t:'1 май + Гергьовден',d:'Вземете 3 дни (30 апр, 2–4 май) и получете 9 дни почивка!',l:'3 дни',o:'9 дни'},
  {p:'Май',t:'24 май – дълъг уикенд',d:'Вземете 4 дни (21–23 и 25 май) и получете 9 дни почивка!',l:'4 дни',o:'9 дни'},
  {p:'Септември',t:'Съединение + Независимост',d:'С 4 дни отпуск (3–5 и 7 септ.) около 6.09 и 21.09 – до 9 дни почивка.',l:'4 дни',o:'9 дни'},
  {p:'Декември',t:'Коледа + Нова година',d:'С 3 дни отпуск (27, 28, 31 дек) получавате 11 дни непрекъсната почивка!',l:'3 дни',o:'11 дни'}
];
var ve=document.getElementById('pkVid2029'),vh='<h2>Идеи за пускане на отпуски 2029</h2>';
for(var j=0;j<ideas.length;j++){
  var v=ideas[j];
  vh+='<div class="pk-vc"><div class="pk-vc-per">'+v.p+'</div><div class="pk-vc-t">'+v.t+'</div><div class="pk-vc-d">'+v.d+'</div><div class="pk-vc-s">Отпуск: <span>'+v.l+'</span>&nbsp;|&nbsp;Почивка: <span>'+v.o+'</span></div></div>';
}
ve.innerHTML=vh;
})();
</script>

<?php include 'includes/footer.php'; ?>
