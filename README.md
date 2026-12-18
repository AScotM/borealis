# Borealis · Arctic Observatory

A fictional research station near Ny-Ålesund, Svalbard. Watch a parabolic radio telescope sweep the sky as luminous auroral curtains move over a snow-covered valley.

![Borealis in a desktop browser](Borealis.png)

## Run

Open Borealis.html directly in a modern browser for the offline edition. No installation or external assets are needed.

For the PHP edition, deploy index.php alone to a PHP-enabled web directory. The file contains the configuration, page structure, styles, GLSL and JavaScript. For a local preview using PHP 8, run the following command from the extracted directory.

```bash
php -S 127.0.0.1:8080
```

Open [the observatory](http://127.0.0.1:8080/). Apache with PHP-FPM can serve the same source. No database, environment variables, API keys, build process or PHP write permissions are required.

## Controls

| Key | Action |
| --- | --- |
| M | Toggle synthesized ambient audio |
| S | Open or close scene settings |
| H | Hide or restore the instrument overlay |
| F | Enter or exit cinematic fullscreen |
| Space | Pause or resume the scene while the page has focus |
| Escape | Close settings or leave immersive view |

Click or tap the unobstructed scene to restore hidden controls. Browser fullscreen support varies. Audio starts muted and needs a user gesture and a working output device. Pausing motion leaves the sound and UTC clock independent. The page starts paused with camera drift disabled when the browser requests reduced motion.

## Rendering

Balanced targets 30 frames per second. Try Low power on an Intel integrated GPU or when running virtual machines alongside the browser. It limits the canvas resolution, reduces the shader sample count and targets 20 frames per second. High targets 50. Actual rates depend on the browser, display and GPU. Settings apply to the current session.

The WebGL2 fragment shader samples a seeded noise texture through two layers of auroral emission. Canvas 2D supplies a lighter alternative if WebGL2 is unavailable. The two versions have different appearances. Static terrain is generated once using a projected height field, slope shading and snow cover. Near and distant layers move at different speeds. The reflector, lattice and feed assembly use a changing projection as the telescope turns. Meteors, a passing satellite, beacons and snow animate independently.

All environmental readings, coordinates used for the scene, radio activity and acquisition events are illustrative. The UTC clock follows the device clock. There are no live scientific data feeds or external network requests.

## Editing the scene

Edit the station array near the top of index.php for the location, deterministic seed and initial settings. Keep the quality value set to low, balanced or high. Snow ranges from 0 to 1 and aurora intensity from 0 to 1.6.

- profiles controls resolution, emission sampling and frame caps.
- fragmentSource and canvasSky control the two sky renderers.
- mountainRange, horizon and snowfield generate the terrain.
- facility, building, tower and dish draw the station.
- paint, skyTrails and drawSnow control movement.
- meters, reading and updateMeters generate synthetic measurements.
- makeAudio creates a filtered wind layer and gently modulated oscillator tones.

The HTML edition is a rendered copy. Regenerate it after editing PHP.

```bash
php -l index.php
php index.php > Borealis.html
```

Licensed under GNU GPL version 3 or later. See LICENSE.
