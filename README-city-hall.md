# Virtual Koronadal City Hall

This is a **photo-inspired public lobby**, based on five reference views of Koronadal City Hall, including the cream and tan floor, feature wall, wood and greenery, ceiling lights, waiting seats and seasonal floral centerpiece. The scene contains no people, and it is not a surveyed or verified floor plan of the actual building. The portal links to `city-hall-tour` and does not load its model until the visitor opens the tour.

## Controls

- W/A/S/D: move. Arrow up/down: forward/backward. Arrow left/right: turn.
- Drag the canvas: look around. Touch buttons: hold to move or turn.
- Start in the fictional entrance foyer. Walk through the blue entrance portal. The green exit portal leads to the same fictional foyer, where the return-to-portal link appears. Back to entrance resets the view. The door placement and foyer are illustrative, not real building access information. Fullscreen is available on supporting browsers. The player has a stylized humanoid avatar with animated limbs and a following camera; the first-person toggle hides the player. The second, third, and fourth floor options show Future enhancement notices; those floors are not modeled yet. The floor selector returns the visitor to the ground floor. The clean Apache route is /city-hall-tour; the former .html address redirects to it.

## Blender assets

`city-hall-interior.blend` is the editable Blender 4.3 scene. The browser uses the compact geometry generated from it, not Blender itself. It runs on a native WebGL 1 renderer with no external dependencies. The lobby preview JPEG is rendered from the same scene. The [player preview](city-hall-player-preview.jpg) shows the actual geometry and avatar rendered using the tour shader in OpenGL ES. The compressed mesh has indexed triangles with quantized positions, normals, and material colors, and collision bounds from objects with the custom Boolean property `tour_collision`.

To modify the tour, edit the .blend file in Blender, save it, and export its updated geometry:

```bash
blender -b city-hall-interior.blend --python export-city-hall.py
```

The exporter writes `city-hall-interior-data.js` next to the .blend file. Re-render the saved camera in Blender to refresh `city-hall-tour-preview.jpg`. Maintain the conceptual scene's collision tags and `tour_bounds`, `tour_spawn`, and `tour_zones` scene properties as needed. `build-city-hall.py` can regenerate the photo-inspired lobby from scratch using the existing `Logo.png` asset (not required for editing the model). Serve the root files through the portal's existing web server.
