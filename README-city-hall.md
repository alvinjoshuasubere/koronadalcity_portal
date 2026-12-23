# Virtual Koronadal City Hall

This is an original **concept public lobby**, not a surveyed or verified floor plan of the actual building. The portal links to `city-hall-tour.html` and does not load its model until the visitor opens the tour.

## Controls

- W/A/S/D: move. Arrow up/down: forward/backward. Arrow left/right: turn.
- Drag the canvas: look around. Touch buttons: hold to move or turn.
- Reset view returns to the entrance. Fullscreen is available on supporting browsers.

## Blender assets

`city-hall-interior.blend` is the editable Blender 4.3 scene. The browser uses the compact geometry generated from it, not Blender itself. It runs on a native WebGL 1 renderer with no external dependencies. The preview JPEG is rendered from the same scene. The compressed mesh has indexed triangles with quantized positions, normals, and material colors, and collision bounds from objects with the custom Boolean property `tour_collision`.

To modify the tour, edit the .blend file in Blender, save it, and export its updated geometry:

```bash
blender -b city-hall-interior.blend --python export-city-hall.py
```

The exporter writes `city-hall-interior-data.js` next to the .blend file. Re-render the saved camera in Blender to refresh `city-hall-tour-preview.jpg`. Maintain the conceptual scene's collision tags and `tour_bounds`, `tour_spawn`, and `tour_zones` scene properties as needed. `build-city-hall.py` can regenerate the original lobby from scratch (not required for editing the model). Serve the root files through the portal's existing web server.
