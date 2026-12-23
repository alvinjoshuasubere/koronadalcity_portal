"""Photo-inspired, approximate public lobby model. No people, no actual floor plan.
Run with Blender 4.3: blender -b --python build-city-hall.py
"""
import bpy, math, os, json, random
from pathlib import Path
from mathutils import Vector
from math import sin,cos,pi
random.seed(2026)
OUT=Path(os.environ.get('CITY_HALL_OUTPUT',Path(__file__).parent)).resolve();OUT.mkdir(parents=True,exist_ok=True)
bpy.ops.object.select_all(action='SELECT');bpy.ops.object.delete(use_global=False)
for m in list(bpy.data.materials):bpy.data.materials.remove(m)

def mat(name,rgb,rough=.63,metal=0,emission=0):
    m=bpy.data.materials.new(name);m.diffuse_color=(*rgb,1);m.use_nodes=True
    p=m.node_tree.nodes.get('Principled BSDF');p.inputs['Base Color'].default_value=(*rgb,1);p.inputs['Roughness'].default_value=rough;p.inputs['Metallic'].default_value=metal
    if emission:p.inputs['Emission Color'].default_value=(*rgb,1);p.inputs['Emission Strength'].default_value=emission
    m['emission']=min(1,emission);return m

cream=mat('Cream porcelain',(.80,.76,.69),.32);tan=mat('Warm taupe porcelain',(.48,.36,.27),.35);joint=mat('Tile joints',(.48,.45,.40),.82)
wall=mat('Ivory walls',(.76,.70,.59));ceiling=mat('Warm suspended ceiling',(.72,.68,.60));ceilingjoint=mat('Ceiling grid',(.39,.36,.31))
wood=mat('Warm walnut veneer',(.29,.123,.055),.48);woodlight=mat('Wood slat highlight',(.38,.18,.08),.5);wooddark=mat('Wood slat shadow',(.17,.067,.027))
green=mat('Green living feature wall',(.022,.105,.045),.85)
greens=[mat('Leaf tone %s'%i,c,.8) for i,c in enumerate([(.018,.071,.030),(.025,.12,.045),(.046,.19,.06),(.036,.15,.036),(.056,.23,.085)])]
glass=mat('Cool daylight glass',(.32,.60,.73),.20,.12,.11);upperglass=mat('Tinted interior glass',(.18,.24,.25),.26,.1)
silver=mat('Aluminum and chrome',(.53,.56,.58),.35,.45);dark=mat('Dark steel',(.06,.07,.08),.5,.12)
gold=mat('Gold trim',(.72,.44,.13),.36,.25);navy=mat('Dark navy lettering',(.022,.062,.12))
white=mat('White luminous signage',(.94,.94,.86),.35,0,.68);whiteplain=mat('Ivory arch',(.94,.93,.86),.35)
bulb=mat('Pendant globe',(.93,.87,.70),.25,.15,.35);lightmat=mat('Downlight',(.99,.93,.76),.30,0,.83)
seat=mat('Woven brown seat',(.18,.106,.06),.65);seatpad=mat('Taupe upholstery',(.48,.38,.28),.85)
red=mat('Deep red fabric',(.46,.018,.035),.72);redlight=mat('Red pleats',(.68,.032,.055),.75);redshadow=mat('Red folds',(.30,.012,.023),.74)
treegreen=mat('Evergreen base',(.019,.095,.037));purple=mat('Purple display',(.27,.05,.40));flowercols=[mat('Flower '+str(i),rgb,.6) for i,rgb in enumerate([(.76,.10,.39),(.57,.21,.62),(.38,.18,.62),(.77,.39,.64),(.20,.70,.73),(.90,.87,.74)])]

def box(name,loc,size,m,solid=False):
    bpy.ops.mesh.primitive_cube_add(size=1,location=loc);o=bpy.context.object;o.name=name;o.dimensions=size;o.data.materials.append(m)
    if solid:o['tour_collision']=True
    return o

def cyl(name,loc,r,depth,m,vertices=12,rotation=(0,0,0)):
    bpy.ops.mesh.primitive_cylinder_add(vertices=vertices,radius=r,depth=depth,location=loc,rotation=rotation);o=bpy.context.object;o.name=name;o.data.materials.append(m);return o

def text(name,body,loc,size,m=white,angle=0):
    c=bpy.data.curves.new(name,'FONT');c.body=body;c.align_x='CENTER';c.align_y='CENTER';c.size=size;c.extrude=.006;c.resolution_u=2
    o=bpy.data.objects.new(name,c);bpy.context.collection.objects.link(o);o.location=loc;o.rotation_euler=(pi/2,0,angle);o.data.materials.append(m);return o

def mesh(name,vertices,faces,materials,indices=None,solid=False):
    d=bpy.data.meshes.new(name);d.from_pydata(vertices,[],faces);d.update();o=bpy.data.objects.new(name,d);bpy.context.collection.objects.link(o)
    for m in materials:d.materials.append(m)
    if indices:
        for p,i in zip(d.polygons,indices):p.material_index=i
    if solid:o['tour_collision']=True
    return o

# The supplied photos establish the style only. Dimensions and access are illustrative.
box('Polished lobby floor',(0,0,-.11),(20,24,.22),cream)
# Wide taupe rectangular inlays and cream borders shown in the photos.
for x,y,w,d in [(0,0,7.5,16.2),(-7.55,0,2.6,19.8),(7.55,0,2.6,19.8),(0,-10.1,18.6,.72),(0,9.1,18.6,.74),(-3.7,0,.35,17),(3.7,0,.35,17)]:
    box('Taupe geometric floor inlay',(x,y,.004),(w,d,.009),tan)
for y in (-6.15,-.5,5.5):
    box('Cream geometric cross band',(0,y,.013),(8.1,.62,.009),cream)
for x in [-9+i*1.2 for i in range(16)]:box('Porcelain seam x',(x,0,.023),(.014,23.68,.005),joint)
for y in [-11.4+i*1.2 for i in range(20)]:box('Porcelain seam y',(0,y,.023),(19.7,.014,.005),joint)
box('Ceiling slab',(0,0,5.15),(20,24,.25),ceiling)
for x in [-9.8+i*.82 for i in range(25)]:box('Suspended ceiling grid',(x,0,5.013),(.016,23.9,.025),ceilingjoint)
for y in [-11.8+i*.82 for i in range(30)]:box('Suspended ceiling grid',(0,y,5.013),(19.9,.016,.025),ceilingjoint)
for x in (-6.5,6.5):box('Recessed ceiling beam',(x,0,4.82),(.34,23.7,.32),cream)
for y in (-7.0,7.5):box('Cross ceiling beam',(0,y,4.83),(19.8,.32,.30),cream)
# A self-contained public room: no real entrances, internal routes, or security areas are modeled.
for x in (-9.92,9.92):box('Side wall',(x,0,2.5),(.22,23.9,5),wall)
for y in (-11.92,11.92):box('End wall',(0,y,2.5),(19.9,.22,5),wall)
for x in (-9.73,9.73):box('Side base trim',(x,0,.10),(.13,23.6,.20),wooddark)
# Upper clerestory glass in wall bays.
def side_window(x,y,w=2.65):
    sign=1 if x>0 else -1
    box('High window glass',(x,y,4.02),(.075,w,1.42),glass)
    for yy in (y-w/2,y,y+w/2):box('High window vertical mullion',(x-sign*.065,yy,4.02),(.10,.065,1.47),silver)
    for z in (3.30,3.68,4.73):box('High window horizontal rail',(x-sign*.065,y,z),(.10,w+.09,.065),silver)
for x,ys in [(-9.76,[-10,-6.7,-3.4]),(9.76,[-9.8,-6.4])]:
    for y in ys:side_window(x,y)
for x in (-7.1,-3.5,0,3.5,7.1):
    box('End clerestory glass',(x,-11.74,4.03),(3.25,.075,1.45),glass)
    for xx in (x-1.62,x,x+1.62):box('End-window mullion',(xx,-11.66,4.03),(.075,.1,1.5),silver)
    for z in (3.31,3.68,4.77):box('End-window rail',(x,-11.66,z),(3.34,.1,.075),silver)
# Alternating tall walnut slats and green walls on the photo-inspired feature side.
for i in range(8):
    y=1.2+i*1.25
    material=wood if i%2==0 else green
    box('Alternating wall bay',(-9.69,y,2.55),(.22,1.18,4.65),material)
    if material==wood:
        for j in range(7):box('Walnut vertical slat',(-9.54,y-.54+j*.18,2.55),(.075,.045,4.6),woodlight if j%2==0 else wooddark)
    box('Walnut bay separator',(-9.49,y-.625,2.55),(.15,.075,4.68),wooddark)

# Living green feature wall with physical clusters, so the web model retains its detail.
box('Main green civic feature',(0,11.65,1.76),(8.6,.25,3.19),green)
verts=[];faces=[];mi=[]
for i in range(700):
    x=random.uniform(-4.2,4.2);z=random.uniform(.23,3.3);y=11.49-random.uniform(.015,.055)
    w=random.uniform(.045,.14);h=random.uniform(.045,.14);a=random.uniform(0,2*pi);co=math.cos(a);si=math.sin(a)
    n=len(verts)
    for xx,zz in [(0,h),(-w,0),(0,-h),(w,0)]:verts.append((x+xx*co+zz*si,y,z-xx*si+zz*co))
    faces.append((n,n+1,n+2,n+3));mi.append(random.randrange(len(greens)))
mesh('Leaf clusters on green wall',verts,faces,greens,mi)
for x in (-4.38,-3.82,3.82,4.38):box('Feature wall wood vertical',(x,11.35,1.75),(.12,.19,3.2),woodlight)
# Walnut columns and upper glazed bays seen in the lobby photographs.
for x in (-5.18,5.18):
    box('Walnut column',(x,11.45,2.5),(.95,.75,5),wood,True)
    for j in range(9):box('Column grain strips',(x-.42+j*.105,11.055,2.5),(.024,.035,4.9),woodlight)
for x in [-7.6,-3.8,0,3.8,7.6]:
    box('High rear glazing',(x,11.66,4.12),(3.5,.09,1.38),upperglass)
    for xx in (x-1.72,x-.85,x,x+.85,x+1.72):box('Rear glazing mullion',(xx,11.56,4.12),(.065,.13,1.42),silver)
    for z in (3.43,4.20,4.82):box('Rear glazing rail',(x,11.56,z),(3.52,.13,.06),silver)
for x in (-7.45,7.45):
    box('Decorative glass frontage',(x,11.64,1.54),(3.3,.11,2.77),upperglass)
    for dx in (-1.63,-.55,.55,1.63):box('Frontage aluminum mullion',(x+dx,11.53,1.54),(.075,.13,2.83),silver)
    for z in (.28,1.65,2.92):box('Frontage aluminum rail',(x,11.53,z),(3.35,.13,.065),silver)
    box('Walnut fascia above glazing',(x,11.43,3.18),(3.55,.25,.45),wood)
box('Core values sign',(0,11.35,3.65),(8.9,.17,.59),gold)
text('Core values headline','The 8 Core Values of the City of Koronadal',(0,11.24,3.72),.32,navy)
values=['LOVE OF GOD','LOVE OF COUNTRY','RESPECTFULNESS','INTEGRITY','DISCIPLINE','STEWARDSHIP','COMMITMENT','COMPETITIVENESS']
for i,v in enumerate(values):
    x=-3.92+i*1.12
    box('Core value plaque',(x,11.22,3.34),(1.09,.06,.25),cream)
    text('Core value '+v,v,(x,11.18,3.34),.095,navy)
text('Main illuminated city text','CITY OF KORONADAL',(0,11.37,1.57),.64,white)
# Use the repository's own city seal, sampled into simple colored 3D mosaic geometry.
logo_candidates=[Path(__file__).parent/'Logo.png',OUT/'Logo.png']
logo=next((x for x in logo_candidates if x.is_file()),None)
def logo_mosaic(img,name,center,size,wall_mode):
    vals=list(img.pixels[:]);n=img.size[0];V=[];F=[];I=[];M=[];palette={}
    for iy in range(n):
        for ix in range(n):
            off=(iy*n+ix)*4;rgb=vals[off:off+3];alpha=vals[off+3]
            if alpha<.33:continue
            key=tuple(max(0,min(5,round(c*5))) for c in rgb)
            if key not in palette:palette[key]=len(M);M.append(mat(name+' color '+str(key),tuple(k/5 for k in key),.60))
            u=(ix/n-.5)*size;v=(iy/n-.5)*size;step=size/n
            a=len(V);cx,cy,cz=center
            if wall_mode:V.extend([(cx+u,cy,cz+v),(cx+u+step,cy,cz+v),(cx+u+step,cy,cz+v+step),(cx+u,cy,cz+v+step)])
            else:V.extend([(cx+u,cy+v,cz),(cx+u+step,cy+v,cz),(cx+u+step,cy+v+step,cz),(cx+u,cy+v+step,cz)])
            F.append((a,a+1,a+2,a+3));I.append(palette[key])
    mesh(name,V,F,M,I)
if logo:
    im=bpy.data.images.load(str(logo));im.scale(40,40)
    box('White seal floor panel',(1.75,0.7,.031),(2.55,2.55,.012),whiteplain)
    logo_mosaic(im,'Floor city seal mosaic',(1.75,.7,.043),2.32,False)
    logo_mosaic(im,'Wall city seal mosaic',(0,11.33,2.50),.58,True)
    bpy.data.images.remove(im)
# Gallery without personal likenesses: framed abstract exhibition panels; no people.
text('Gallery title','MAYORS OF KORONADAL',(9.68,4.1,3.28),.32,navy,angle=-pi/2)
for i in range(8):
    y=-.55+i*1.17
    box('Gallery frame',(9.72,y,2.3),(.14,.85,1.10),wooddark)
    box('Gallery mat',(9.62,y,2.3),(.06,.73,.97),cream)
    box('Gallery archival panel',(9.58,y,2.3),(.03,.58,.75),tan)
    for z,w in [(2.47,.39),(2.30,.33),(2.13,.4)]:box('Archival display line',(9.55,y,z),(.02,w,.032),woodlight)
    box('Gallery caption plate',(9.58,y,1.62),(.04,.80,.15),silver)

# Brown waiting benches along each wall, no human models.
for x,ys in [(-8.63,[-7.4,5.8,8.2]),(8.63,[-4.2,-1.0,2.1,5.25,8.2])]:
    side=1 if x>0 else -1
    for y in ys:
        w=2.08
        box('Waiting bench base',(x,y,.34),(.72,w,.24),seat,True)
        box('Waiting cushion',(x-side*.06,y,.53),(.80,w,.15),seatpad,True)
        box('Waiting backrest',(x+side*.37,y,.83),(.15,w,.67),seat,True)
        for yy in (y-w/2,y+w/2):box('Waiting bench arm',(x,yy,.76),(.88,.09,.11),seat)
        for j in range(12):box('Woven back detail',(x+side*.27,y-.98+j*.16,.84),(.045,.035,.54),woodlight)
# Greenery planters as in the foyer.
for x,y in [(-7.8,10.1),(7.8,10.1),(-7.7,-9.8),(7.7,-9.8)]:
    box('Square lobby planter',(x,y,.43),(.65,.65,.86),wood,True)
    for j in range(6):
        a=j*2*pi/6;bpy.ops.mesh.primitive_ico_sphere_add(subdivisions=1,radius=1,location=(x+.26*cos(a),y+.26*sin(a),1.03+.08*(j%2)))
        o=bpy.context.object;o.name='Planter foliage';o.scale=(.22,.22,.39);o.data.materials.append(greens[j%len(greens)])

# Festive floral centerpiece inspired by the supplied December lobby photographs.
tx,ty=-3.35,-1.9
cyl('Decorative tree platform',(tx,ty,.14),1.6,.28,blue if (blue:=mat('Turquoise display base',(.05,.43,.55))) else navy,vertices=24)['tour_collision']=True
bpy.ops.mesh.primitive_cone_add(vertices=36,radius1=1.42,radius2=.10,depth=3.80,location=(tx,ty,2.18))
o=bpy.context.object;o.name='Festive conical tree';o.data.materials.append(treegreen);o['tour_collision']=True
# Patterned blossoms with colored petals as tangible geometry, not photo billboards.
V=[];F=[];I=[]
for i in range(112):
    h=.34+3.45*(i/112);a=i*2.399963;radius=1.42*(1-(h-.34)/3.85)+.09
    center=Vector((tx+radius*cos(a),ty+radius*sin(a),h+.20*sin(i*.7)))
    radial=Vector((cos(a),sin(a),.28)).normalized();side=Vector((-sin(a),cos(a),0)).normalized();up=radial.cross(side).normalized()
    size=random.uniform(.14,.245);material=i%len(flowercols)
    for p in range(5):
        theta=p*2*pi/5;dir=side*cos(theta)+up*sin(theta);across=-side*sin(theta)+up*cos(theta)
        n=len(V)
        for vec in [Vector((0,0,0)),dir*size*.57+across*size*.43,dir*size+radial*.05,dir*size*.57-across*size*.43,dir*size*.51+radial*.10]:
            V.append(tuple(center+vec+radial*.04))
        F.extend([(n,n+1,n+4),(n+1,n+2,n+4),(n+2,n+3,n+4),(n+3,n,n+4)]);I.extend([material]*4)
mesh('Pink lilac teal and cream flowers',V,F,flowercols,I)
# Gold star (stylized).
V=[(tx,ty-.04,4.24)];F=[]
for i in range(10):
    a=pi/2+i*pi/5;r=.26 if i%2==0 else .115;V.append((tx+r*cos(a),ty-.04,4.24+r*sin(a)))
for i in range(10):F.append((0,i+1,(i+1)%10+1))
mesh('Top star',V,F,[gold])
# Layered white circular arch facing the public floor.
def arch(r,thick,y):
    V=[];F=[];nz=38
    for i in range(nz+1):
        a=pi*i/nz
        for dr,dy in [(-thick/2,-.055),(thick/2,-.055),(thick/2,.055),(-thick/2,.055)]:
            V.append((tx+(r+dr)*cos(a),y+dy,.42+(r+dr)*sin(a)))
    for i in range(nz):
        for j in range(4):F.append((i*4+j,i*4+(j+1)%4,(i+1)*4+(j+1)%4,(i+1)*4+j))
    F.extend([(0,3,2,1),(nz*4,nz*4+1,nz*4+2,nz*4+3)])
    mesh('Layered white festive arch',V,F,[whiteplain])
for r in (2.03,2.13,2.23):arch(r,.085,ty-1.18)
for x in (tx-2.13,tx+2.13):box('Arch base',(x,ty-1.18,.18),(.35,.38,.36),whiteplain,True)
# Wavy red pleated wrapping around the rear of the centerpiece, as in the photos.
V=[];F=[];I=[]
for i in range(65):
    a=pi*i/64;r=1.64+.04*sin(i*2.1);h=1.06+.18*sin(a*3)
    V.extend([(tx+r*cos(a),ty+r*sin(a),.23),(tx+r*cos(a),ty+r*sin(a),h)])
    if i:F.append((2*i-2,2*i-1,2*i+1,2*i));I.append(i%3)
mesh('Red pleated festive backdrop',V,F,[red,redlight,redshadow],I)
for x,y in [(tx-1.75,ty+.65),(tx+1.9,ty+.75)]:
    bpy.ops.mesh.primitive_cone_add(vertices=16,radius1=.36,radius2=.055,depth=1.65,location=(x,y,.83));o=bpy.context.object;o.name='Purple decorative cone';o.data.materials.append(purple);o['tour_collision']=True

# Ceiling downlights and clusters of suspended ornamental glass-like globes.
for x in (-7.1,-3.5,0,3.5,7.1):
    for y in (-8.5,-4.25,0,4.25,8.5):
        cyl('Round recessed light',(x,y,4.975),.10,.035,lightmat,vertices=14)
for x in (-4.8,0,4.8):
    for y in (-5.7,.5,6.3):
        cyl('Pendant chrome ceiling plate',(x,y,4.99),.29,.045,silver,vertices=16)
        for j in range(5):
            a=j*2*pi/5;xx=x+.19*cos(a);yy=y+.19*sin(a);length=.47+.12*(j%3)
            cyl('Pendant suspension wire',(xx,yy,4.98-length/2),.009,length,silver,vertices=6)
            bpy.ops.mesh.primitive_uv_sphere_add(segments=8,ring_count=5,radius=.10,location=(xx,yy,4.95-length));o=bpy.context.object;o.name='Pendant globe';o.data.materials.append(bulb)
scene=bpy.context.scene
scene.render.engine='CYCLES';scene.cycles.samples=52;scene.cycles.use_denoising=False
scene.world.color=(.065,.065,.065)
scene.view_settings.view_transform='AgX';scene.view_settings.look='AgX - Medium High Contrast';scene.view_settings.exposure=.15
for x in (-6.8,0,6.8):
    for y in (-8,0,8):
        bpy.ops.object.light_add(type='AREA',location=(x,y,4.65));o=bpy.context.object;o.name='Soft ceiling lighting';o.data.energy=185;o.data.shape='RECTANGLE';o.data.size=3;o.data.size_y=2.4
for loc,target in [((-9.3,-6,4.05),(0,-1,1.0)),((9.3,-7,4.05),(0,0,1.0)),((0,-11.4,4.15),(0,3,1.0))]:
    bpy.ops.object.light_add(type='AREA',location=loc);o=bpy.context.object;o.name='Soft clerestory daylight';o.data.energy=210;o.data.shape='RECTANGLE';o.data.size=4;o.data.size_y=1.1;o.rotation_euler=(Vector(target)-o.location).to_track_quat('-Z','Y').to_euler()
bpy.ops.object.camera_add(location=(2.2,-9.8,1.78));cam=bpy.context.object;cam.name='Photo-inspired lobby preview';cam.rotation_euler=(Vector((.2,6.3,2.25))-cam.location).to_track_quat('-Z','Y').to_euler();cam.data.lens=21;scene.camera=cam
scene.render.resolution_x=960;scene.render.resolution_y=540;scene.render.resolution_percentage=100;scene.render.image_settings.file_format='JPEG';scene.render.image_settings.quality=88
# Collision area is deliberately illustrative; the tour remains in one public room.
scene['tour_bounds']=json.dumps([-9.45,-11.40,9.45,11.40])
scene['tour_spawn']=json.dumps([2.2,9.8,-.12])
scene['tour_zones']=json.dumps([{'name':'Civic feature wall','bounds':[-4.8,-11.3,4.8,-8.5]},{'name':'Festive centerpiece','bounds':[-6,-.5,-1,5]},{'name':'Public waiting area','bounds':[-9.4,-9,-7.2,9]},{'name':'Gallery and waiting area','bounds':[7.2,-9,9.4,9]}])
scene.render.filepath='//city-hall-tour-preview.jpg'
bpy.ops.wm.save_as_mainfile(filepath=str(OUT/'city-hall-interior.blend'),compress=True)
os.environ['CITY_HALL_OUTPUT']=str(OUT)
exec(compile((Path(__file__).parent/'export-city-hall.py').read_text(),'export-city-hall.py','exec'))
if not os.environ.get('CITY_HALL_SKIP_RENDER'):bpy.ops.render.render(write_still=True)
