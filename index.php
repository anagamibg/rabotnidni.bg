<?php
$pageTitle = 'Работни дни 2026, 2027, 2028, 2029 | Календар с почивни дни и празници | rabotnidni.bg';
$pageDescription = 'Пълен календар с работни дни, почивни дни и официални празници в България за 2026, 2027, 2028 и 2029 г. Идеи за отпуски и удължени почивки.';
$pageUrl = 'https://rabotnidni.bg/';
$canonicalUrl = 'https://rabotnidni.bg/';
$pageYear = '';

$jsonLd = json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'WebSite',
  'name' => 'rabotnidni.bg',
  'url' => 'https://rabotnidni.bg/',
  'description' => 'Календар с работни дни, почивни дни и официални празници в България',
  'inLanguage' => 'bg',
  'publisher' => [
    '@type' => 'Organization',
    'name' => 'rabotnidni.bg',
    'url' => 'https://rabotnidni.bg/'
  ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-brand-800 via-brand-700 to-brand-900 text-white py-14 sm:py-20">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold mb-5 leading-tight tracking-tight">
      Работни дни и почивни дни<br class="hidden sm:block"> в България
    </h1>
    <p class="text-base sm:text-lg text-brand-200 max-w-2xl mx-auto mb-10 leading-relaxed">
      Пълни календари с официални празници, работни дни и умни идеи за отпуски за 2026&ndash;2029 г.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-3">
      <a href="/2026" class="inline-flex items-center gap-2 px-7 py-3.5 bg-white text-brand-700 rounded-xl text-base font-bold hover:bg-brand-50 transition-colors shadow-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Календар 2026
      </a>
    </div>
  </div>
</section>

<!-- Year Cards -->
<section class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left py-14 sm:py-16">
  <h2 class="text-2xl font-bold text-gray-800 mb-10 text-center">Изберете година</h2>
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
    <?php
    $yearData = [
      2026 => ['wd' => 248, 'hours' => 1984, 'easter' => '12 април', 'holidays' => 15],
      2027 => ['wd' => 249, 'hours' => 1992, 'easter' => '2 май', 'holidays' => 14],
      2028 => ['wd' => 248, 'hours' => 1984, 'easter' => '16 април', 'holidays' => 14],
      2029 => ['wd' => 249, 'hours' => 1992, 'easter' => '8 април', 'holidays' => 15],
    ];
    foreach ($yearData as $year => $data):
    ?>
    <a href="/<?php echo (int)$year; ?>" class="year-card <?php echo ($year == 2026) ? 'active' : ''; ?>">
      <div class="text-2xl sm:text-3xl font-extrabold text-brand-700 mb-4"><?php echo (int)$year; ?></div>
      <div class="space-y-2.5 text-sm text-gray-600">
        <div class="flex justify-between">
          <span>Работни дни:</span>
          <span class="font-bold text-gray-800"><?php echo (int)$data['wd']; ?></span>
        </div>
        <div class="flex justify-between">
          <span>Работни часове:</span>
          <span class="font-bold text-gray-800"><?php echo number_format((int)$data['hours']); ?></span>
        </div>
        <div class="flex justify-between">
          <span>Великден:</span>
          <span class="font-bold text-cyan-600"><?php echo htmlspecialchars($data['easter'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <div class="flex justify-between">
          <span>Почивни дни:</span>
          <span class="font-bold text-emerald-600"><?php echo (int)$data['holidays']; ?></span>
        </div>
      </div>
      <div class="mt-5 text-brand-600 font-semibold text-sm flex items-center gap-1">
        Виж календара
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- 2026 Calendar on homepage -->
<section class="bg-white border-t border-gray-200 py-14 sm:py-16">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left">
    <div class="mb-10">
      <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">Календар 2026</h2>
    </div>

    <!-- Stats -->
    <div class="flex flex-wrap gap-x-8 gap-y-2 text-sm text-gray-600 mb-10">
      <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">248</span> работни дни</div>
      <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">1984</span> работни часа</div>
      <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">15</span> почивни дни</div>
      <div class="flex items-baseline gap-1.5"><span class="text-lg font-extrabold text-gray-900">12 апр</span> Великден</div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[60%_1fr] gap-8 lg:gap-10">
      <!-- Calendar -->
      <div class="">
        <div class="pk-calendars">
          <div class="pk-legend">
            <div class="pk-lg-item"><div class="pk-lg-dot h"></div>Официални почивни дни</div>
            <div class="pk-lg-item"><div class="pk-lg-dot v"></div>Идея за отпуск</div>
            <div class="pk-lg-item"><div class="pk-lg-dot e"></div>Великден 2026 &rarr; 12 април</div>
            <div class="pk-lg-item"><div class="pk-lg-dot s"></div>Неучебни дни / Ученически ваканции</div>
          </div>
          <div id="pkCal"></div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="">
        <div class="pk-sidebar">
          <div class="pk-hcard">
            <div class="pk-hcard-head"><h3>Официални празници и почивни дни през 2026 г.</h3></div>
            <div class="pk-hcard-body" id="pkHbody2026"></div>
          </div>
          <div class="pk-videas" id="pkVid2026">
            <h3>Идеи за пускане на отпуски 2026</h3>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-10">
      <a href="/2026" class="inline-flex items-center gap-2 px-6 py-3 bg-brand-600 text-white rounded-xl text-base font-bold hover:bg-brand-700 transition-colors">
        Пълна страница за 2026
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- Info Section (SEO content) -->
<section class="border-t border-gray-200 py-14 sm:py-16">
  <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 text-left max-w-4xl">
    <h2 class="text-2xl font-bold text-gray-800 mb-8">Официални празници в България</h2>
    <div class="text-gray-600 leading-relaxed space-y-4">
      <p>Съгласно <strong>чл. 154 от Кодекса на труда</strong>, официалните празници в Република България са:</p>
      <ul class="space-y-3 list-disc list-inside pl-2">
        <li><strong>1 януари</strong> &ndash; Нова година</li>
        <li><strong>3 март</strong> &ndash; Ден на Освобождението на България от османско робство</li>
        <li><strong>1 май</strong> &ndash; Ден на труда и на международната работническа солидарност</li>
        <li><strong>6 май</strong> &ndash; Гергьовден, Ден на храбростта и Българската армия</li>
        <li><strong>24 май</strong> &ndash; Ден на българската просвета и култура и на славянската писменост</li>
        <li><strong>6 септември</strong> &ndash; Ден на Съединението</li>
        <li><strong>22 септември</strong> &ndash; Ден на независимостта на България</li>
        <li><strong>24 декември</strong> &ndash; Бъдни вечер</li>
        <li><strong>25 и 26 декември</strong> &ndash; Рождество Христово (Коледа)</li>
        <li><strong>Великден</strong> &ndash; Велики петък, Велика събота, Възкресение Христово и Великденски понеделник (подвижен празник)</li>
      </ul>
      <p>Когато официален празник съвпадне със събота или неделя, първият работен ден след него се обявява за почивен. Нашите календари отразяват всички такива промени.</p>
    </div>
  </div>
</section>

<!-- Calendar Script for 2026 -->
<script>
(function(){
var YEAR=2026;
var M=['Януари','Февруари','Март','Април','Май','Юни','Юли','Август','Септември','Октомври','Ноември','Декември'];
var DH=['П','В','С','Ч','П','С','Н'];
var WD=[20,20,21,20,18,22,23,21,20,22,21,20];

var hol={
  '0-1':'Нова година','0-2':'Почивен ден (обявен)',
  '2-3':'Ден на Освобождението',
  '3-10':'Велики петък','3-11':'Велика събота','3-13':'Великден (понеделник)',
  '4-1':'Ден на труда','4-6':'Гергьовден',
  '4-24':'Ден на просветата и културата','4-25':'Почивен ден (Ден на просветата)',
  '8-6':'Съединението на България','8-7':'Почивен ден (Съединението)',
  '8-22':'Ден на независимостта',
  '11-24':'Бъдни вечер','11-25':'Коледа','11-26':'Коледа (втори ден)','11-28':'Почивен ден (Коледа)'
};
var east={'3-12':'Великден – Възкресение Христово'};
var sch={
  '1-2':'Междусрочна ваканция','2-2':'Неучебен ден',
  '3-6':'Пролетна ваканция','3-7':'Пролетна ваканция','3-8':'Пролетна ваканция','3-9':'Пролетна ваканция',
  '4-20':'Неучебен ден (матури/НВО)','4-22':'Неучебен ден (матури/НВО)'
};
var vac={
  '2-2':0,'3-6':0,'3-7':0,'3-8':0,'3-9':0,
  '4-4':1,'4-5':1,'4-7':1,'4-8':1,
  '4-20':0,'4-21':1,'4-22':0,
  '8-21':1,'8-23':1,'8-24':1,'8-25':1,
  '11-21':1,'11-22':1,'11-23':1,
  '11-29':1,'11-30':1,'11-31':1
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
    else if(sch[k]){cls.push('pk-sch');tip=sch[k]}
    else if(vac[k]===1){cls.push('pk-vac');tip='Предложение за отпуск'}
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
  {d:'1–2 ЯНУ',n:'Нова година (2 януари обявен за почивен)'},
  {d:'3 МАР',n:'Ден на Освобождението на България от османско робство'},
  {d:'12 АПР',n:'Великден – Възкресение Христово'},
  {d:'1 МАЙ',n:'Ден на труда и на международната работническа солидарност'},
  {d:'6 МАЙ',n:'Гергьовден, Ден на храбростта и Българската армия'},
  {d:'24 МАЙ',n:'Ден на българската просвета и култура и на славянската писменост'},
  {d:'6 СЕП',n:'Съединението на България'},
  {d:'22 СЕП',n:'Ден на независимостта на България'},
  {d:'24–26 ДЕК',n:'Коледа'}
];
var hb=document.getElementById('pkHbody2026'),hh='';
for(var i=0;i<hl.length;i++) hh+='<div class="pk-hi"><span class="pk-hi-date">'+hl[i].d+'</span><span class="pk-hi-name">'+hl[i].n+'</span></div>';
hb.innerHTML=hh;

var ideas=[
  {p:'Март',t:'3 март – дълъг уикенд',d:'Вземете 1 ден отпуск (2 март, понеделник) и получавате 4 дни почивка!',l:'1 ден',o:'4 дни'},
  {p:'Април',t:'Великден – мега ваканция',d:'Вземете 4 дни (6–9 април) и получете 10 дни непрекъсната почивка!',l:'4 дни',o:'10 дни'},
  {p:'Май',t:'1 май + Гергьовден',d:'Вземете 4 дни (4, 5, 7, 8 май) и получете 10 дни почивка!',l:'4 дни',o:'10 дни'},
  {p:'Май',t:'24 май – дълъг уикенд',d:'Вземете 3 дни (20–22 май) и получете 9 дни почивка!',l:'3 дни',o:'9 дни'},
  {p:'Септември',t:'22 септември – дълъг уикенд',d:'С 4 дни отпуск (21, 23–25 септ.) получавате 9 дни почивка.',l:'4 дни',o:'9 дни'},
  {p:'Декември',t:'Коледа + Нова година',d:'С 3 дни отпуск (21–23 дек) + 3 дни (29–31 дек) получавате 12 дни непрекъсната почивка!',l:'6 дни',o:'12 дни'}
];
var ve=document.getElementById('pkVid2026'),vh='<h3>Идеи за пускане на отпуски 2026</h3>';
for(var j=0;j<ideas.length;j++){
  var v=ideas[j];
  vh+='<div class="pk-vc"><div class="pk-vc-per">'+v.p+'</div><div class="pk-vc-t">'+v.t+'</div><div class="pk-vc-d">'+v.d+'</div><div class="pk-vc-s">Отпуск: <span>'+v.l+'</span>&nbsp;|&nbsp;Почивка: <span>'+v.o+'</span></div></div>';
}
ve.innerHTML=vh;
})();
</script>

<?php include 'includes/footer.php'; ?>
