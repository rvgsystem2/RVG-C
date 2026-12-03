const main=document.querySelector('main.rvg-premium');
if(main){
 const reduced=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(hover: hover) and (pointer: fine)');
 const selector='[data-tilt],.ag-service,.ag-project,.ag-software-card,.ag-plan-card,.ag-insight,.ag-process-card,.ag-values article';
 const cards=[...new Set(main.querySelectorAll(selector))];
 let active=null,frame=null,pointer=null;
 function reset(card){card.style.setProperty('--tilt-x','0deg');card.style.setProperty('--tilt-y','0deg');card.style.setProperty('--tilt-lift','0px');card.classList.remove('is-tilting');}
 function paint(){frame=null;if(!active||!pointer||reduced.matches||!fine.matches)return;const r=active.getBoundingClientRect();const x=Math.max(0,Math.min(1,(pointer.x-r.left)/r.width)),y=Math.max(0,Math.min(1,(pointer.y-r.top)/r.height));active.style.setProperty('--tilt-x',`${(0.5-y)*9}deg`);active.style.setProperty('--tilt-y',`${(x-0.5)*12}deg`);active.style.setProperty('--shine-x',`${x*100}%`);active.style.setProperty('--shine-y',`${y*100}%`);active.style.setProperty('--tilt-lift','-5px');}
 cards.forEach(card=>{card.classList.add('ag-tilt');card.addEventListener('pointermove',event=>{if(reduced.matches||!fine.matches)return;if(active&&active!==card)reset(active);active=card;pointer={x:event.clientX,y:event.clientY};card.classList.add('is-tilting');if(!frame)frame=requestAnimationFrame(paint);});card.addEventListener('pointerleave',()=>{reset(card);if(active===card)active=null;});card.addEventListener('focusout',()=>reset(card));});
 const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('ag-entered');observer.unobserve(e.target);}}),{threshold:.12});
 const elements=main.querySelectorAll('.rvg-section-head,.ag-software-visual,.ag-plan-top,.ag-product-cta,.ag-plan-help,.ag-price-sculpture');elements.forEach((el,i)=>{el.classList.add('ag-depth-enter');el.style.setProperty('--enter-delay',`${(i%3)*60}ms`);observer.observe(el);});
 function preferences(){cards.forEach(reset);if(reduced.matches){main.querySelectorAll('.ag-depth-enter').forEach(el=>el.classList.add('ag-entered'));}active=null;}
 reduced.addEventListener('change',preferences);fine.addEventListener('change',preferences);preferences();
 const floating=main.querySelector('.ag-price-sculpture');let scrollFrame;
 function depth(){scrollFrame=null;if(reduced.matches||!floating)return;const r=floating.getBoundingClientRect();if(r.bottom<0||r.top>innerHeight)return;const p=Math.max(-1,Math.min(1,(r.top+r.height/2-innerHeight/2)/innerHeight));floating.style.setProperty('--stack-scroll',`${p*22}deg`);}
 if(floating){addEventListener('scroll',()=>{if(!scrollFrame)scrollFrame=requestAnimationFrame(depth);},{passive:true});depth();}
 addEventListener('pagehide',()=>{if(frame)cancelAnimationFrame(frame);if(scrollFrame)cancelAnimationFrame(scrollFrame);cards.forEach(reset);});
}
