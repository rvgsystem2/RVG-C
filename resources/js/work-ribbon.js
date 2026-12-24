import {ribbonLayout} from './work-ribbon-layout';
const clamp=(x,min=0,max=1)=>Math.max(min,Math.min(max,x));
const motion=matchMedia('(prefers-reduced-motion: reduce)');
document.querySelectorAll('[data-work-ribbon]').forEach(initRibbon);
function initRibbon(section){
 let items;try{items=JSON.parse(section.querySelector('[data-ribbon-items]').textContent);}catch{return;}
 if(!items.length)return;
 const stage=section.querySelector('.rvg-ribbon-stage'),orbit=section.querySelector('[data-ribbon-orbit]');
 const title=section.querySelector('[data-ribbon-title]'),kind=section.querySelector('[data-ribbon-kind]'),link=section.querySelector('[data-ribbon-link]'),count=section.querySelector('[data-ribbon-count]');
 const pauseButton=section.querySelector('[data-ribbon-pause]'),progressBar=section.querySelector('[data-ribbon-progress]');
 let target=0,current=0,frame=null,visible=false,paused=false,destroyed=false,active=-1,pointerX=0,pointerY=0;
 const segments=8;
 const {total,radius,tileWidth,step,travel}=ribbonLayout(items.length);
 const fragment=document.createDocumentFragment();
 for(let index=0;index<total;index++){
   const item=items[index%items.length],panel=document.createElement('div');panel.className='rvg-ribbon-panel';panel.style.transform=`rotateY(${index*step}deg)`;
   for(let slice=0;slice<segments;slice++){
     const strip=document.createElement('div');strip.className='rvg-ribbon-slice';
     const sliceAngle=((slice+.5)/segments-.5)*(tileWidth/radius)*180/Math.PI;
     strip.style.width=`${tileWidth/segments+.8}px`;strip.style.transform=`translate(-50%,-50%) rotateY(${sliceAngle}deg) translateZ(${radius}px)`;
     const image=document.createElement('img');image.src=item.image;image.alt='';image.draggable=false;image.decoding='async';image.loading='lazy';image.style.width=`${tileWidth}px`;image.style.left=`${-slice*tileWidth/segments}px`;
     strip.append(image);panel.append(strip);
   }
   fragment.append(panel);
 }
 orbit.append(fragment);section.classList.add('rvg-ribbon-enhanced');
 function read(){const top=parseFloat(getComputedStyle(stage).top)||0;return clamp((top-section.getBoundingClientRect().top)/Math.max(1,section.offsetHeight-stage.offsetHeight));}
 function show(index){index=(index%items.length+items.length)%items.length;if(index===active)return;active=index;const item=items[index];title.textContent=item.title;kind.textContent=`${item.kind} · ${item.category}`;if(link)link.href=item.url;count.textContent=`${String(index+1).padStart(2,'0')} / ${String(items.length).padStart(2,'0')}`;section.dataset.activeWork=String(index);}
 function paint(p){
   // Each panel crosses the front of the cylinder in scroll order.
   const turn=-p*travel*step;
   const entrance=clamp(p/.12),exit=clamp((p-.88)/.12);
   const y=(1-entrance)*170-exit*110;
   orbit.style.transform=`translate3d(-50%,calc(-50% + ${y}px),-210px) rotateZ(${-13+Math.sin(p*Math.PI)*7}deg) rotateX(${-13+pointerY*2}deg) rotateY(${turn+pointerX*2}deg)`;
   const viewport=stage.clientWidth,scale=clamp(viewport/1350,.38,1.18);
   orbit.style.scale=String(scale);
   section.style.setProperty('--ribbon-progress',String(p));progressBar.style.transform=`scaleX(${p})`;
   show(Math.round(p*travel));
   section.querySelector('[data-ribbon-prev]').disabled=p<.001;section.querySelector('[data-ribbon-next]').disabled=p>.999;
 }
 function tick(){frame=null;if(!visible||paused||document.hidden||destroyed||motion.matches)return;current+=(target-current)*.12;if(Math.abs(target-current)<.0001)current=target;paint(current);if(Math.abs(target-current)>.0001)frame=requestAnimationFrame(tick);}
 function wake(){if(!frame&&visible&&!paused&&!document.hidden&&!motion.matches&&!destroyed)frame=requestAnimationFrame(tick);}
 function stop(){if(frame)cancelAnimationFrame(frame);frame=null;}
 function scroll(){if(motion.matches)return;target=read();wake();}
 function jump(delta){if(motion.matches)return;paused=false;pauseButton.setAttribute('aria-pressed','false');pauseButton.textContent='Pause motion';const next=clamp(Math.round(current*travel)+delta,0,travel),p=next/travel;const top=parseFloat(getComputedStyle(stage).top)||0;const distance=section.offsetHeight-stage.offsetHeight;const y=scrollY+section.getBoundingClientRect().top-top+p*distance;scrollTo({top:y,behavior:'smooth'});}
 section.querySelector('[data-ribbon-next]').addEventListener('click',()=>jump(1));section.querySelector('[data-ribbon-prev]').addEventListener('click',()=>jump(-1));
 pauseButton.addEventListener('click',()=>{paused=!paused;pauseButton.textContent=paused?'Resume motion':'Pause motion';pauseButton.setAttribute('aria-pressed',String(paused));if(paused)stop();else{target=read();wake();}});
 function preference(){stop();section.classList.toggle('rvg-ribbon-reduced',motion.matches);if(!motion.matches){current=target=read();paint(current);wake();}}
 motion.addEventListener('change',preference);preference();
 const observer=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(visible){target=read();wake();}else stop();});observer.observe(section);
 const resize=new ResizeObserver(()=>{target=read();paint(current);wake();});resize.observe(stage);
 const signal=new AbortController();
 addEventListener('scroll',scroll,{passive:true,signal:signal.signal});
 stage.addEventListener('pointermove',event=>{if(motion.matches||paused)return;const r=stage.getBoundingClientRect();pointerX=(event.clientX-r.left)/r.width-.5;pointerY=(event.clientY-r.top)/r.height-.5;paint(current);},{passive:true,signal:signal.signal});
 stage.addEventListener('pointerleave',()=>{pointerX=pointerY=0;if(!paused)paint(current);},{signal:signal.signal});
 document.addEventListener('visibilitychange',()=>{if(document.hidden)stop();else{target=read();wake();}},{signal:signal.signal});
 addEventListener('pagehide',event=>{stop();if(!event.persisted){destroyed=true;observer.disconnect();resize.disconnect();signal.abort();motion.removeEventListener('change',preference);} });
 addEventListener('pageshow',event=>{if(event.persisted){target=read();wake();}});
}
const hero=document.querySelector('[data-motion-hero]');
if(hero){
 let frame;function heroScroll(){frame=null;if(motion.matches)return;const r=hero.getBoundingClientRect(),p=clamp(-r.top/Math.max(1,r.height));hero.style.setProperty('--hero-scroll',String(p));}
 addEventListener('scroll',()=>{if(!frame)frame=requestAnimationFrame(heroScroll);},{passive:true});heroScroll();
}
