/* First-person native WebGL viewer for the original Blender-generated concept lobby.
   No external engine, CDN or account required. */
(function () {
  'use strict';
  var canvas=document.getElementById('tourCanvas'), stage=document.getElementById('tourStage');
  var overlay=document.getElementById('tourLoading'), controls=document.getElementById('tourControls');
  var location=document.getElementById('tourLocation'), zoneName=document.getElementById('zoneName');
  var fallback=document.getElementById('tourFallback'), reset=document.getElementById('resetView'), fullscreen=document.getElementById('fullscreen');
  var model=window.cityHallInterior;
  function unavailable(message){
    overlay.hidden=false;overlay.querySelector('h2').textContent='3D tour unavailable';
    overlay.querySelector('p').textContent=message;fallback.hidden=false;controls.hidden=true;location.hidden=true;
  }
  if(!model||model.format!==2||!canvas){unavailable('The 3D model could not load. You can still see the lobby preview.');return;}
  var gl=canvas.getContext('webgl',{alpha:false,antialias:true,powerPreference:'low-power'});
  if(!gl){unavailable('Your browser or device does not support WebGL. You can still see the lobby preview.');return;}
  var vertexSource=[
    'attribute vec3 aPosition;','attribute vec3 aNormal;','attribute vec4 aColor;',
    'uniform mat4 uViewProjection;','varying vec3 vNormal;','varying vec4 vColor;','varying vec3 vWorld;',
    'void main(){vWorld=aPosition*.001; vNormal=aNormal; vColor=aColor; gl_Position=uViewProjection*vec4(vWorld,1.0);}'
  ].join('\n');
  var fragmentSource=[
    'precision mediump float;','varying vec3 vNormal;','varying vec4 vColor;','varying vec3 vWorld;','uniform vec3 uEye;',
    'void main(){ vec3 n=normalize(vNormal);',
    'float diffuse=max(dot(n,normalize(vec3(.35,1.,.18))),0.);',
    'float fill=max(dot(n,normalize(vec3(-.65,.75,-.45))),0.);',
    'float illumination=.52+.34*diffuse+.13*fill;',
    'vec3 c=vColor.rgb*illumination; c=mix(c,vColor.rgb,min(vColor.a,1.));',
    'c=pow(max(c,vec3(0.)),vec3(.4545));',
    'float fog=smoothstep(17.,45.,distance(vWorld,uEye))*.16;',
    'gl_FragColor=vec4(mix(c,vec3(.55,.62,.70),fog),1.); }'
  ].join('\n');
  function shader(type,source){
    var s=gl.createShader(type);gl.shaderSource(s,source);gl.compileShader(s);
    if(!gl.getShaderParameter(s,gl.COMPILE_STATUS)){gl.deleteShader(s);throw Error('Shader compilation failed');}
    return s;
  }
  function bytes(s){var data=atob(s),out=new Uint8Array(data.length);for(var i=0;i<data.length;i++)out[i]=data.charCodeAt(i);return out;}
  var program, uniformVP, uniformEye, count=model.indexCount;
  try{
    var vs=shader(gl.VERTEX_SHADER,vertexSource), fs=shader(gl.FRAGMENT_SHADER,fragmentSource);
    program=gl.createProgram();gl.attachShader(program,vs);gl.attachShader(program,fs);gl.linkProgram(program);
    gl.deleteShader(vs);gl.deleteShader(fs);
    if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw Error('Program link failed');
    gl.useProgram(program);
    var vertices=bytes(model.vertices), indices=bytes(model.indices);
    if(vertices.length!==model.vertexCount*14||indices.length!==count*2||model.vertexCount>65535)throw Error('Invalid model data');
    var vertexBuffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,vertexBuffer);gl.bufferData(gl.ARRAY_BUFFER,vertices,gl.STATIC_DRAW);
    function attribute(name,size,type,normalized,offset){
      var loc=gl.getAttribLocation(program,name);if(loc<0)throw Error('Missing attribute');
      gl.enableVertexAttribArray(loc);gl.vertexAttribPointer(loc,size,type,normalized,14,offset);
    }
    attribute('aPosition',3,gl.SHORT,false,0);
    attribute('aNormal',3,gl.BYTE,true,6);
    attribute('aColor',4,gl.UNSIGNED_BYTE,true,9);
    var indexBuffer=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indexBuffer);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,indices,gl.STATIC_DRAW);
    uniformVP=gl.getUniformLocation(program,'uViewProjection');uniformEye=gl.getUniformLocation(program,'uEye');
    gl.enable(gl.DEPTH_TEST);gl.depthFunc(gl.LEQUAL);gl.clearColor(.07,.13,.21,1);
  }catch(e){unavailable('The 3D engine could not start on this device. View the lobby preview instead.');return;}
  // The model is a fictional public lobby; collision boxes come from the same Blender scene.
  var x=model.spawn[0], z=model.spawn[1], yaw=model.spawn[2], pitch=0, eyeHeight=1.68;
  var keys=new Set(), buttons=new Map(), dirty=true, lastTime=0, active=true, frameId=0, pointer=null, contextLost=false;
  var keyMap={w:'forward',s:'back',a:'left',d:'right',arrowup:'forward',arrowdown:'back',arrowleft:'turnleft',arrowright:'turnright',q:'turnleft',e:'turnright'};
  var radius=.31, speed=3.25;
  function blocked(nx,nz){
    var b=model.bounds;
    if(nx-radius<b[0]||nz-radius<b[1]||nx+radius>b[2]||nz+radius>b[3])return true;
    return model.colliders.some(function(c){return nx+radius>c[0]&&nx-radius<c[2]&&nz+radius>c[1]&&nz-radius<c[3]});
  }
  function down(action){if(keys.has(action))return true;for(var value of buttons.values()){if(value===action)return true;}return false;}
  function move(dt){
    var turn=(down('turnright')?1:0)-(down('turnleft')?1:0);
    if(turn){yaw+=turn*dt*1.8;dirty=true;}
    var f=(down('forward')?1:0)-(down('back')?1:0), s=(down('right')?1:0)-(down('left')?1:0);
    if(f||s){
      var len=Math.hypot(f,s);f/=len;s/=len;
      var dx=(Math.sin(yaw)*f+Math.cos(yaw)*s)*speed*dt;
      var dz=(-Math.cos(yaw)*f+Math.sin(yaw)*s)*speed*dt;
      if(!blocked(x+dx,z))x+=dx;
      if(!blocked(x,z+dz))z+=dz;
      dirty=true;
    }
  }
  function cross(a,b){return [a[1]*b[2]-a[2]*b[1],a[2]*b[0]-a[0]*b[2],a[0]*b[1]-a[1]*b[0]];}
  function dot(a,b){return a[0]*b[0]+a[1]*b[1]+a[2]*b[2];}
  function normalize(v){var n=Math.hypot(v[0],v[1],v[2])||1;return v.map(function(a){return a/n;});}
  function view(eye,forward){
    var cameraZ=normalize(forward.map(function(v){return -v;}));
    var cameraX=normalize(cross([0,1,0],cameraZ)), cameraY=cross(cameraZ,cameraX);
    return new Float32Array([
      cameraX[0],cameraY[0],cameraZ[0],0,
      cameraX[1],cameraY[1],cameraZ[1],0,
      cameraX[2],cameraY[2],cameraZ[2],0,
      -dot(cameraX,eye),-dot(cameraY,eye),-dot(cameraZ,eye),1
    ]);
  }
  function perspective(aspect){
    var f=1/Math.tan(Math.PI/5),near=.07,far=65;
    return new Float32Array([f/aspect,0,0,0,0,f,0,0,0,0,(far+near)/(near-far),-1,0,0,(2*far*near)/(near-far),0]);
  }
  function multiply(a,b){
    var c=new Float32Array(16);
    for(var col=0;col<4;col++)for(var row=0;row<4;row++){
      var sum=0;for(var k=0;k<4;k++)sum+=a[k*4+row]*b[col*4+k];c[col*4+row]=sum;
    }return c;
  }
  function resize(){
    var dpr=Math.min(window.devicePixelRatio||1,1.5), w=Math.max(1,Math.round(canvas.clientWidth*dpr)),h=Math.max(1,Math.round(canvas.clientHeight*dpr));
    // Avoid oversized framebuffers on high-density tablets.
    var cap=Math.min(1,1700/Math.max(w,h));w=Math.max(1,Math.round(w*cap));h=Math.max(1,Math.round(h*cap));
    if(canvas.width!==w||canvas.height!==h){canvas.width=w;canvas.height=h;gl.viewport(0,0,w,h);dirty=true;}
  }
  function render(){
    resize();var eye=[x,eyeHeight,z], cp=Math.cos(pitch), forward=[Math.sin(yaw)*cp,Math.sin(pitch),-Math.cos(yaw)*cp];
    gl.uniformMatrix4fv(uniformVP,false,multiply(perspective(canvas.width/canvas.height),view(eye,forward)));
    gl.uniform3fv(uniformEye,eye);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.drawElements(gl.TRIANGLES,count,gl.UNSIGNED_SHORT,0);
    var current=model.zones.find(function(t){var b=t.bounds;return x>=b[0]&&z>=b[1]&&x<=b[2]&&z<=b[3];});
    zoneName.textContent=current?current.name:'Public lobby';
    dirty=false;
  }
  function frame(time){
    if(!active)return;
    var dt=lastTime?Math.min((time-lastTime)/1000,.05):0;lastTime=time;
    move(dt);resize();if(dirty)render();
    frameId=requestAnimationFrame(frame);
  }
  function clearInput(){
    keys.clear();buttons.clear();pointer=null;
    controls.querySelectorAll('.pressed').forEach(function(b){b.classList.remove('pressed');});
  }
  function resetCamera(){
    x=model.spawn[0];z=model.spawn[1];yaw=model.spawn[2];pitch=0;clearInput();dirty=true;
  }
  window.addEventListener('keydown',function(event){
    if(event.altKey||event.ctrlKey||event.metaKey)return;
    var action=keyMap[event.key.toLowerCase()];
    if(action&&(document.activeElement===canvas||document.activeElement===document.body)){
      event.preventDefault();keys.add(action);
    }
  });
  window.addEventListener('keyup',function(event){var action=keyMap[event.key.toLowerCase()];if(action)keys.delete(action);});
  window.addEventListener('blur',clearInput);
  canvas.addEventListener('pointerdown',function(e){
    if(pointer!==null)return;pointer={id:e.pointerId,x:e.clientX,y:e.clientY};
    canvas.focus({preventScroll:true});canvas.setPointerCapture(e.pointerId);
  });
  canvas.addEventListener('pointermove',function(e){
    if(!pointer||pointer.id!==e.pointerId)return;
    yaw+=(e.clientX-pointer.x)*.005;
    pitch=Math.max(-1.1,Math.min(1.1,pitch-(e.clientY-pointer.y)*.0045));
    pointer.x=e.clientX;pointer.y=e.clientY;dirty=true;
  });
  function stopLook(e){if(pointer&&pointer.id===e.pointerId)pointer=null;}
  ['pointerup','pointercancel','lostpointercapture'].forEach(function(type){canvas.addEventListener(type,stopLook);});
  controls.querySelectorAll('[data-move]').forEach(function(button){
    var action=button.dataset.move;
    button.addEventListener('pointerdown',function(e){e.preventDefault();button.setPointerCapture(e.pointerId);buttons.set(e.pointerId,action);button.classList.add('pressed');dirty=true;});
    function release(e){buttons.delete(e.pointerId);button.classList.remove('pressed');}
    ['pointerup','pointercancel','lostpointercapture'].forEach(function(type){button.addEventListener(type,release);});
    button.addEventListener('click',function(e){if(e.detail===0){keys.add(action);move(.15);keys.delete(action);}});
  });
  reset.addEventListener('click',resetCamera);
  if(document.fullscreenEnabled&&stage.requestFullscreen){
    fullscreen.hidden=false;
    fullscreen.addEventListener('click',function(){if(document.fullscreenElement){document.exitFullscreen().catch(function(){});}else{stage.requestFullscreen().catch(function(){});}});
    document.addEventListener('fullscreenchange',function(){fullscreen.textContent=document.fullscreenElement?'Exit fullscreen':'Fullscreen';dirty=true;});
  }
  document.addEventListener('visibilitychange',function(){
    if(contextLost)return;
    if(document.hidden){active=false;cancelAnimationFrame(frameId);clearInput();}
    else{active=true;lastTime=0;dirty=true;frameId=requestAnimationFrame(frame);}
  });
  window.addEventListener('resize',function(){dirty=true;});
  canvas.addEventListener('webglcontextlost',function(event){event.preventDefault();contextLost=true;active=false;cancelAnimationFrame(frameId);clearInput();fullscreen.hidden=true;unavailable('The 3D renderer stopped. Reload this page to restart the tour.');});
  overlay.hidden=true;controls.hidden=false;location.hidden=false;resize();render();frameId=requestAnimationFrame(frame);
})();
