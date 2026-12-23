/* Live WebGL thumbnail using the existing Blender lobby geometry. */
(function(){
'use strict';
var stage=document.querySelector('[data-tour-preview]');
if(!stage)return;
var viewport=stage.querySelector('.civic-tour-viewport'), controls=stage.querySelector('.civic-tour-controls');
if(!viewport||!controls)return;
var canvas=document.createElement('canvas');
canvas.style.cssText='position:absolute;inset:0;width:100%;height:100%;display:block;touch-action:none;cursor:grab';
canvas.tabIndex=0;
canvas.setAttribute('aria-label','Interactive 3D lobby. Drag to look around, use arrow keys to tilt, plus or minus to zoom, Home to reset.');
var poster=viewport.querySelector('img');
function fallback(){canvas.remove();controls.hidden=true;if(poster)poster.style.visibility='';}
function start(){
var model=window.cityHallInterior;
if(!model||model.format!==2)return;
var gl=canvas.getContext('webgl',{alpha:false,antialias:true,powerPreference:'low-power'});
if(!gl)return;
  var vertexSource=[
    'attribute vec3 aPosition;','attribute vec3 aNormal;','attribute vec4 aColor;',
    'uniform mat4 uViewProjection;','uniform mat4 uModel;','varying vec3 vNormal;','varying vec4 vColor;','varying vec3 vWorld;',
    'void main(){vWorld=(uModel*vec4(aPosition*.001,1.0)).xyz; vNormal=(uModel*vec4(aNormal,0.0)).xyz; vColor=aColor; gl_Position=uViewProjection*vec4(vWorld,1.0);}'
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
  var program, uniformVP, uniformEye, uniformModel, count=model.indexCount, vertexBuffer, indexBuffer, avatar;
  function bindGeometry(vb,ib){
    gl.bindBuffer(gl.ARRAY_BUFFER,vb);
    [['aPosition',3,gl.SHORT,false,0],['aNormal',3,gl.BYTE,true,6],['aColor',4,gl.UNSIGNED_BYTE,true,9]].forEach(function(a){
      var loc=gl.getAttribLocation(program,a[0]);if(loc<0)throw Error('Missing attribute');
      gl.enableVertexAttribArray(loc);gl.vertexAttribPointer(loc,a[1],a[2],a[3],14,a[4]);
    });
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,ib);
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

try{
var vs=shader(gl.VERTEX_SHADER,vertexSource),fs=shader(gl.FRAGMENT_SHADER,fragmentSource);
program=gl.createProgram();gl.attachShader(program,vs);gl.attachShader(program,fs);gl.linkProgram(program);
gl.deleteShader(vs);gl.deleteShader(fs);
if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw Error('Link failed');
gl.useProgram(program);
var vertices=bytes(model.vertices),indices=bytes(model.indices);
if(vertices.length!==model.vertexCount*14||indices.length!==count*2||model.vertexCount>65535)throw Error('Invalid geometry');
vertexBuffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,vertexBuffer);gl.bufferData(gl.ARRAY_BUFFER,vertices,gl.STATIC_DRAW);
indexBuffer=gl.createBuffer();gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER,indexBuffer);gl.bufferData(gl.ELEMENT_ARRAY_BUFFER,indices,gl.STATIC_DRAW);
uniformVP=gl.getUniformLocation(program,'uViewProjection');uniformEye=gl.getUniformLocation(program,'uEye');uniformModel=gl.getUniformLocation(program,'uModel');
bindGeometry(vertexBuffer,indexBuffer);gl.enable(gl.DEPTH_TEST);gl.clearColor(.78,.87,.96,1);
viewport.appendChild(canvas);
var yaw=-.124,pitch=.029,zoom=1,drag=null,frame=0,lost=false;
var eye=[2.2,1.78,9.8],identity=new Float32Array([1,0,0,0,0,1,0,0,0,0,1,0,0,0,0,1]);
function clamp(v,a,b){return Math.max(a,Math.min(b,v));}
function draw(){
frame=0;if(lost)return;
var w=Math.max(1,Math.round(canvas.clientWidth*Math.min(devicePixelRatio||1,1.5))),h=Math.max(1,Math.round(canvas.clientHeight*Math.min(devicePixelRatio||1,1.5)));
var cap=Math.min(1,1200/Math.max(w,h));w=Math.max(1,Math.round(w*cap));h=Math.max(1,Math.round(h*cap));
if(canvas.width!==w||canvas.height!==h){canvas.width=w;canvas.height=h;}
gl.viewport(0,0,w,h);
var cp=Math.cos(pitch),forward=[Math.sin(yaw)*cp,Math.sin(pitch),-Math.cos(yaw)*cp];
var projection=perspective(w/h);projection[0]*=zoom;projection[5]*=zoom;
gl.uniformMatrix4fv(uniformVP,false,multiply(projection,view(eye,forward)));
gl.uniform3fv(uniformEye,eye);gl.uniformMatrix4fv(uniformModel,false,identity);
gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);gl.drawElements(gl.TRIANGLES,count,gl.UNSIGNED_SHORT,0);
}
function schedule(){if(!frame&&!lost)frame=requestAnimationFrame(draw);}
function reset(){yaw=-.124;pitch=.029;zoom=1;schedule();}
function action(a){if(a==='left')yaw-=.15;else if(a==='right')yaw+=.15;else if(a==='in')zoom=clamp(zoom*1.15,.75,2.5);else if(a==='out')zoom=clamp(zoom/1.15,.75,2.5);else if(a==='reset')reset();schedule();}
canvas.addEventListener('pointerdown',function(e){if(drag||e.button!==0)return;drag={id:e.pointerId,x:e.clientX,y:e.clientY};canvas.setPointerCapture(e.pointerId);canvas.focus({preventScroll:true});canvas.style.cursor='grabbing';});
canvas.addEventListener('pointermove',function(e){if(!drag||drag.id!==e.pointerId)return;yaw-=(e.clientX-drag.x)*.008;pitch=clamp(pitch+(e.clientY-drag.y)*.006,-1.1,1.1);drag.x=e.clientX;drag.y=e.clientY;schedule();});
['pointerup','pointercancel','lostpointercapture'].forEach(function(type){canvas.addEventListener(type,function(e){if(drag&&drag.id===e.pointerId){drag=null;canvas.style.cursor='grab';}});});
canvas.addEventListener('wheel',function(e){if(document.activeElement!==canvas&&!e.ctrlKey)return;e.preventDefault();action(e.deltaY<0?'in':'out');},{passive:false});
canvas.addEventListener('keydown',function(e){var a={'ArrowLeft':'left','ArrowRight':'right','+':'in','=':'in','-':'out','Home':'reset','Escape':'reset'}[e.key];if(a)action(a);else if(e.key==='ArrowUp'||e.key==='ArrowDown'){pitch=clamp(pitch+(e.key==='ArrowUp'?.12:-.12),-1.1,1.1);schedule();}else return;e.preventDefault();});
var buttons=controls.querySelector('.civic-tour-control-buttons');
[['out','−','Zoom out'],['in','+','Zoom in']].forEach(function(a){var b=document.createElement('button');b.type='button';b.dataset.tourAction=a[0];b.textContent=a[1];b.setAttribute('aria-label',a[2]);buttons.appendChild(b);});
controls.querySelectorAll('[data-tour-action]').forEach(function(b){b.addEventListener('click',function(){action(b.dataset.tourAction);});});
var hint=controls.querySelector('.civic-tour-hint');if(hint)hint.textContent='Drag to look';
canvas.addEventListener('webglcontextlost',function(e){e.preventDefault();lost=true;cancelAnimationFrame(frame);fallback();});
if(window.ResizeObserver)new ResizeObserver(schedule).observe(viewport);else window.addEventListener('resize',schedule);
draw();if(poster)poster.style.visibility='hidden';controls.hidden=false;
}catch(e){fallback();}
}
function load(){if(window.cityHallInterior){start();return;}var script=document.createElement('script');script.src='city-hall-interior-data.js?v=4';script.onload=start;script.onerror=fallback;document.head.appendChild(script);}
if('IntersectionObserver' in window){var observer=new IntersectionObserver(function(entries){if(entries.some(function(e){return e.isIntersecting;})){observer.disconnect();load();}},{rootMargin:'150px'});observer.observe(stage);}else load();
})();
