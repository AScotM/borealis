<?php
// SPDX-License-Identifier: GPL-3.0-or-later
// Borealis — a fictional listening station in the high Arctic.
// Edit the site and instrument defaults here. No network services are used.
declare(strict_types=1);

$station = [
    'location' => 'Ny-Ålesund',
    'region' => 'Svalbard, Norway',
    'coordinates' => '78°55′ N   11°56′ E',
    'quality' => 'balanced',
    'seed' => 7364,
    'snow' => 0.42,
    'aurora' => 1.0,
    'motion' => true,
];
function escapeText(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
        <title>Borealis • Arctic Observatory</title>
        <style>
            :root {
                color-scheme: dark;
                --mint: #89f1d2;
                --line: #c8e8ff30;
                --muted: #c0d0e0;
                --edge: clamp(22px, 3.8vw, 82px);
                font-family: Inter, "Segoe UI", Arial, sans-serif;
                font-variant-numeric: tabular-nums;
            }
            * {
                box-sizing: border-box;
            }
            body {
                margin: 0;
                background: #030b1a;
                color: #f5fbff;
                overflow: hidden;
            }
            button,
            select,
            input {
                font: inherit;
                color: inherit;
                cursor: pointer;
            }
            button {
                border: 0;
                background: none;
                padding: 0;
            }
            svg {
                width: 20px;
                height: 20px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.55;
                stroke-linejoin: round;
                stroke-linecap: round;
            }
            button:focus-visible,
            select:focus-visible,
            input:focus-visible {
                outline: 2px solid var(--mint);
                outline-offset: 4px;
            }
            #scene,
            .layer,
            .shade {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
            }
            #scene {
                position: fixed;
                overflow: hidden;
                background: linear-gradient(#040e24, #17485e 55%, #051020);
            }
            .shade {
                background:
                    linear-gradient(
                        180deg,
                        #01091688,
                        transparent 19%,
                        transparent 62%,
                        #020b1922 70%,
                        #020914e8 100%
                    ),
                    radial-gradient(ellipse at 50% 46%, transparent 50%, #0309164d);
            }
            header,
            .dock {
                position: fixed;
                left: var(--edge);
                right: var(--edge);
                transition:
                    opacity 0.45s,
                    transform 0.45s;
                text-shadow: 0 2px 8px #0006;
            }
            header,
            .brand,
            .controls,
            .clock,
            .site-row,
            .tag,
            .measure,
            .station,
            .group,
            .readout,
            .button-row {
                display: flex;
                align-items: center;
            }
            header {
                top: clamp(22px, 4.4vh, 58px);
                justify-content: space-between;
            }
            .brand {
                gap: 15px;
            }
            .brand svg {
                height: 45px;
                width: 51px;
                stroke: var(--mint);
                stroke-width: 2.5;
            }
            h1,
            h2,
            p {
                margin: 0;
            }
            h1 {
                font-size: clamp(19px, 1.63vw, 32px);
                font-weight: 550;
                letter-spacing: 0.23em;
            }
            .subtitle,
            .tag,
            .measure,
            .clock small,
            .micro {
                font:
                    500 11px/1.35 "SFMono-Regular",
                    Consolas,
                    "Liberation Mono",
                    monospace;
                text-transform: uppercase;
                letter-spacing: 0.13em;
            }
            .subtitle {
                display: block;
                color: #ccdeea;
                font-size: 10px;
                letter-spacing: 0.215em;
                margin-top: 5px;
            }
            .controls {
                gap: 10px;
            }
            .clock {
                gap: 10px;
                margin-right: 15px;
                font:
                    16px ui-monospace,
                    monospace;
                letter-spacing: 0.07em;
            }
            .clock small {
                color: var(--mint);
            }
            .control {
                display: grid;
                place-items: center;
                width: 43px;
                height: 43px;
                border-radius: 50%;
                border: 1px solid #d7edff47;
                background: #04142459;
                backdrop-filter: blur(12px);
                transition: 0.25s;
            }
            .control:hover,
            .control[aria-expanded="true"],
            .control[aria-pressed="true"] {
                background: #71f5d225;
                border-color: var(--mint);
                color: var(--mint);
            }
            .dock {
                bottom: clamp(24px, 4vh, 60px);
            }
            .site-row {
                justify-content: space-between;
                align-items: flex-end;
                margin-bottom: clamp(18px, 3vh, 36px);
                gap: 10px;
            }
            .tag {
                gap: 9px;
                color: var(--mint);
                font-size: 11px;
            }
            .dot {
                width: 6px;
                height: 6px;
                background: var(--mint);
                border-radius: 50%;
                box-shadow: 0 0 11px #56ffd8;
            }
            .station {
                gap: 14px;
                margin-top: 8px;
                flex-wrap: wrap;
            }
            .station h2 {
                font-size: clamp(25px, 2.2vw, 40px);
                font-weight: 450;
                letter-spacing: -0.03em;
            }
            .coordinates {
                white-space: pre;
                font: 12px monospace;
                color: #d0dfed;
                border-left: 1px solid #ccdded77;
                padding-left: 14px;
                letter-spacing: 0.06em;
            }
            #signal {
                display: flex;
                align-items: center;
                gap: 9px;
                font: 12px monospace;
                color: #d5e7ee;
                letter-spacing: 0.03em;
            }
            #signal svg {
                color: var(--mint);
            }
            .instruments {
                display: grid;
                grid-template-columns: repeat(4, 1fr) 1.22fr;
                align-items: center;
                gap: 0;
                padding: clamp(16px, 2.35vh, 30px) 0;
                background: linear-gradient(118deg, #081726b8, #0816268c);
                border: 1px solid #accde338;
                border-radius: 16px;
                box-shadow: 0 12px 40px #0002;
                backdrop-filter: blur(19px);
            }
            .instrument {
                padding: 0 clamp(16px, 1.85vw, 42px);
                min-width: 0;
                border-left: 1px solid var(--line);
                --tone: var(--mint);
            }
            .instrument:first-child {
                border: 0;
            }
            .instrument:nth-child(2) {
                --tone: #88cdff;
            }
            .instrument:nth-child(3) {
                --tone: #bfafff;
            }
            .instrument:nth-child(4) {
                --tone: #ffbd83;
            }
            .measure {
                gap: 9px;
                color: #c5d6e4;
                font-size: clamp(10px, 0.8vw, 13px);
                letter-spacing: 0.09em;
            }
            .measure svg {
                color: var(--tone);
                height: 18px;
                width: 18px;
            }
            .readout {
                gap: 9px;
                margin-top: 13px;
                justify-content: space-between;
            }
            .value {
                font-size: clamp(25px, 2.05vw, 39px);
                font-weight: 400;
                letter-spacing: -0.035em;
                white-space: nowrap;
            }
            .value small {
                font-size: 0.48em;
                color: var(--muted);
                margin-left: 5px;
                letter-spacing: 0;
            }
            .trace {
                display: block;
                width: 42%;
                min-width: 0;
                height: 32px;
            }
            #spectrum {
                display: block;
                width: 100%;
                height: 35px;
                margin-top: 10px;
            }
            #settings {
                position: fixed;
                right: var(--edge);
                top: calc(clamp(22px, 4.4vh, 58px) + 60px);
                width: min(335px, 92vw);
                max-height: calc(100dvh - 130px);
                overflow: auto;
                border: 1px solid var(--line);
                background: #071526ed;
                backdrop-filter: blur(24px);
                padding: 22px;
                border-radius: 16px;
                box-shadow: 0 15px 65px #0006;
            }
            #settings h2 {
                font-size: 18px;
                font-weight: 500;
            }
            .group,
            .button-row {
                justify-content: space-between;
                gap: 10px;
            }
            .group {
                margin: 17px 0;
                font-size: 14px;
            }
            select,
            #reset {
                background: #102539;
                border: 1px solid var(--line);
                padding: 7px 10px;
                border-radius: 8px;
            }
            input {
                accent-color: var(--mint);
                width: 45%;
            }
            input[type="checkbox"] {
                width: 19px;
                height: 19px;
            }
            #settings p {
                color: var(--muted);
                line-height: 1.6;
                font-size: 12px;
                margin: 15px 0;
            }
            #reset {
                font-size: 12px;
            }
            #close {
                display: grid;
                place-items: center;
                width: 26px;
                height: 26px;
            }
            #message {
                position: fixed;
                top: 15%;
                left: 50%;
                transform: translateX(-50%);
                background: #041526e8;
                padding: 10px 16px;
                border-radius: 20px;
                font-size: 13px;
                text-align: center;
                pointer-events: none;
            }
            body.immersive header,
            body.immersive .dock {
                opacity: 0;
                pointer-events: none;
            }
            body.immersive header {
                transform: translateY(-20px);
            }
            body.immersive .dock {
                transform: translateY(20px);
            }
            body.immersive {
                cursor: none;
            }
            @media (max-width: 1050px) {
                .instrument {
                    padding: 0 12px;
                }
                .measure {
                    letter-spacing: 0.025em;
                    gap: 6px;
                }
                .trace {
                    height: 26px;
                }
                .control {
                    width: 38px;
                    height: 38px;
                }
                .value {
                    font-size: 23px;
                }
            }
            @media (max-width: 840px) {
                .instruments {
                    grid-template-columns: repeat(4, 1fr);
                }
                .instrument:last-child {
                    display: none;
                }
                .trace {
                    display: none;
                }
                .clock {
                    display: none;
                }
                .controls {
                    gap: 7px;
                }
                .coordinates {
                    display: none;
                }
                .brand {
                    gap: 8px;
                }
                .brand svg {
                    width: 40px;
                }
            }
            @media (max-width: 620px) {
                :root {
                    --edge: 15px;
                }
                .subtitle {
                    font-size: 7px;
                }
                .brand svg {
                    width: 31px;
                    height: 34px;
                }
                h1 {
                    font-size: 14px;
                }
                .control {
                    width: 33px;
                    height: 33px;
                }
                .control svg {
                    width: 16px;
                    height: 16px;
                }
                .instruments {
                    grid-template-columns: 1fr 1fr;
                    row-gap: 14px;
                    padding: 13px 0;
                    border-radius: 12px;
                }
                .instrument:nth-child(3) {
                    border: 0;
                }
                .measure {
                    font-size: 9px;
                }
                .measure svg {
                    height: 14px;
                    width: 14px;
                }
                .value {
                    font-size: 22px;
                }
                .trace {
                    display: block;
                    height: 24px;
                    width: 37%;
                }
                .readout {
                    margin-top: 5px;
                }
                .dock {
                    bottom: max(15px, env(safe-area-inset-bottom));
                }
                .site-row {
                    margin-bottom: 13px;
                }
                .tag {
                    font-size: 9px;
                }
                .station h2 {
                    font-size: 22px;
                }
                .station {
                    margin-top: 5px;
                }
                #signal {
                    font-size: 10px;
                    max-width: 42%;
                }
            }
            @media (max-height: 560px) {
                header {
                    top: 12px;
                }
                .site-row {
                    margin-bottom: 10px;
                }
                .dock {
                    bottom: 12px;
                }
                .instruments {
                    padding: 10px 0;
                }
                .value {
                    font-size: 19px;
                }
                .readout {
                    margin-top: 3px;
                }
                .measure {
                    font-size: 9px;
                }
                .trace {
                    display: none;
                }
                .station h2 {
                    font-size: 19px;
                }
                .station {
                    margin-top: 2px;
                }
                .subtitle {
                    display: none;
                }
            }
        </style>
    </head>
    <body>
        <div
            id="scene"
            role="img"
            aria-label="A radio telescope above a snow-covered Arctic valley beneath moving curtains of northern lights."
        >
            <canvas class="layer" id="sky"></canvas>
            <canvas class="layer" id="world"></canvas>
            <div class="shade"></div>
        </div>
        <header>
            <div class="brand">
                <svg viewBox="0 0 52 46" aria-hidden="true">
                    <path
                        d="M3 36 18 10 29 30M19 36 33 5 49 36M10 36 18 23 22 30M33 18l8 18M3 40h46"
                    />
                    <path d="M4 23 13 7M43 10l6 10" opacity=".55" />
                </svg>
                <div>
                    <h1>BOREALIS</h1>
                    <span class="subtitle">Arctic Observatory</span>
                </div>
            </div>
            <nav class="controls" aria-label="Scene controls">
                <div class="clock">
                    <time id="clock">00:00:00</time>
                    <small>UTC</small>
                </div>
                <button
                    class="control"
                    id="sound"
                    aria-label="Ambient sound"
                    title="Ambient sound (M)"
                    aria-pressed="false"
                >
                    <svg viewBox="0 0 24 24">
                        <path d="M3 9h4l5-4v14l-5-4H3Z" />
                        <path id="waves" d="m16 10 5 5m0-5-5 5" />
                    </svg>
                </button>
                <button
                    class="control"
                    id="tune"
                    aria-label="Scene settings"
                    aria-controls="settings"
                    title="Scene settings (S)"
                    aria-expanded="false"
                >
                    <svg viewBox="0 0 24 24">
                        <path d="M3 6h4m4 0h10M3 12h10m4 0h4M3 18h6m4 0h8" />
                        <circle cx="9" cy="6" r="2" />
                        <circle cx="15" cy="12" r="2" />
                        <circle cx="11" cy="18" r="2" />
                    </svg>
                </button>
                <button
                    class="control"
                    id="clean"
                    title="Hide instruments (H). Click to restore."
                    aria-label="Hide instruments"
                >
                    <svg viewBox="0 0 24 24">
                        <path d="M2 12Q12 -3 22 12Q12 27 2 12Z" />
                        <circle cx="12" cy="12" r="3.3" />
                    </svg>
                </button>
                <button
                    class="control"
                    id="full"
                    aria-label="Cinematic fullscreen"
                    title="Cinematic fullscreen (F)"
                >
                    <svg viewBox="0 0 24 24"><path d="M3 9V3h6m6 0h6v6M3 15v6h6m6 0h6v-6" /></svg>
                </button>
            </nav>
        </header>

        <main class="dock">
            <div class="site-row">
                <div>
                    <div class="tag">
                        <span class="dot"></span>
                        <?= escapeText($station['region']) ?>
                    </div>
                    <div class="station">
                        <h2><?= escapeText($station['location']) ?></h2>
                        <span class="coordinates"><?= escapeText($station['coordinates']) ?></span>
                    </div>
                </div>
                <div id="signal">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="2" />
                        <path
                            d="M7.8 7.8a6 6 0 0 0 0 8.4m8.4-8.4a6 6 0 0 1 0 8.4M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"
                        />
                    </svg>
                    <span id="event">Signal locked</span>
                </div>
            </div>
            <section class="instruments" aria-label="Simulated observatory readings">
                <?php
$meters = [
    ['magnetic', 'Geomagnetic', 'Kp', 'M4 15h3l3-10 4 15 3-10 2 5h2'],
    ['wind', 'Solar wind', 'km/s', 'M3 8h11a3 3 0 1 0-3-3M2 12h17a2.5 2.5 0 1 0-2.5-2.5M4 16h10a3 3 0 1 1-3 3'],
    ['temp', 'Temperature', '°C', 'M9 13V5a3 3 0 0 1 6 0v8a5 5 0 1 1-6 0M12 9v8m6-11h2m-2 4h2'],
    ['radiation', 'Cosmic rays', 'cps', 'M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.2 2.2m8.4 8.4 2.2 2.2m0-12.8-2.2 2.2m-8.4 8.4-2.2 2.2M9 12a3 3 0 1 0 6 0 3 3 0 1 0-6 0'],
];
foreach ($meters as [$key, $label, $unit, $icon]): ?>
                <div class="instrument">
                    <div class="measure">
                        <svg viewBox="0 0 24 24"><path d="<?= $icon ?>" /></svg>
                        <?= $label ?>
                    </div>
                    <div class="readout">
                        <div class="value">
                            <span id="<?= $key ?>">—</span>
                            <small><?= $unit ?></small>
                        </div>
                        <canvas class="trace" id="<?= $key ?>Plot" aria-hidden="true"></canvas>
                    </div>
                </div>
                <?php endforeach; ?>
                <div class="instrument">
                    <div class="measure">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 10v4m4-8v12m5-15v18m5-14v10m4-7v4" />
                        </svg>
                        Radio spectrum
                    </div>
                    <canvas id="spectrum"></canvas>
                </div>
            </section>
        </main>
        <aside id="settings" hidden aria-label="Scene settings">
            <div class="button-row">
                <h2>Scene settings</h2>
                <button id="close" aria-label="Close">
                    <svg viewBox="0 0 24 24"><path d="m5 5 14 14m0-14L5 19" /></svg>
                </button>
            </div>
            <label class="group">
                Quality
                <select id="quality">
                    <option value="low">Low power</option>
                    <option value="balanced">Balanced</option>
                    <option value="high">High</option>
                </select>
            </label>
            <label class="group">
                Aurora
                <input type="range" min="0" max="1.6" step=".02" id="aurora" />
            </label>
            <label class="group">
                Snowfall
                <input type="range" min="0" max="1" step=".01" id="snow" />
            </label>
            <label class="group">
                Volume
                <input type="range" min="0" max="1" step=".01" id="volume" />
            </label>
            <label class="group">
                Camera drift
                <input type="checkbox" id="motion" />
            </label>
            <label class="group">
                Pause scene
                <input type="checkbox" id="pause" />
            </label>
            <p>
                A fictional Arctic station. All instrument readings and signal events are simulated.
                The UTC clock follows your device.
            </p>
            <div class="button-row">
                <small id="renderer" class="micro"></small>
                <button id="reset">Reset</button>
            </div>
        </aside>
        <div id="message" hidden role="status"></div>

<script>
'use strict';
const defaults = <?= json_encode($station, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>;
// Scene coordinates are expressed in a 1600 × 900 reference view.
const byId = (id) => document.getElementById(id);
const world = byId("world");
let sky = byId("sky");
const ctx = world.getContext("2d");
const tau = 2 * Math.PI;
const clamp = (v, lo = 0, hi = 1) => Math.max(lo, Math.min(hi, v));
const mix = (a, b, t) => a + (b - a) * t;
const profiles = {
    low: { pixels: 900000, skyWidth: 640, steps: 9, fps: 20 },
    balanced: { pixels: 2100000, skyWidth: 960, steps: 14, fps: 30 },
    high: { pixels: 4000000, skyWidth: 1680, steps: 24, fps: 50 },
};
const config = { ...defaults, volume: 0.28, pause: false };
if (matchMedia("(prefers-reduced-motion: reduce)").matches) {
    config.motion = false;
    config.pause = true;
}
function generator(seed) {
    return () => {
        seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
        return seed / 4294967296;
    };
}
let random = generator(config.seed);
const range = (min, max) => mix(min, max, random());
const surface = (w, h) => {
    const c = document.createElement("canvas");
    c.width = w;
    c.height = h;
    return c.getContext("2d");
};
function line(c, x, y, u, v, color, width = 1) {
    c.beginPath();
    c.moveTo(x, y);
    c.lineTo(u, v);
    c.strokeStyle = color;
    c.lineWidth = width;
    c.stroke();
}
function polygon(c, points, color, stroke, width = 1) {
    c.beginPath();
    for (const [x, y] of points) c.lineTo(x, y);
    c.closePath();
    c.fillStyle = color;
    c.fill();
    if (stroke) {
        c.strokeStyle = stroke;
        c.lineWidth = width;
        c.stroke();
    }
}
function rect(c, x, y, w, h, color) {
    c.fillStyle = color;
    c.fillRect(x, y, w, h);
}
function spot(c, x, y, r, color) {
    c.fillStyle = color;
    c.beginPath();
    c.arc(x, y, r, 0, tau);
    c.fill();
}
function glow(c, x, y, r, color, alpha = 1, stretch = 1) {
    c.save();
    c.translate(x, y);
    c.scale(1, stretch);
    const g = c.createRadialGradient(0, 0, 0, 0, 0, r);
    g.addColorStop(0, color);
    g.addColorStop(0.24, color + "80");
    g.addColorStop(1, color + "00");
    c.globalAlpha *= alpha;
    c.globalCompositeOperation = "lighter";
    rect(c, -r, -r, r * 2, r * 2, g);
    c.restore();
}
function lamp(c, x, y, r = 1.6, color = "#ff9c43") {
    glow(c, x, y, r * 13, color, 0.45);
    glow(c, x, y, r * 4, color, 0.86);
    spot(c, x, y, r, "#fff6cf");
}

// A tileable noise field is shared by the snow relief and the sky shader.
const grid = new Uint8Array(256 * 256);
for (let i = 0; i < grid.length; i++) grid[i] = random() * 256;
function noise(x, y) {
    const ix = Math.floor(x),
        iy = Math.floor(y);
    const a = ix & 255,
        b = (ix + 1) & 255;
    const top = (iy & 255) << 8,
        bottom = ((iy + 1) & 255) << 8;
    const fx = x - ix,
        fy = y - iy;
    const u = fx * fx * (3 - 2 * fx),
        v = fy * fy * (3 - 2 * fy);
    return (
        mix(mix(grid[top + a], grid[top + b], u), mix(grid[bottom + a], grid[bottom + b], u), v) /
        255
    );
}

// Aurora emission is integrated through layers at increasing altitude.
// Warping the curtain in depth creates folds and narrow vertical rays.
const vertexSource = `#version 300 es
out vec2 uv;
void main(){
 vec2 p=vec2((gl_VertexID<<1)&2,gl_VertexID&2);
 uv=p;
 gl_Position=vec4(p*2.0-1.0,0.,1.);
}`;
const fragmentSource = `#version 300 es
precision highp float;
in vec2 uv;
out vec4 result;
uniform sampler2D field;
uniform float time;
uniform float intensity;
uniform float aspect;
uniform vec2 offset;
uniform int steps;
float n(vec2 p){return texture(field,(p+0.5)/256.0).r;}
float cloud(vec2 p){
 return 0.53*n(p)+0.27*n(p*2.15)+0.14*n(p*4.5)+0.06*n(p*9.);
}
vec3 curtain(float x,float y,float phase,float height,float width){
 float t=time*0.045;
 float base=height+0.082*sin(x*5.2+phase+t*.35)+0.036*sin(x*9.4+phase+t*.75);
 vec3 light=vec3(0.);
 float fold=cloud(vec2(x*3.4+t*.6,phase+1.+t*.22));
 if(y<base-width*.5-.093)return light;
 float strength=0.44+1.7*pow(n(vec2(x*3.+phase+4.,t*.38)),1.6);
 for(int i=0;i<24;i++){
   if(i>=steps)break;
   float z=(float(i)+.5)/float(steps);
   float u=x*(1.-.17*z)+z*.14;
   float k=u*7.+phase+t+z*2.4;
   float edge=base+width*(z-.5)+.095*(fold-.5)+.029*sin(k*2.+fold*6.)+.012*sin(4.5*k+t+fold*9.);
   float h=y-edge;
   float ray=u-h*.18+phase;
   float beam=n(vec2(ray*92.+t*2.,z*4.+t*.55));
   float grain=n(vec2(ray*380.+t*4.,z*3.+t));
   float d=smoothstep(-.009,.013,h)*exp(-max(0.,h)*(8.+6.*beam));
   vec3 tint=mix(vec3(.055,1.,.48),vec3(.09,.55,.72),smoothstep(.0,.13,h));
   tint=mix(tint,vec3(.65,.16,.95),smoothstep(.075,.21,h));
   light+=tint*d*(.22+beam*beam*1.35+grain*.42);
 }
 float filaments=n(vec2((x-y*.15)*143.+t,phase+t*.32));
 return light*strength*(.9+.43*filaments)/float(steps);
}
void main(){
 vec2 p=(uv-.5)*vec2(aspect,1.)+offset;
 float x=p.x,y=p.y+.14;
 float t=time*.006;
 float haze=cloud(vec2(x*4.+1.,y*8.-t));
 float mist=cloud(vec2(x*7.-t,y*27.+2.));
 vec3 sky=mix(vec3(.018,.04,.109),vec3(.095,.23,.35),exp(-max(y,0.)*4.6));
 sky+=vec3(.27,.40,.48)*exp(-abs(y-.035)*11.)*(.45+mist);
 sky+=vec3(.095,.07,.18)*haze*haze;
 sky+=vec3(.19,.07,.20)*exp(-pow(abs(y-.135)*9.,2.))*smoothstep(-.1,.7,x);
 vec3 a=curtain(x,y,1.8,.305,.080);
 a+=curtain(x,y,4.7,.21,.057)*.49;
 a+=vec3(.008,.20,.14)*exp(-abs(y-.33-.14*sin(x*4.+1.8))*6.)*haze;
 sky+=intensity*a*1.28;
 sky+=vec3(.09,.15,.23)*smoothstep(.48,.78,mist)*exp(-abs(y-.09)*12.);
 float grain=fract(52.982*fract(dot(gl_FragCoord.xy,vec2(.06711,.005837))));
 result=vec4(1.-exp(-sky*1.26)+(grain-.5)/255.,1.);
}`;

function makeRenderer() {
    const gl = sky.getContext("webgl2", {
        alpha: false,
        antialias: false,
        powerPreference: "low-power",
    });
    if (!gl) return null;
    const program = gl.createProgram();
    function attach(type, source) {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS))
            throw Error(gl.getShaderInfoLog(shader));
        gl.attachShader(program, shader);
    }
    attach(gl.VERTEX_SHADER, vertexSource);
    attach(gl.FRAGMENT_SHADER, fragmentSource);
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS))
        throw Error(gl.getProgramInfoLog(program));
    gl.useProgram(program);
    const texture = gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D, texture);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.R8, 256, 256, 0, gl.RED, gl.UNSIGNED_BYTE, grid);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    const uniform = (name) => gl.getUniformLocation(program, name);
    const time = uniform("time"),
        aspect = uniform("aspect"),
        intensity = uniform("intensity"),
        steps = uniform("steps"),
        offset = uniform("offset");
    return (t, dx, dy) => {
        gl.viewport(0, 0, sky.width, sky.height);
        gl.uniform1f(time, t);
        gl.uniform1f(aspect, world.width / world.height);
        gl.uniform1f(intensity, config.aurora);
        gl.uniform1i(steps, profiles[config.quality].steps);
        gl.uniform2f(offset, -dx / 900, dy / 900);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
    };
}

// The fallback draws translucent columns along two moving emission bands.
function canvasSky() {
    const next = document.createElement("canvas");
    next.id = "sky";
    next.className = "layer";
    sky.replaceWith(next);
    sky = next;
    const c = sky.getContext("2d");
    return (t) => {
        const w = sky.width,
            h = sky.height;
        const bg = c.createLinearGradient(0, 0, 0, h * 0.64);
        bg.addColorStop(0, "#051028");
        bg.addColorStop(0.62, "#1a395e");
        bg.addColorStop(1, "#93b7ce");
        rect(c, 0, 0, w, h, bg);
        c.save();
        c.globalCompositeOperation = "lighter";
        for (let band = 0; band < 2; band++) {
            for (let x = 0; x < w + 34; x += 2) {
                const u = (x - w / 2) / h;
                const y =
                    h *
                    (0.34 +
                        band * 0.12 -
                        0.1 * Math.sin(5 * u + t * 0.034 + 1.6 + band * 3) +
                        0.055 * noise(13 * u + t * 0.1, band) +
                        0.015 * Math.sin(32 * u + t * 0.05));
                c.globalAlpha = clamp(
                    config.aurora *
                        (0.16 + 0.38 * noise(65 * u + t * 0.12, band)) *
                        (1 - 0.45 * band),
                );
                const brush = c.createLinearGradient(x, y, x - 30, y - h * 0.33);
                brush.addColorStop(0, "#00dd9800");
                brush.addColorStop(0.14, "#21f5a1");
                brush.addColorStop(0.55, "#068eb65c");
                brush.addColorStop(1, "#844ef800");
                line(c, x, y, x - 30, y - h * 0.33, brush, 2.4);
            }
        }
        c.restore();
    };
}

let drawSky;
try {
    drawSky = makeRenderer();
} catch (error) {
    console.warn(error);
}
function fallback() {
    drawSky = canvasSky();
    byId("renderer").textContent = "Canvas 2D";
    resize();
}
if (drawSky) {
    byId("renderer").textContent = "WebGL 2";
    sky.addEventListener("webglcontextlost", (event) => {
        event.preventDefault();
        fallback();
    });
} else {
    drawSky = canvasSky();
    byId("renderer").textContent = "Canvas 2D";
}

// Terrain tiles are built once. Each row moves toward the camera, occluding
// the previous one. Local slopes determine rock exposure and reflected light.
const left = -400,
    span = 2400;
function mountainRange(layer) {
    const c = surface(span, 450);
    const image = c.createImageData(span, 450);
    const pixels = image.data;
    const previous = new Float32Array(span);
    const height = new Float32Array(span);
    const amplitude = layer === 0 ? 1 : 0.86;
    const base = layer === 0 ? 494 : 550;
    const seed = layer * 58 + 14;
    const peaks =
        layer === 0
            ? [
                  [-140, 182, 300],
                  [130, 77, 120],
                  [270, 121, 173],
                  [360, 85, 110],
                  [550, 41, 95],
                  [745, 48, 105],
                  [868, 78, 148],
                  [1250, 92, 139],
                  [1435, 141, 220],
                  [1590, 99, 160],
                  [1820, 209, 264],
              ]
            : [
                  [-110, 209, 310],
                  [112, 99, 214],
                  [326, 54, 151],
                  [502, 35, 135],
                  [950, 59, 190],
                  [1260, 50, 175],
                  [1470, 104, 197],
                  [1680, 203, 278],
              ];
    for (let i = 0; i < span; i++) {
        const x = i + left;
        for (const [center, high, spread] of peaks) {
            height[i] = Math.max(height[i], high * Math.max(0, 1 - Math.abs(x - center) / spread));
        }
    }
    for (let z = 0; z < 300; z++) {
        let last = 0;
        for (let i = 0; i < span; i++) {
            const x = left + i;
            const u = x + z * 0.5 + 23 * noise(x * 0.012 + seed, z * 0.008);
            const v = z + seed * 100;
            let ridge = 0;
            for (let scale = 98; scale > 1; scale *= 0.49) {
                ridge += (0.48 - Math.abs(noise(u / scale, v / scale) - 0.5) * 2) * scale * 0.44;
            }
            const y = base + z * 0.59 - height[i] * amplitude * (1 - z / 410) + ridge;
            const side = y - last,
                front = y - previous[i];
            const start = Math.max(0, Math.floor(y) - 225);
            const end = Math.min(450, z === 0 ? 450 : Math.floor(previous[i]) - 224);
            if (end > start) {
                const steep = Math.hypot(side, front - 0.65);
                const rough = random();
                const snow = clamp(1.42 - steep * 0.67 + rough * 0.25);
                const facing = clamp(0.49 + 0.42 * side - 0.17 * front);
                const fog = clamp((y - base + 70) / 136);
                let lum = (0.19 + 0.81 * snow) * (0.33 + 0.74 * facing) * (0.85 + 0.28 * rough);
                lum = layer ? lum * 0.86 : lum * 0.82;
                const red = (layer ? 10 : 29) + lum * 96 + fog * 33;
                const green = (layer ? 22 : 47) + lum * 114 + fog * 40;
                const blue = (layer ? 47 : 76) + lum * 128 + fog * 47;
                for (let py = start; py < end; py++) {
                    const index = (py * span + i) * 4;
                    pixels[index] = red;
                    pixels[index + 1] = green;
                    pixels[index + 2] = blue;
                    pixels[index + 3] = 255;
                }
            }
            previous[i] = y;
            last = y;
        }
    }
    c.putImageData(image, 0, 0);
    return c.canvas;
}

function horizon(x) {
    return (
        581 -
        39 * Math.exp(-(((x - 893) / 186) ** 2)) +
        22 * Math.sin(x * 0.004 - 1.6) +
        14 * Math.cos(0.0068 * x) +
        9 * noise(x / 145, 2) +
        2 * noise(x / 15, 5)
    );
}
function roadX(y) {
    const progress = clamp((y - 583) / 350);
    return 978 - 580 * progress + 115 * Math.sin(progress * 8.6);
}

function snowfield() {
    const c = surface(span, 632);
    const pixels = c.createImageData(span, 632);
    for (let i = 0; i < span; i++) {
        const x = i + left;
        for (let j = Math.max(0, Math.floor(horizon(x) - 510)); j < 632; j++) {
            const y = 510 + j;
            const depth = clamp((y - 550) / 440);
            const drift = y + Math.sin(x * 0.009 + y * 0.012) * 13 + noise(x * 0.009, y * 0.02) * 9;
            const broad = noise(x * 0.005, drift * 0.044);
            const texture = noise(x * 0.031, drift * 0.24);
            const ripple = noise(x * 0.09, drift * 0.6);
            let shade =
                mix(1, 0.21, depth) *
                (0.49 + broad * 0.46 + texture * 0.14 + ripple * 0.08 + random() * 0.08);
            shade += 0.14 * Math.sin(x * 0.005 + y * 0.028);
            const path = Math.abs(x - roadX(y));
            const width = 10 + (y - 590) * 0.23;
            if (y >= 590 && path < width + 3) {
                shade += 0.16;
                if (Math.abs(path - width * 0.58) < width * 0.065) shade -= 0.22;
                if (path > width) shade += 0.15;
            }
            const p = (j * span + i) * 4;
            pixels.data[p] = 6 + shade * 97;
            pixels.data[p + 1] = 14 + shade * 128;
            pixels.data[p + 2] = 32 + shade * 157;
            pixels.data[p + 3] = 255;
        }
    }
    c.putImageData(pixels, 0, 0);
    c.translate(-left, -510);
    for (let i = 0; i < 3200; i++) {
        const x = range(left, left + span),
            y = range(horizon(x) + 4, 955);
        if (Math.abs(x - roadX(y)) < 20 + (y - 590) * 0.28) continue;
        const w = (range(1, 8) * (y - 480)) / 180;
        if (random() < 0.88) {
            line(c, x, y, x + w * 2, y + range(-1, 1), "#c4e7ff28", 0.8);
        } else {
            polygon(
                c,
                [
                    [x - w, y],
                    [x - 0.2 * w, y - w * 0.5],
                    [x + w * 0.6, y - w * 0.28],
                    [x + w, y],
                ],
                "#11223c",
            );
            line(c, x - w, y, x - 0.2 * w, y - w * 0.5, "#99b6d2", 1);
        }
    }
    // Lamps mark the curve of the access road.
    for (const y of [612, 633, 665, 711, 768, 856, 977]) {
        const radius = (y - 520) / 63;
        const x = roadX(y) + 17 + (y - 590) * 0.25;
        line(c, x, y, x, y - radius * 7, "#0b192c", radius * 0.95);
        glow(c, x, y, radius * 18, "#ff9348", 0.5, 0.27);
        lamp(c, x, y - radius * 7, radius);
    }
    return c.canvas;
}

// Buildings and infrastructure use the same local coordinates as the dish.
function building(c, x, y, w, h, depth) {
    c.save();
    c.translate(x, y);
    glow(c, w * 0.48, 2, w * 0.96, "#ffaa44", 0.28, 0.19);
    polygon(
        c,
        [
            [0, 0],
            [w, 0],
            [w + depth, -8],
            [depth, -10],
        ],
        "#0a1626",
    );
    rect(c, 0, -h, w, h, "#122233");
    for (let i = 0; i < w; i += 4) line(c, i, -h, i, -2, "#304157", 0.75);
    polygon(
        c,
        [
            [w, -h],
            [w + depth, -h - 9],
            [w + depth, -9],
            [w, 0],
        ],
        "#0b1528",
    );
    polygon(
        c,
        [
            [-5, -h - 2],
            [depth - 3, -h - 11],
            [depth + w + 3, -h - 11],
            [w + 4, -h - 2],
        ],
        "#a5c1d9",
    );
    line(c, -5, -h - 1, w + 4, -h - 1, "#57758f", 3);
    for (let i = 8; i < w - 10; i += 16) {
        const lit = random() > 0.27;
        rect(c, i - 2, 7 - h, 14, h * 0.39 + 4, "#050e1d");
        rect(c, i, 9 - h, 10, h * 0.39, lit ? "#ffc87b" : "#345475");
        if (lit) {
            glow(c, i + 4, 12 - h, 21, "#ff8324", 0.47);
            glow(c, i + 5, 4, 22, "#ff9136", 0.3, 0.28);
        }
        line(c, i + 5, 8 - h, i + 5, 9 - h + h * 0.39, "#492d20", 0.9);
    }
    line(c, 0, -3, w, -3, "#060d18", 4);
    rect(c, w - 26, -h - 18, 15, 7, "#25364a");
    rect(c, w - 27, -h - 19, 17, 2, "#b4d7ee");
    lamp(c, 1, -h + 2, 1.3);
    c.restore();
}

function tower(c, x, y, height, width) {
    const top = y - height;
    for (const side of [-1, 1]) {
        line(c, x + side * width, y, x + side * 1.6, top, "#0c182b", 2);
    }
    for (let j = 0; j < 14; j++) {
        const a = top + (height * j) / 14,
            b = a + height / 14;
        const w = 1.6 + ((width - 1.6) * j) / 14;
        line(c, x - w, a, x + w, b, "#162336", 1.25);
        line(c, x + w, a, x - w, b, "#152237", 1.25);
        line(c, x - w, a, x + w, a, "#2b4056", 1.3);
    }
    line(c, x, top, x, top - 18, "#08172b", 1.6);
    line(c, x - 3, top + 34, x - 14, top + 34, "#0a1422", 2);
    rect(c, x - 15, top + 25, 4, 17, "#162334");
    for (const side of [-1, 1])
        line(c, x, top + 31, x + side * height * 0.44, y, "#0b172b99", 0.85);
}

function facility() {
    const c = surface(1800, 780);
    c.scale(1.5, 1.5);
    c.translate(-610, -180);
    // Small outbuildings, cable runs and a communications mast.
    tower(c, 1344, 580, 172, 10);
    tower(c, 870, 592, 88, 5);
    for (let i = 0; i < 4; i++) {
        const x = 1220 + i * 86,
            y = 565 + Math.sin(i) * 10;
        line(c, x, y, x, y - 41, "#152135", 2);
        line(c, x - 6, y - 38, x + 6, y - 38, "#0b1523", 1.5);
        c.beginPath();
        c.moveTo(x, y - 38);
        c.quadraticCurveTo(x + 43, y - 26, x + 86, 565 + Math.sin(i + 1) * 10 - 38);
        c.strokeStyle = "#111f31";
        c.stroke();
    }
    building(c, 1254, 582, 91, 32, 14);
    building(c, 1162, 596, 90, 46, 15);
    building(c, 800, 606, 106, 32, 12);
    building(c, 902, 596, 119, 42, 19);
    building(c, 1048, 592, 126, 37, 18);
    for (const x of [846, 929, 1214, 1283]) {
        const y = x === 846 ? 563 : 535;
        line(c, x, y + 20, x, y - 22, "#172337", 1.8);
        line(c, x - 6, y - 15, x + 6, y - 15, "#24374a", 1.35);
    }
    // Concrete azimuth pedestal and steel fork.
    polygon(
        c,
        [
            [1080, 581],
            [1097, 486],
            [1139, 486],
            [1158, 581],
        ],
        "#0e1728",
    );
    polygon(
        c,
        [
            [1080, 581],
            [1097, 486],
            [1116, 486],
            [1112, 581],
        ],
        "#33485e",
    );
    for (let j = 0; j < 13; j++)
        line(c, 1097 - j, 490 + j * 7, 1138 + j, 490 + j * 7, "#0c1726", 1.5);
    for (let j = 0; j < 2; j++) {
        const y = 510 + j * 41;
        rect(c, 1081 - j * 9, y, 75 + j * 18, 7, "#060f1b");
        line(c, 1081 - j * 9, y, 1156 + j * 9, y, "#88a4bb", 1.5);
        for (let i = 0; i <= 6; i++)
            line(c, 1081 + i * 12 - j * 9, y, 1081 + i * 12 - j * 9, y - 9, "#0b1420");
        line(c, 1081 - j * 9, y - 9, 1156 + j * 9, y - 9, "#122135");
    }
    for (const x of [1095, 1137]) {
        line(c, x, 491, x - 9, 426, "#081320", 14);
        line(c, x, 491, x - 9, 426, "#43516a", 4);
    }
    building(c, 1020, 609, 136, 35, 19);
    for (const x of [766, 971, 1178, 1390]) {
        const y = horizon(x) + 8;
        line(c, x, y, x, y - 33, "#0b1725", 2);
        line(c, x, y - 33, x + 6, y - 33, "#0b1725", 2);
        glow(c, x + 6, y, 54, "#ff9b37", 0.52, 0.25);
        lamp(c, x + 6, y - 33, 2.4);
    }
    return c.canvas;
}

// Project a segmented paraboloid, its rear lattice and feed supports.
// A slow azimuth sweep changes the apparent rim, panel shading and focus.
function dish(c, t) {
    const azimuth = 0.48 + 0.31 * Math.sin(t * 0.09 + 0.35);
    const elevation = 0.64 + 0.08 * Math.sin(t * 0.12);
    const ca = Math.cos(azimuth),
        sa = Math.sin(azimuth);
    const ce = Math.cos(elevation),
        se = Math.sin(elevation);
    const radius = 128,
        depth = 41;
    function project(r, angle, axial) {
        const u = Math.cos(angle) * r,
            v = Math.sin(angle) * r;
        return [1104 + ca * (se * u - ce * axial) + sa * v, 441 - ce * u - se * axial];
    }
    const at = (index, r = radius, z = depth) => project(r, (index * tau) / 48, z);
    const strut = (a, b, color, width) => line(c, ...a, ...b, color, width);
    const pivot = at(0, 0, -16);
    // Truss ring under the reflector.
    for (let i = 0; i < 48; i++) {
        const a = at(i),
            b = at(i + 1);
        const inner = at(i, 86, -6);
        polygon(c, [a, b, at(i + 1, 86, -6), inner], i < 24 ? "#22344a" : "#0a1626");
        strut(inner, a, "#050d18", 2);
        strut(inner, b, "#71869b", 0.85);
        strut(inner, at(i + 1, 86, -6), "#0a1425", 3);
        if (i % 2 === 0) strut(inner, pivot, "#0a1728", 4);
    }
    for (let i = 0; i < 48; i++) {
        const brightness = Math.round(58 + 43 * Math.sin((i * tau) / 48 - 0.72) + 15 * ca);
        const color = "rgb(" + brightness + "," + (brightness + 25) + "," + (brightness + 51) + ")";
        const a = at(i),
            b = at(i + 1);
        polygon(c, [a, b, at(0, 0, depth)], color, color, 0.9);
    }
    for (let i = 0; i < 48; i++) {
        strut(at(i), at(0, 0, depth), "#0d203657", 0.85);
        for (let r = 25; r < radius; r += 23) strut(at(i, r), at(i + 1, r), "#aecbdc50", 0.9);
        strut(at(i), at(i + 1), "#051425", 4);
        strut(at(i, radius, depth + 1), at(i + 1, radius, depth + 1), "#a6cfe1", 1.4);
    }
    const focus = at(0, 0, 132);
    for (const i of [1, 13, 25, 37]) {
        strut(at(i, 121), focus, "#06101c", 3.3);
        strut(at(i, 121), at(0, 0, 119), "#28435a", 1.15);
    }
    strut(at(0, 0, 114), at(0, 0, 140), "#0c1726", 12);
    strut(at(0, 0, 124), at(0, 0, 135), "#253e52", 15);
    spot(c, ...focus, 3, "#688698");
}

// Layers are cached separately to give the slow camera drift parallax.
const stars = surface(2450, 720);
for (let i = 0; i < 3200; i++) {
    const x = range(0, 2450),
        y = range(0, 720);
    const size = 0.2 + random() ** 5 * 1.1;
    stars.globalAlpha = range(0.25, 0.95);
    spot(stars, x, y, size, random() < 0.2 ? "#bbd6ff" : "#fff");
    if (size > 1.18) glow(stars, x, y, 6, "#8dcfff", 0.43);
}
const distant = mountainRange(0);
const near = mountainRange(1);
const terrain = snowfield();
const station = facility();
const snow = Array.from({ length: 750 }, () => ({
    x: random(),
    y: random(),
    size: range(0.38, 1.9),
    phase: range(0, tau),
}));

let width, height, scale, origin, horizonOffset;
let dirty = true;
function resize() {
    const profile = profiles[config.quality];
    const density = Math.min(
        window.devicePixelRatio || 1,
        Math.sqrt(profile.pixels / (innerWidth * innerHeight)),
    );
    width = world.width = Math.round(innerWidth * density);
    height = world.height = Math.round(innerHeight * density);
    sky.width = Math.max(
        1,
        Math.min(width, profile.skyWidth, Math.round((profile.skyWidth * width) / height)),
    );
    sky.height = Math.max(1, Math.round((height * sky.width) / width));
    scale = Math.max(width / 2170, Math.min(width / 1440, height / 850), height / 1290);
    if (width / height < 1) scale = height / 1280;
    const ratio = width / height;
    const target = ratio < 1 ? 0.61 : 0.692;
    origin = width * target - 1100 * scale;
    origin = clamp(origin, width - 1950 * scale, 355 * scale);
    horizonOffset = height * (ratio < 1 ? 0.6 : 0.655) - 590 * scale;
    dirty = true;
}
window.addEventListener("resize", resize);
function drawSnow(t) {
    const count = Math.floor(snow.length * config.snow);
    ctx.save();
    for (let i = 0; i < count; i++) {
        const p = snow[i],
            speed = p.size * 0.019;
        const x = (p.x + t * speed * 0.31 + 0.015 * Math.sin(t * 0.6 + p.phase) + 1) % 1;
        const y = (p.y + t * speed) % 1;
        ctx.globalAlpha = (0.16 + 0.2 * Math.sin(p.phase) ** 2) * (0.3 + 0.7 * y);
        spot(ctx, x * width, y * height, (p.size * height) / 1030, "#e1f4ff");
    }
    ctx.restore();
}

function skyTrails(t) {
    const pass = t % 74;
    const x = width * (0.03 + 0.013 * pass),
        y = height * (0.13 + 0.003 * pass);
    glow(ctx, x, y, 6, "#b7dfff", 0.78);
    spot(ctx, x, y, 1.2, "#fff");
    for (let i = 0; i < 4; i++) {
        const age = (t + 43 - i * 1.35) % 61;
        if (age > 1.2) continue;
        const px = width * (0.58 + i * 0.105 - 0.22 * age);
        const py = height * (0.02 + 0.26 * age);
        const tail = ctx.createLinearGradient(px, py, px + width * 0.11, py - height * 0.13);
        tail.addColorStop(0, "#e0ffff");
        tail.addColorStop(1, "#81ffff00");
        ctx.globalAlpha = Math.sin((age * Math.PI) / 1.2);
        line(ctx, px, py, px + width * 0.11, py - height * 0.13, tail, 1.65);
        glow(ctx, px, py, 8, "#b8ffff", 1);
        ctx.globalAlpha = 1;
    }
}

function paint(t) {
    const dx = config.motion ? Math.sin(t * 0.054) * 21 : 0;
    const dy = config.motion ? Math.sin(t * 0.083) * 5 : 0;
    drawSky(t, dx * 0.32, dy * 0.36);
    ctx.resetTransform();
    ctx.clearRect(0, 0, width, height);
    ctx.globalCompositeOperation = "lighter";
    const sw = Math.max(width / 2450, height / 930);
    ctx.drawImage(stars.canvas, (width - 2450 * sw) / 2 + dx * 0.13, -sw * 30, 2450 * sw, 720 * sw);
    ctx.globalCompositeOperation = "source-over";
    skyTrails(t);
    ctx.setTransform(scale, 0, 0, scale, origin, horizonOffset);
    ctx.drawImage(distant, left + dx * 0.36, 225 + dy * 0.35);
    ctx.drawImage(near, left + dx * 0.64, 225 + dy * 0.64);
    glow(ctx, 650, 540, 700, "#5d94bc", 0.29, 0.115);
    for (let i = 0; i < 42; i++) {
        const x = 246 + noise(i * 8, 3) * 577;
        const y = 550 + noise(i * 13, 1) * 18;
        lamp(ctx, x + dx * 0.73, y + dy * 0.7, 0.32 + noise(i, 5) * 0.51);
    }
    ctx.translate(dx, dy);
    ctx.drawImage(terrain, left, 510);
    ctx.drawImage(station, 610, 180, 1200, 520);
    dish(ctx, t);
    for (const [x, y] of [
        [1344, 390],
        [870, 486],
        [1344, 465],
    ]) {
        const power = 0.24 + 0.76 * Math.max(0, Math.cos(t * 3.1)) ** 8;
        glow(ctx, x, y, 19, "#ff1a12", power);
        spot(ctx, x, y, 2.1, "#ff4139");
    }
    ctx.resetTransform();
    drawSnow(t);
}

// Instrument data is synthetic. The clock uses actual UTC.
const meters = [
    ["magnetic", 4.3, 0.65, 1],
    ["wind", 438, 29, 0],
    ["temp", -18.6, 1.3, 1],
    ["radiation", 127, 13, 0],
];
function reading(i, t) {
    const [id, base, span] = meters[i];
    return (
        base +
        span *
            (0.42 * Math.sin(t * 0.16 + i) +
                0.74 * (noise(t * 0.24, 18 * i) - 0.5) +
                0.6 * (noise(t * 2, 36 * i) - 0.5))
    );
}

function plot(id, values, bars = false) {
    const el = byId(id),
        c = el.getContext("2d");
    const w = (el.width = Math.round(el.clientWidth * 2)),
        h = (el.height = el.clientHeight * 2);
    if (!w || !h) return;
    const tone = getComputedStyle(el.parentElement).getPropertyValue("--tone").trim();
    if (bars) {
        const step = w / values.length;
        values.forEach((value, i) =>
            rect(c, i * step, h * (1 - value), step * 0.61, h * value, tone),
        );
        return;
    }
    const low = Math.min(...values),
        distance = Math.max(...values) - low || 1;
    c.beginPath();
    values.forEach((v, i) =>
        c.lineTo((w * i) / (values.length - 1), h * (0.86 - (0.75 * (v - low)) / distance)),
    );
    c.strokeStyle = tone;
    c.lineWidth = 2.8;
    c.lineJoin = "round";
    c.stroke();
    c.lineTo(w, h);
    c.lineTo(0, h);
    c.closePath();
    const shade = c.createLinearGradient(0, 0, 0, h);
    shade.addColorStop(0, tone + "64");
    shade.addColorStop(1, tone + "00");
    c.fillStyle = shade;
    c.fill();
}
function updateMeters(t) {
    meters.forEach(([id, base, span, digits], i) => {
        byId(id).textContent = reading(i, t).toFixed(digits).replace("-", "−");
        plot(
            id + "Plot",
            Array.from({ length: 46 }, (_, k) => reading(i, t - (45 - k) * 0.41)),
        );
    });
    const signal = Array.from({ length: 72 }, (_, k) => {
        const peak = Math.exp(-((k - 37 - 4 * Math.sin(t * 0.52)) ** 2) / 20);
        return clamp(0.055 + noise(k * 1.46, t * 2) * (0.4 + peak * 0.59) + peak * 0.18);
    });
    plot("spectrum", signal, true);
    const phase = t % 38;
    byId("event").textContent =
        phase < 3
            ? "Signal acquired"
            : phase < 28
              ? "Tracking · 1420.4 MHz"
              : phase < 35
                ? "Scanning spectrum"
                : "Carrier detected";
}

// Ambient audio starts only after a click. No prerecorded samples are loaded.
let audio, master;
function makeAudio() {
    audio = new AudioContext();
    master = audio.createGain();
    master.gain.value = 0;
    master.connect(audio.destination);
    for (const hz of [55, 82.41, 110.11, 164.81, 220.3]) {
        const voice = audio.createOscillator(),
            level = audio.createGain();
        voice.frequency.value = hz;
        level.gain.value = 5 / hz;
        const pulse = audio.createOscillator(),
            amount = audio.createGain();
        pulse.frequency.value = 0.022 + hz * 0.00015;
        amount.gain.value = level.gain.value * 0.77;
        pulse.connect(amount).connect(level.gain);
        pulse.start();
        voice.connect(level).connect(master);
        voice.start();
    }
    const buffer = audio.createBuffer(1, audio.sampleRate * 6, audio.sampleRate);
    const data = buffer.getChannelData(0);
    for (let i = 0; i < data.length; i++) data[i] = Math.random() * 0.6 - 0.3;
    const breeze = audio.createBufferSource(),
        lowpass = audio.createBiquadFilter();
    lowpass.frequency.value = 470;
    breeze.buffer = buffer;
    breeze.loop = true;
    breeze.connect(lowpass).connect(master);
    breeze.start();
}
let audible = false;
function setVolume() {
    if (master)
        master.gain.setTargetAtTime(
            audible && !document.hidden ? config.volume : 0,
            audio.currentTime,
            0.25,
        );
}
async function toggleSound() {
    const control = byId("sound");
    control.disabled = true;
    try {
        if (!audio) makeAudio();
        if (!audible) {
            // Some browsers leave resume() pending when no output device is available.
            await Promise.race([
                audio.resume(),
                new Promise(resolve => setTimeout(resolve, 1800)),
            ]);
            if (audio.state !== "running") {
                notify("Sound paused by browser. Check audio permissions or output.");
                return;
            }
        }
        audible = !audible;
        setVolume();
        byId("sound").setAttribute("aria-pressed", String(audible));
        byId("waves").setAttribute(
            "d",
            audible ? "M16 8Q20 12 16 16M19 5Q26 12 19 19" : "m16 10 5 5m0-5-5 5",
        );
    } catch {
        notify("Audio is unavailable in this browser.");
    } finally {
        control.disabled = false;
    }
}

// Keyboard and touch controls.
let messageTimer;
function notify(message) {
    const box = byId("message");
    box.textContent = message;
    box.hidden = false;
    clearTimeout(messageTimer);
    messageTimer = setTimeout(() => (box.hidden = true), 2600);
}
function settings(open) {
    byId("settings").hidden = !open;
    byId("tune").setAttribute("aria-expanded", String(open));
}
function immersive(active) {
    settings(false);
    document.body.classList.toggle("immersive", active);
    document.querySelector("header").inert = active;
    if (active) notify("Click anywhere or press H to restore instruments");
    else byId("message").hidden = true;
}
function toggleHUD() {
    immersive(!document.body.classList.contains("immersive"));
}
async function fullscreen() {
    if (document.fullscreenElement) {
        await document.exitFullscreen();
        return;
    }
    immersive(true);
    try {
        await document.documentElement.requestFullscreen();
    } catch {
        notify("Clean view · click to restore the instruments");
    }
}
document.addEventListener("fullscreenchange", () => {
    if (!document.fullscreenElement) immersive(false);
});
byId("full").onclick = fullscreen;
byId("sound").onclick = toggleSound;
byId("clean").onclick = toggleHUD;
byId("tune").onclick = () => settings(byId("settings").hidden);
byId("close").onclick = () => settings(false);
document.addEventListener("click", (e) => {
    if (e.target.closest("button,input,select,label,aside")) return;
    if (document.body.classList.contains("immersive")) immersive(false);
    else settings(false);
});

const keys = ["quality", "aurora", "snow", "volume", "motion", "pause"];
function syncControls() {
    for (const key of keys) {
        const input = byId(key);
        if (input.type === "checkbox") input.checked = config[key];
        else input.value = config[key];
    }
}
for (const key of keys) {
    const input = byId(key);
    input.oninput = () => {
        config[key] =
            input.type === "checkbox"
                ? input.checked
                : key === "quality"
                  ? input.value
                  : Number(input.value);
        if (key === "quality") resize();
        if (key === "volume") setVolume();
        dirty = true;
    };
}
byId("reset").onclick = () => {
    Object.assign(config, defaults, { volume: 0.28, pause: false });
    syncControls();
    setVolume();
    resize();
};
window.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
        settings(false);
        immersive(false);
        return;
    }
    if (event.altKey || event.metaKey || event.ctrlKey || event.repeat) return;
    if (event.target.matches("input,select")) return;
    switch (event.key.toLowerCase()) {
        case "m":
            toggleSound();
            break;
        case "s":
            settings(byId("settings").hidden);
            break;
        case "h":
            toggleHUD();
            break;
        case "f":
            fullscreen();
            break;
        case " ":
            if (!event.target.matches("button")) {
                event.preventDefault();
                config.pause = !config.pause;
                syncControls();
                notify(config.pause ? "Scene paused" : "Scene resumed");
            }
            break;
    }
});
document.addEventListener("visibilitychange", setVolume);
function updateClock() {
    byId("clock").textContent = new Date().toISOString().slice(11, 19);
}
updateClock();
setInterval(updateClock, 1000);
syncControls();
resize();

let last = 0,
    elapsed = 0,
    lastPlot = -1;
function animate(now) {
    requestAnimationFrame(animate);
    if (document.hidden) return;
    const gap = now - last;
    if (!dirty && gap < 1000 / profiles[config.quality].fps - 1) return;
    last = now;
    if (!dirty && config.pause) return;
    if (!config.pause) elapsed += Math.min(0.15, gap / 1000);
    paint(elapsed);
    if (dirty || elapsed - lastPlot >= 0.18) {
        updateMeters(elapsed);
        lastPlot = elapsed;
    }
    dirty = false;
}
requestAnimationFrame(animate);

</script>
</body>
</html>
