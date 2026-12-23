import bpy, math, os, json, struct, base64, array
from mathutils import Vector
from pathlib import Path

# Original conceptual public lobby, not a survey or floor plan of the real building.
OUT=Path(os.environ.get('CITY_HALL_OUTPUT', Path(__file__).parent)).resolve(); OUT.mkdir(parents=True,exist_ok=True)
bpy.ops.object.select_all(action='SELECT'); bpy.ops.object.delete(use_global=False)
for m in list(bpy.data.materials): bpy.data.materials.remove(m)

def mat(name, rgb, rough=.7, metal=0, emission=0):
    m=bpy.data.materials.new(name);m.diffuse_color=(*rgb,1);m.use_nodes=True
    p=m.node_tree.nodes.get('Principled BSDF');p.inputs['Base Color'].default_value=(*rgb,1);p.inputs['Roughness'].default_value=rough;p.inputs['Metallic'].default_value=metal
    if emission: p.inputs['Emission Color'].default_value=(*rgb,1);p.inputs['Emission Strength'].default_value=emission
    m['emission']=min(1,emission);return m
wall=mat('Warm limestone',(.73,.70,.61)); ceiling=mat('Ivory acoustic ceiling',(.91,.90,.85)); tile=mat('Polished stone',(.68,.71,.72),.4); grout=mat('Tile joints',(.37,.43,.48)); navy=mat('Government navy',(.025,.075,.15),.48); blue=mat('Blue fabric',(.055,.18,.35)); wood=mat('Warm oak',(.46,.26,.12),.45); gold=mat('Brass accent',(.76,.50,.17),.32,.3); white=mat('White stone',(.92,.92,.85),.35); glass=mat('Blue glass',(.23,.48,.65),.22,.12); frame=mat('Window frame',(.18,.24,.29),.42,.25); plant=mat('Leaf green',(.085,.29,.11)); pot=mat('Planter ceramic',(.83,.82,.76)); lightmat=mat('Ceiling lights',(.95,.94,.82),.35,0,.7); black=mat('Monitor',(.025,.035,.049),.35); rug=mat('Muted blue runner',(.13,.25,.39)); lettering=mat('Sign lettering',(.94,.94,.88),.55,0,.08); cream=mat('Cream seat',(.70,.66,.57)); dark=mat('Recessed trim',(.10,.13,.17));
colliders=[]

def box(name, loc, size, material, solid=False):
    bpy.ops.mesh.primitive_cube_add(size=1,location=loc);o=bpy.context.object;o.name=name;o.dimensions=size;o.data.materials.append(material)
    if solid: o['tour_collision']=True
    return o

def cyl(name,loc,r,depth,material,vertices=12):
    bpy.ops.mesh.primitive_cylinder_add(vertices=vertices,radius=r,depth=depth,location=loc);o=bpy.context.object;o.name=name;o.data.materials.append(material);return o

def text(name, body, loc, size, material=lettering, angle=0):
    c=bpy.data.curves.new(name,'FONT');c.body=body;c.align_x='CENTER';c.align_y='CENTER';c.size=size;c.extrude=.004;c.resolution_u=2
    o=bpy.data.objects.new(name,c);bpy.context.collection.objects.link(o);o.location=loc;o.rotation_euler=(math.pi/2,0,angle);o.data.materials.append(material);return o

# Public lobby: bounded space, generous paths, reception, service kiosks and waiting seats.
box('Main floor',(0,0,-.11),(18,22,.22),tile)
for x in range(-8,9,2): box('Floor joint X',(x,0,.001),(.018,21.8,.008),grout)
for y in range(-10,11,2): box('Floor joint Y',(0,y,.002),(17.8,.018,.008),grout)
box('Central blue inset',(0,-3,.013),(3.2,11,.018),rug)
box('Ceiling',(0,0,4.85),(18,22,.22),ceiling)
# Broad public hall with a decorative back feature and glass windows/doors, entirely conceptual.
box('North wall',(0,10.9,2.4),(18,.22,4.8),wall)
box('South wall',(0,-10.9,2.4),(18,.22,4.8),wall)
for side in (-1,1):
    x=side*8.9;box('Side wall',(x,0,2.4),(.22,21.8,4.8),wall)
    box('Continuous side skirting',(x-side*.14,0,.12),(.11,21.6,.24),navy)
    for y in (-7,-3,1,5):
        box('Window',(x-side*.15,y,2.5),(.09,2.7,2.25),glass)
        for yy in (y-1.36,y+1.36): box('Window mullion',(x-side*.22,yy,2.5),(.13,.09,2.4),frame)
        for zz in (1.35,2.5,3.65): box('Window rail',(x-side*.22,y,zz),(.13,2.8,.09),frame)
# Entrance glazing and prominent central wall.
for x in [-3.6,-1.8,0,1.8,3.6]: box('Entrance glazing',(x,-10.72,2.1),(1.65,.08,3.6),glass)
for x in [-4.5,-2.7,-.9,.9,2.7,4.5]: box('Door mullion',(x,-10.63,2.1),(.11,.15,3.8),frame)
box('Reception backdrop',(0,10.67,2.65),(8.4,.18,3.7),navy)
box('Gold wall trim',(0,10.54,4.11),(8.5,.12,.075),gold)
text('City title','CITY OF KORONADAL',(0,10.48,3.5),.53)
text('Lobby title','PUBLIC SERVICE LOBBY',(0,10.46,2.83),.36)
text('Information label','INFORMATION',(0,10.46,2.10),.28)
# Columns and ceiling ribs, wide public circulation between them.
for x in (-5.4,5.4):
    for y in (-5.7,3.4):
        box('Square stone column',(x,y,2.4),(.5,.5,4.8),white,True)
        box('Column plinth',(x,y,.15),(.66,.66,.3),navy,True)
        box('Column cap',(x,y,4.6),(.72,.72,.25),white)
for y in (-7,-3,1,5,9):
    box('Ceiling beam',(0,y,4.52),(17.6,.27,.37),white)
    for x in (-5.7,0,5.7): box('Luminaire',(x,y-.8,4.68),(2.5,.65,.07),lightmat)
# Front service desk and seating detail.
box('Information desk body',(0,7.3,.57),(5.5,1.15,1.14),navy,True)
box('Information desk oak top',(0,7.25,1.18),(5.7,1.3,.12),wood,True)
box('Information desk gold trim',(0,6.66,.9),(5.35,.07,.09),gold)
text('Information desk sign','INFORMATION',(0,6.58,.58),.40)
for x in (-1.55,1.55):
    box('Monitor base',(x,7.25,1.29),(.48,.36,.08),black)
    box('Monitor stand',(x,7.25,1.42),(.08,.12,.24),black)
    box('Monitor screen',(x,7.27,1.65),(.62,.09,.38),black)
    box('Monitor glass',(x,7.20,1.65),(.54,.04,.30),glass)
# Public service counter bank left and assistance counter right.
for side,label in [(-1,'CITIZEN SERVICES'),(1,'PUBLIC ASSISTANCE')]:
    x=side*6.65
    box(label+' desk',(x,5.2,.54),(2.35,2.3,1.08),navy,True)
    box(label+' countertop',(x,5.2,1.11),(2.48,2.42,.12),wood,True)
    box(label+' sign',(x,6.55,2.08),(2.65,.17,.62),navy)
    text(label+' lettering',label,(x,6.44,2.08),.22)
    box('Screen',(x,5.35,1.45),(.55,.09,.38),black)
    box('Screen glass',(x,5.28,1.45),(.47,.03,.3),glass)
# Comfortable rows of benches in two public waiting bays.
for side in (-1,1):
    for y in (-4.1,-1.7):
        x=side*6.65
        box('Waiting bench seat',(x,y,.52),(2.65,.64,.14),blue,True)
        box('Waiting bench back',(x,y+.32,.91),(2.65,.14,.68),blue,True)
        for dx in (-1.10,1.10): box('Bench leg',(x+dx,y,.25),(.13,.52,.48),frame)
        for dx in (-.44,.44): box('Seat divider',(x+dx,y,.78),(.07,.59,.06),frame)
# Plant displays, tactile decorative elements, and civic signage.
for x,y in [(-7.65,8.8),(7.65,8.8),(-7.8,-8.5),(7.8,-8.5)]:
    cyl('Planter',(x,y,.35),.36,.7,pot)['tour_collision']=True
    cyl('Plant trunk',(x,y,.83),.045,.7,wood,8)
    for i in range(5):
        a=i*math.tau/5
        bpy.ops.mesh.primitive_uv_sphere_add(segments=8,ring_count=4,radius=1,location=(x+.26*math.cos(a),y+.26*math.sin(a),1.13+.09*(i%2)))
        o=bpy.context.object;o.name='Stylized foliage';o.scale=(.24,.16,.40);o.rotation_euler[2]=a;o.data.materials.append(plant)
for x in (-6.7,6.7):
    box('Waiting area sign',(x,1.5,2.57),(2.7,.18,.5),navy)
    text('Waiting sign','WAITING AREA',(x,1.39,2.57),.27)
# A photograph-like architectural preview, rendered from the same editable Blender scene.
scene=bpy.context.scene
scene.render.engine='CYCLES';scene.cycles.samples=48;scene.cycles.use_denoising=False
scene.world.color=(.045,.045,.045)
scene.view_settings.view_transform='AgX';scene.view_settings.look='AgX - Medium High Contrast';scene.view_settings.exposure=-.4
for x in (-5.5,0,5.5):
    for y in (-7,0,7):
        bpy.ops.object.light_add(type='AREA',location=(x,y,4.5));o=bpy.context.object;o.name='Soft ceiling area';o.data.energy=150;o.data.shape='RECTANGLE';o.data.size=3.4;o.data.size_y=1.6
bpy.ops.object.camera_add(location=(0,-8.6,1.72));cam=bpy.context.object;cam.name='Entrance tour preview';cam.rotation_euler=(Vector((0,5,1.65))-cam.location).to_track_quat('-Z','Y').to_euler();cam.data.lens=21;scene.camera=cam
scene.render.resolution_x=960;scene.render.resolution_y=540;scene.render.resolution_percentage=100;scene.render.image_settings.file_format='JPEG';scene.render.image_settings.quality=86;scene.render.filepath=str(OUT/'city-hall-tour-preview.jpg')
scene['tour_bounds']=json.dumps([-8.55,-10.55,8.55,10.55])
scene['tour_spawn']=json.dumps([0,8.5,0])
scene['tour_zones']=json.dumps([{'name':'Information desk','bounds':[-3.6,-8.5,3.6,-4.1]},{'name':'Citizen services area','bounds':[-8.5,-7.4,-4.8,-2.6]},{'name':'Public assistance area','bounds':[4.8,-7.4,8.5,-2.6]},{'name':'Public waiting area','bounds':[-8.6,0.2,-4.6,6.4]},{'name':'Public waiting area','bounds':[4.6,.2,8.6,6.4]}])
scene.render.filepath='//city-hall-tour-preview.jpg'
bpy.ops.wm.save_as_mainfile(filepath=str(OUT/'city-hall-interior.blend'),compress=True)
os.environ['CITY_HALL_OUTPUT']=str(OUT)
exec(compile((Path(__file__).parent/'export-city-hall.py').read_text(),'export-city-hall.py','exec'))
if not os.environ.get('CITY_HALL_SKIP_RENDER'): bpy.ops.render.render(write_still=True)
