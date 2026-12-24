import {clamp,studioPose,applyStudioPose,createStudio} from './studio-model';
const section=document.querySelector('[data-scroll-studio]');
if(section) initStudio(section);
function initStudio(section){
  section.classList.add('is-enhanced');
  const motion=matchMedia('(prefers-reduced-motion: reduce)'),stage=section.querySelector('.ag-journey-stage');
  const host=section.querySelector('[data-studio-canvas]'),art=section.querySelector('.ag-journey-art');
  const chapters=[...section.querySelectorAll('[data-chapter]')],jumps=[...section.querySelectorAll('[data-chapter-jump]')];
  const pause=section.querySelector('[data-studio-pause]'),fill=section.querySelector('[data-scene-progress]');
  const percent=section.querySelector('[data-scene-percent]'),caption=section.querySelector('[data-scene-caption]');
  const captions=['AN IDEA WORTH BUILDING.','DESIGNED TO WORK BEAUTIFULLY.','MADE TO MOVE YOUR AUDIENCE.','EVERY TOUCHPOINT. ONE STORY.'];
  let visible=false,paused=false,frame=null,position=0,target=0,previousChapter=-1,clock=0,last=0,renderer=null,rig=null,camera=null,scene=null,disposed=false;
  const compact=()=>innerWidth<=760;
  function readProgress(){const rect=section.getBoundingClientRect(),top=parseFloat(getComputedStyle(stage).top)||0;return clamp((top-rect.top)/Math.max(1,section.offsetHeight-stage.offsetHeight));}
  function update(p){
    const chapter=Math.min(3,Math.floor(p*4));
    if(chapter!==previousChapter){chapters.forEach((el,i)=>{el.hidden=i!==chapter;});jumps.forEach((b,i)=>b.setAttribute('aria-pressed',String(i===chapter)));caption.textContent=captions[chapter];section.dataset.activeChapter=String(chapter);previousChapter=chapter;}
    section.style.setProperty('--journey-progress',String(p));fill.style.transform=`scaleX(${p})`;percent.textContent=`${Math.round(p*100)}%`;
    const pose=studioPose(p);
    // CSS devices follow the same scroll when WebGL is unavailable.
    art.style.setProperty('--device-ry',`${pose.rotationY*57.3}deg`);art.style.setProperty('--device-rx',`${13+pose.rotationX*57.3}deg`);
    art.style.setProperty('--device-scale',`${1-p*.12}`);art.style.setProperty('--lid-rx',`${-pose.lid*57.3}deg`);
    art.style.setProperty('--phone-reveal',String(clamp((p-.3)*3)));art.style.setProperty('--card-reveal',String(clamp((p-.48)*4)));
    art.style.setProperty('--device-x',`${-p*11}%`);art.style.setProperty('--orbital-rotation',`${p*200}deg`);
    if(rig){applyStudioPose(rig,pose,motion.matches?0:clock);camera.position.z=pose.cameraZ+(compact()?1.5:0);camera.lookAt(.4,.45,0);renderer.render(scene,camera);}
  }
  function tick(now){frame=null;if(disposed||document.hidden||!visible||paused)return;const delta=Math.min((now-last)/1000,.05);last=now;clock+=delta;
    position=motion.matches?target:position+(target-position)*Math.min(1,delta*12);if(Math.abs(position-target)<.0001)position=target;
    update(position);if(!motion.matches)frame=requestAnimationFrame(tick);
  }
  function wake(){if(!frame&&visible&&!document.hidden&&!paused&&!disposed){last=performance.now();frame=requestAnimationFrame(tick);}}
  function stop(){if(frame)cancelAnimationFrame(frame);frame=null;}
  function scroll(){if(motion.matches)return;target=readProgress();wake();}
  addEventListener('scroll',scroll,{passive:true});
  const watcher=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(visible){scroll();wake();}else stop();});watcher.observe(section);
  const size=new ResizeObserver(()=>{if(renderer){const w=host.clientWidth,h=host.clientHeight;if(w&&h){renderer.setSize(w,h);camera.aspect=w/h;camera.updateProjectionMatrix();}}scroll();update(position);});size.observe(art);
  function preference(){stop();section.classList.toggle('ag-journey-reduced',motion.matches);pause.hidden=motion.matches;target=motion.matches ? .55 : readProgress();position=target;update(position);wake();}
  motion.addEventListener('change',preference);preference();
  pause.addEventListener('click',()=>{paused=!paused;pause.textContent=paused?'Resume animation':'Pause animation';pause.setAttribute('aria-pressed',String(paused));if(paused)stop();else{target=readProgress();wake();}});
  jumps.forEach((button,i)=>button.addEventListener('click',()=>{const top=parseFloat(getComputedStyle(stage).top)||0;const destination=section.getBoundingClientRect().top+scrollY-top+(section.offsetHeight-stage.offsetHeight)*((i+.18)/4);scrollTo({top:destination,behavior:motion.matches?'instant':'smooth'});}));
  document.addEventListener('visibilitychange',()=>document.hidden?stop():wake());
  const controller=new AbortController();
  addEventListener('pointermove',event=>{if(!visible||motion.matches)return;art.style.setProperty('--pointer-x',`${(event.clientX/innerWidth-.5)*10}px`);},{passive:true,signal:controller.signal});
  function fallback(){renderer?.dispose();renderer=null;rig?.dispose();rig=null;host.replaceChildren();art.classList.remove('has-webgl');}
  // Load only as the scene approaches the viewport.
  const loader=new IntersectionObserver(async entries=>{if(!entries[0].isIntersecting)return;loader.disconnect();
    try{const T=await import('three');if(disposed)return;
      renderer=new T.WebGLRenderer({alpha:true,antialias:devicePixelRatio<2,powerPreference:'low-power'});renderer.setPixelRatio(Math.min(devicePixelRatio,compact()?1.3:1.6));renderer.outputColorSpace=T.SRGBColorSpace;renderer.toneMapping=T.ACESFilmicToneMapping;renderer.toneMappingExposure=1.2;
      scene=new T.Scene();camera=new T.PerspectiveCamera(37,1,.1,60);
      scene.add(new T.HemisphereLight(0xffffff,0x3f352e,3));const key=new T.DirectionalLight(0xffffff,5);key.position.set(2,5,6);scene.add(key);const rim=new T.DirectionalLight(0xff8d9a,4);rim.position.set(-4,1,3);scene.add(rim);
      rig=createStudio(T);scene.add(rig.group);host.append(renderer.domElement);renderer.domElement.setAttribute('aria-hidden','true');art.classList.add('has-webgl');
      const w=host.clientWidth,h=host.clientHeight;renderer.setSize(w,h);camera.aspect=w/h;camera.updateProjectionMatrix();update(position);wake();
      renderer.domElement.addEventListener('webglcontextlost',event=>{event.preventDefault();fallback();});
    }catch{fallback();}
  },{rootMargin:'300px'});loader.observe(section);
  function destroy(){disposed=true;stop();watcher.disconnect();size.disconnect();loader.disconnect();controller.abort();removeEventListener('scroll',scroll);motion.removeEventListener('change',preference);fallback();}
  addEventListener('pagehide',event=>{if(event.persisted)stop();else destroy();});addEventListener('pageshow',event=>{if(event.persisted){scroll();wake();}});
}
