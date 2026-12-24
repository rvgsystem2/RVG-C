import './scroll-studio';
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
const progress = document.querySelector('[data-scroll-progress]');
const flower = document.querySelector('.ag-process-flower');
let scrollFrame;
function scrollUpdate() {
  scrollFrame = null;
  const range = document.documentElement.scrollHeight - innerHeight;
  if (progress) progress.style.transform = `scaleX(${range > 0 ? scrollY / range : 0})`;
  if (reduceMotion.matches) return;
  if (flower) flower.style.setProperty('--process-rotation', `${scrollY * .035}deg`);
  document.querySelectorAll('[data-parallax]').forEach(image => {
    const rect = image.parentElement.getBoundingClientRect();
    if (rect.bottom > 0 && rect.top < innerHeight) image.style.transform = `translateY(${(innerHeight / 2 - rect.top - rect.height / 2) * .12}px)`;
  });
}
addEventListener('scroll', () => { if (!scrollFrame) scrollFrame = requestAnimationFrame(scrollUpdate); }, { passive: true });
scrollUpdate();
async function createOrbital() {
  const host = document.querySelector('[data-agency-three]');
  if (!host) return;
  const parent = host.parentElement, button = parent.querySelector('[data-motion]');
  let renderer, raf, resizeObserver, observer;
  try {
    const T = await import('three');
    renderer = new T.WebGLRenderer({ alpha: true, antialias: devicePixelRatio < 2, powerPreference: 'low-power' });
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.6));
    renderer.outputColorSpace = T.SRGBColorSpace;
    renderer.toneMapping = T.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.6;
    host.append(renderer.domElement);
    renderer.domElement.setAttribute('aria-hidden', 'true');
    parent.classList.add('has-webgl');
    const scene = new T.Scene(), camera = new T.PerspectiveCamera(36, 1, .1, 50);
    camera.position.set(0, 0, 8.9);
    scene.add(new T.HemisphereLight(0xffddc4, 0x2b1009, 3));
    const key = new T.DirectionalLight(0xffffff, 6); key.position.set(3, 5, 6); scene.add(key);
    const rim = new T.DirectionalLight(0xe90824, 7); rim.position.set(-4, -1, 3); scene.add(rim);
    const {createStudio,studioPose,applyStudioPose}=await import('./studio-model');
    const rig=createStudio(T);scene.add(rig.group);camera.lookAt(.4,.45,0);
    let visible = true, paused = false, px = 0, py = 0, clock = 0, last = 0;
    function render(time = 0) {
      raf = null;
      const delta = Math.min((time - last) / 1000, .05); last = time;
      if (!paused && !reduceMotion.matches) clock += delta;
      const scroll = reduceMotion.matches ? 0 : Math.min(1.5, scrollY / innerHeight);
      const pose=studioPose(.46+scroll*.18);applyStudioPose(rig,pose,clock);rig.group.rotation.y+=px*.25;rig.group.rotation.x+=py*.12;camera.position.z=9.2;
      renderer.render(scene, camera);
      if (visible && !document.hidden && !paused && !reduceMotion.matches) raf = requestAnimationFrame(render);
    }
    function resume() { if (!raf && visible && !document.hidden) { last = performance.now(); render(last); } }
    function stop() { if (raf) cancelAnimationFrame(raf); raf = null; }
    resizeObserver = new ResizeObserver(() => {
      const w = host.clientWidth, h = host.clientHeight;
      if (!w || !h) return;
      renderer.setSize(w, h); camera.aspect = w / h; camera.updateProjectionMatrix(); renderer.render(scene, camera);
    }); resizeObserver.observe(host);
    host.addEventListener('pointermove', e => {const box=host.getBoundingClientRect();px=(e.clientX-box.left)/box.width-.5;py=(e.clientY-box.top)/box.height-.5;});
    host.addEventListener('pointerleave',()=>{px=py=0;});
    observer = new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(visible)resume();else stop();}); observer.observe(host);
    document.addEventListener('visibilitychange',()=>{if(document.hidden)stop();else resume();});
    button.addEventListener('click',()=>{paused=!paused;button.textContent=paused?'Play 3D':'Pause 3D';button.setAttribute('aria-pressed',String(paused));stop();resume();});
    function preferences(){stop();button.hidden=reduceMotion.matches;resume();} reduceMotion.addEventListener('change', preferences);preferences();
    renderer.domElement.addEventListener('webglcontextlost', e=>{e.preventDefault();stop();resizeObserver.disconnect();observer.disconnect();parent.classList.remove('has-webgl');host.replaceChildren();button.hidden=true;});
    window.addEventListener('pagehide',()=>{stop();resizeObserver.disconnect();observer.disconnect();rig.dispose();renderer.dispose();},{once:true});
  } catch (error) {
    if (raf) cancelAnimationFrame(raf);
    resizeObserver?.disconnect();observer?.disconnect();renderer?.dispose();
    parent.classList.remove('has-webgl');host.replaceChildren();if(button)button.hidden=true;
    console.info('3D visual unavailable; static artwork is displayed.');
  }
}
createOrbital();
import './brand-motion';

import './work-ribbon';
