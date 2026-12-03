// Original low-poly devices. No external models, API calls or image dependencies.
export function createStudio(T) {
  const group = new T.Group(), laptop = new T.Group(), lid = new T.Group(), phone = new T.Group(), cards = new T.Group();
  group.add(laptop, phone, cards);
  const textures = [], geometries = [], materials = [];
  function material(options) { const m=new T.MeshStandardMaterial(options);materials.push(m);return m; }
  const metal=material({color:0x7c858d,metalness:.88,roughness:.27}),black=material({color:0x101113,metalness:.6,roughness:.3});
  const orange=material({color:0xe90824,metalness:.25,roughness:.3}),keys=material({color:0x1e2227,metalness:.4,roughness:.5});
  function box(w,h,d,mat,parent,x=0,y=0,z=0) {const geo=new T.BoxGeometry(w,h,d);geometries.push(geo);const mesh=new T.Mesh(geo,mat);mesh.position.set(x,y,z);parent.add(mesh);return mesh;}
  function texture(draw,w=1024,h=640) {
    const canvas=document.createElement('canvas');canvas.width=w;canvas.height=h;
    const c=canvas.getContext('2d');if(!c)throw Error('Canvas unavailable');draw(c,w,h);
    const tex=new T.CanvasTexture(canvas);tex.colorSpace=T.SRGBColorSpace;tex.anisotropy=4;textures.push(tex);return tex;
  }
  const screenTexture=texture((c,w,h)=>{
    c.fillStyle='#eceee8';c.fillRect(0,0,w,h);c.fillStyle='#171918';c.fillRect(0,0,w,67);
    c.fillStyle='#fff';c.font='bold 27px Arial';c.fillText('RVG',38,45);c.font='15px Arial';c.fillText('STRATEGY     DESIGN     DIGITAL',620,42);
    c.fillStyle='#e90824';c.font='bold 15px Arial';c.fillText('YOUR NEXT CHAPTER STARTS HERE',45,122);
    c.fillStyle='#151716';c.font='bold 86px Arial';c.fillText('MAKE YOUR',40,220);c.fillText('NEXT MOVE.',40,310);
    c.fillStyle='#e90824';c.beginPath();c.arc(827,249,106,0,Math.PI*2);c.fill();c.strokeStyle='#151716';c.lineWidth=15;c.strokeRect(755,195,143,108);c.beginPath();c.moveTo(740,330);c.lineTo(913,165);c.stroke();
    c.fillStyle='#151716';c.fillRect(45,351,218,50);c.fillStyle='#fff';c.font='bold 17px Arial';c.fillText('LET’S BUILD YOUR NEXT',61,383);
    c.fillStyle='#d8dbd4';c.fillRect(0,449,w,191);['BRAND','WEBSITE','CAMPAIGN'].forEach((s,i)=>{const x=44+i*328;c.fillStyle=['#151716','#e90824','#bdc5b9'][i];c.fillRect(x,477,292,118);c.fillStyle=i===0?'#fff':'#151716';c.font='bold 23px Arial';c.fillText(s,x+20,548);});
  });
  const phoneTexture=texture((c,w,h)=>{
    c.fillStyle='#e90824';c.fillRect(0,0,w,h);c.fillStyle='#151716';c.font='bold 24px Arial';c.fillText('REAL VICTORY',35,85);
    c.font='bold 75px Arial';['GOOD','IDEAS.','REAL','IMPACT.'].forEach((s,i)=>c.fillText(s,30,220+i*87));
    c.fillStyle='#171918';c.fillRect(28,574,456,330);c.fillStyle='#f1f1e6';c.beginPath();c.arc(256,735,100,0,Math.PI*2);c.fill();c.fillStyle='#e90824';c.font='bold 140px Arial';c.fillText('R',204,785);
    c.fillStyle='#151716';c.font='24px Arial';c.fillText('Made to make a difference.',30,970);
  },512,1024);
  const campaignTexture=texture((c,w,h)=>{
    c.fillStyle='#ecede6';c.fillRect(0,0,w,h);c.fillStyle='#6f746e';c.font='bold 21px Arial';c.fillText('CREATIVE THAT CONNECTS',35,54);
    c.fillStyle='#151716';c.font='bold 55px Arial';c.fillText('STAND OUT.',35,140);c.fillText('STAY REMEMBERED.',35,205);
    c.fillStyle='#e90824';[.25,.45,.4,.65,.77,1].forEach((v,i)=>c.fillRect(40+i*90,350-v*100,62,v*100));
  },640,384);
  const screenMat=new T.MeshBasicMaterial({map:screenTexture}),phoneMat=new T.MeshBasicMaterial({map:phoneTexture}),campaignMat=new T.MeshBasicMaterial({map:campaignTexture});materials.push(screenMat,phoneMat,campaignMat);
  box(3.9,.12,2.45,metal,laptop,0,0,0);box(3.55,.015,1.37,black,laptop,0,.07,-.24);
  for(let r=0;r<4;r++)for(let col=0;col<13;col++)box(.215,.014,.225,keys,laptop,-1.52+col*.254,.082,-.72+r*.27);
  box(1.25,.008,.56,metal,laptop,0,.07,.79);
  laptop.add(lid);lid.position.set(0,.03,-1.17);
  box(3.9,2.47,.105,black,lid,0,1.235,0);box(3.68,2.25,.012,screenMat,lid,0,1.235,.06);
  box(.09,.035,.015,keys,lid,0,2.42,.06);
  box(1.23,2.54,.16,black,phone);box(1.12,2.37,.012,phoneMat,phone,0,0,.09);box(.3,.035,.015,keys,phone,0,1.1,.105);
  const card=box(2.4,1.44,.05,campaignMat,cards);card.rotation.y=-.15;
  const ringGeo=new T.TorusGeometry(2.45,.012,8,100);geometries.push(ringGeo);
  const orbit=new T.Mesh(ringGeo,orange);orbit.rotation.set(.3,.5,.1);group.add(orbit);
  const beadGeo=new T.SphereGeometry(.075,16,12);geometries.push(beadGeo);
  for(let i=0;i<8;i++){const m=new T.Mesh(beadGeo,orange),a=i*Math.PI/4;m.position.set(Math.cos(a)*2.7,Math.sin(a)*2,.3*Math.sin(a));group.add(m);}
  return {group,laptop,lid,phone,cards,orbit,dispose(){textures.forEach(x=>x.dispose());geometries.forEach(x=>x.dispose());materials.forEach(x=>x.dispose());}};
}
export const clamp=(value,min=0,max=1)=>Math.max(min,Math.min(max,value));
export function studioPose(progress){
  const p=clamp(progress),build=clamp(p/.35),amplify=clamp((p-.32)/.34),connect=clamp((p-.67)/.33);
  return {rotationX:.14-connect*.12,rotationY:-.65+build*.95-amplify*.7+connect*.2,rotationZ:-.09+amplify*.11,
    x:-.1-amplify*.65+connect*.25,y:-.4+build*.12,scale:.92+build*.1-connect*.1,
    lid:1.4-build*1.35,phoneX:3.3-amplify*1.1-connect*.2,phoneY:-.2+amplify*.45,phoneScale:.001+amplify*.999,
    cardX:2.25-connect*.3,cardY:2.7-amplify*1.05-connect*.1,cardScale:.001+amplify*.999,
    cameraZ:8.8-build*.45+amplify*1.2-connect*.25,orbitScale:.7+connect*.65};
}
export function applyStudioPose(rig,pose,time=0){
  rig.group.rotation.set(pose.rotationX,pose.rotationY,pose.rotationZ);
  rig.group.position.set(pose.x,pose.y+Math.sin(time*.7)*.035,0);rig.group.scale.setScalar(pose.scale);
  rig.lid.rotation.x=pose.lid;
  rig.phone.position.set(pose.phoneX,pose.phoneY,.6);rig.phone.scale.setScalar(pose.phoneScale);rig.phone.rotation.set(.04,-.2+Math.sin(time*.3)*.04,-.1);
  rig.cards.position.set(pose.cardX,pose.cardY,-.5);rig.cards.scale.setScalar(pose.cardScale);rig.cards.rotation.z=.06;
  rig.orbit.scale.setScalar(pose.orbitScale);rig.orbit.rotation.z=.2+time*.035;
}
