"""Export the current editable Blender concept scene for the native WebGL tour.
Run: blender -b city-hall-interior.blend --python export-city-hall.py
Set CITY_HALL_OUTPUT to change the output folder. Mark solid meshes with the
Boolean custom property tour_collision to include them in player collisions.
"""
import bpy, json, base64, struct, os
from pathlib import Path
from mathutils import Vector
OUT=Path(os.environ.get('CITY_HALL_OUTPUT',Path(bpy.data.filepath).parent or '.')).resolve();OUT.mkdir(parents=True,exist_ok=True)
scene=bpy.context.scene;dg=bpy.context.evaluated_depsgraph_get()
verts=[];indices=[];lookup={};colliders=[]
for obj in list(scene.objects):
    if obj.type not in ('MESH','FONT'):continue
    ev=obj.evaluated_get(dg);mesh=ev.to_mesh();mesh.calc_loop_triangles();mw=ev.matrix_world;normal_m=mw.to_3x3().inverted_safe().transposed()
    if obj.get('tour_collision',False):
        corners=[mw@Vector(co) for co in ev.bound_box]
        colliders.append([round(min(v.x for v in corners),3),round(min(-v.y for v in corners),3),round(max(v.x for v in corners),3),round(max(-v.y for v in corners),3)])
    for tri in mesh.loop_triangles:
        poly=mesh.polygons[tri.polygon_index];mi=poly.material_index
        material=mesh.materials[mi] if mi<len(mesh.materials) else None
        rgb=list(material.diffuse_color[:3]) if material else [.7,.7,.7];em=float(material.get('emission',0)) if material else 0
        n=(normal_m@poly.normal).normalized();nn=(n.x,n.z,-n.y)
        for i in tri.vertices:
            p=mw@mesh.vertices[i].co;key=tuple(round(v,4) for v in (p.x,p.z,-p.y,*nn,*rgb,em))
            if key not in lookup:lookup[key]=len(verts)//10;verts.extend(key)
            indices.append(lookup[key])
    ev.to_mesh_clear()
if len(verts)//10>=65535:raise RuntimeError('Simplify the model to remain below 65,535 indexed vertices for WebGL 1.')
vbuf=b''.join(struct.pack('<hhhbbbBBBBx', *(round(v*1000) for v in verts[i:i+3]), *(max(-127,min(127,round(v*127))) for v in verts[i+3:i+6]), *(max(0,min(255,round(v*255))) for v in verts[i+6:i+10])) for i in range(0,len(verts),10))
ibuf=struct.pack('<%sH'%len(indices),*indices)
model={'format':2,'stride':14,'vertexCount':len(verts)//10,'indexCount':len(indices),'vertices':base64.b64encode(vbuf).decode(),'indices':base64.b64encode(ibuf).decode(),'bounds':json.loads(scene.get('tour_bounds','[-8.55,-10.55,8.55,10.55]')),'colliders':colliders,'spawn':json.loads(scene.get('tour_spawn','[0,8.5,0]')),'zones':json.loads(scene.get('tour_zones','[]'))}
(OUT/'city-hall-interior-data.js').write_text('/* Generated from the editable Blender scene. Concept lobby. */\nwindow.cityHallInterior = '+json.dumps(model,separators=(',',':'))+';\n')
print('EXPORTED',model['vertexCount'],model['indexCount'],'vertices/indices; colliders:',len(colliders),flush=True)
