document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('atmeetly');

    if (!container || document.querySelector('script[src="https://atmeetly.com/widget.js"]')) {
        return;
    }

    const script = document.createElement('script');
    script.src = 'https://atmeetly.com/widget.js';
    script.dataset.user = 'chanovera';
    script.dataset.baseUrl = 'https://atmeetly.com';
    script.dataset.containerId = container.id;
    script.async = true;
    script.addEventListener('error', () => {
        console.error('Unable to load the Atmeetly widget.');
    });

    document.body.appendChild(script);
});

document.addEventListener('DOMContentLoaded', () => {
    const numbers = document.querySelector('[data-stat-cube]');

    if (!numbers) {
        return;
    }

    const scene = numbers.querySelector('.stats-cube-scene');
    const cube = numbers.querySelector('.stats-cube');
    const faceElements = cube?.querySelectorAll('[data-cube-face]');
    const isEnglish = document.querySelector('main[data-language]')?.dataset.language === 'en';

    if (!scene || !cube || faceElements.length !== 6) {
        return;
    }

    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');

    if (!context) {
        console.error('Unable to initialize the biography cube canvas.');
        return;
    }

    canvas.className = 'stats-cube-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    scene.prepend(canvas);

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const BASE_SIZE = 240;
    const HOME_Y = -18;
    const CYCLE = 48000;

    // Face basis vectors (u = texture right, v = texture down, n = outward normal), CSS axes (y down, z toward viewer).
    const faceDefinitions = {
        front: { u: [1, 0, 0], v: [0, 1, 0], n: [0, 0, 1] },
        right: { u: [0, 0, -1], v: [0, 1, 0], n: [1, 0, 0] },
        back: { u: [-1, 0, 0], v: [0, 1, 0], n: [0, 0, -1] },
        left: { u: [0, 0, 1], v: [0, 1, 0], n: [-1, 0, 0] },
        top: { u: [1, 0, 0], v: [0, 0, 1], n: [0, -1, 0] },
        bottom: { u: [1, 0, 0], v: [0, 0, -1], n: [0, 1, 0] },
    };

    // Auto-rotation keyframes taken from the previous CSS animation: [percent, rotateX, rotateY].
    const keyframes = [
        [0, 0, 0], [2, 0, 0],
        [12.5, 0, -72], [14.5, 0, -72],
        [25, 0, -162], [27, 0, -162],
        [37.5, 0, -252], [39.5, 0, -252],
        [50, 0, -342], [52, 0, -342],
        [62.5, -90, -342], [64.5, -90, -342],
        [75, -180, -342], [77, -180, -342],
        [87.5, -270, -342], [89.5, -270, -342],
        [100, -360, -360],
    ];

    const faces = Array.from(faceElements).map((element) => ({
        ...faceDefinitions[element.dataset.cubeFace],
        name: element.dataset.cubeFace,
        number: element.querySelector('.number')?.textContent.trim() || '',
        title: element.querySelector('.title')?.textContent.trim() || '',
        excerpt: element.querySelector('.excerpt')?.textContent.trim() || '',
        numberFont: getComputedStyle(element.querySelector('.number') || element).fontFamily,
        titleFont: getComputedStyle(element.querySelector('.title') || element).fontFamily,
        textFont: getComputedStyle(element.querySelector('.excerpt') || element).fontFamily,
        numberWeight: getComputedStyle(element.querySelector('.number') || element).fontWeight,
        titleWeight: getComputedStyle(element.querySelector('.title') || element).fontWeight,
    }));

    const colorProbe = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const resolveColor = (value, fallback) => {
        if (!colorProbe) {
            return fallback;
        }

        colorProbe.clearRect(0, 0, 1, 1);
        colorProbe.fillStyle = '#000';
        colorProbe.fillStyle = value;
        colorProbe.fillRect(0, 0, 1, 1);
        const [r, g, b, a] = colorProbe.getImageData(0, 0, 1, 1).data;

        return a ? [r, g, b] : fallback;
    };
    const readBaseColor = () => {
        const probe = document.createElement('span');
        probe.style.background = 'var(--button-primary-background)';
        probe.style.display = 'none';
        numbers.appendChild(probe);
        const value = getComputedStyle(probe).backgroundColor;
        probe.remove();

        return resolveColor(value, [0, 80, 179]);
    };
    const mix = (from, to, amount) => from.map((channel, index) => Math.round(channel + (to[index] - channel) * amount));
    const rgb = (color) => `rgb(${color[0]}, ${color[1]}, ${color[2]})`;

    const lightDirection = (() => {
        const light = [-0.35, -0.6, 0.72];
        const length = Math.hypot(...light);

        return light.map((value) => value / length);
    })();

    const rotateX = (p, degrees) => {
        const a = degrees * Math.PI / 180;
        const cos = Math.cos(a);
        const sin = Math.sin(a);

        return [p[0], p[1] * cos - p[2] * sin, p[1] * sin + p[2] * cos];
    };
    const rotateY = (p, degrees) => {
        const a = degrees * Math.PI / 180;
        const cos = Math.cos(a);
        const sin = Math.sin(a);

        return [p[0] * cos + p[2] * sin, p[1], -p[0] * sin + p[2] * cos];
    };

    const state = {
        // Interactive rotation (what the previous CSS applied to .stats-cube).
        targetX: 0,
        targetY: HOME_Y,
        currentX: 0,
        currentY: HOME_Y,
        // Auto rotation (what the previous CSS applied to .stats-cube-orbit).
        autoTime: 0,
    };
    let baseColor = readBaseColor();
    let size = 0;
    let pixelRatio = 1;
    let drag = null;
    let resumeTimer = null;
    let isAutoPaused = false;
    let isVisible = !('IntersectionObserver' in window);
    let frameId = 0;
    let lastTime = 0;

    const ease = (t) => t * t * (3 - 2 * t);
    const getAutoRotation = () => {
        if (reducedMotion.matches) {
            return [0, 0];
        }

        const percent = (state.autoTime % CYCLE) / CYCLE * 100;

        for (let index = 1; index < keyframes.length; index += 1) {
            const [endPercent, endX, endY] = keyframes[index];

            if (percent <= endPercent) {
                const [startPercent, startX, startY] = keyframes[index - 1];
                const t = ease((percent - startPercent) / (endPercent - startPercent));

                return [startX + (endX - startX) * t, startY + (endY - startY) * t];
            }
        }

        return [-360, -360];
    };

    const TEXTURE_SCALE = 2;
    const GRID = 8;

    const wrapText = (ctx, text, maxWidth) => {
        const words = text.split(/\s+/).filter(Boolean);
        const lines = [];
        let line = '';

        words.forEach((word) => {
            const candidate = line ? `${line} ${word}` : word;

            if (line && ctx.measureText(candidate).width > maxWidth) {
                lines.push(line);
                line = word;
            } else {
                line = candidate;
            }
        });

        if (line) {
            lines.push(line);
        }

        return lines;
    };

    // Text-only transparent texture per face; geometry and shading are drawn separately.
    const buildTexture = (face) => {
        const texture = document.createElement('canvas');
        const ctx = texture.getContext('2d');
        const scale = TEXTURE_SCALE;
        const side = BASE_SIZE * scale;

        texture.width = side;
        texture.height = side;

        const padding = 24 * scale;
        const maxWidth = side - padding * 2;
        const numberSize = 40 * scale;
        const titleSize = 16 * scale;
        const textSize = 13.6 * scale;
        const numberFont = `${face.numberWeight} ${numberSize}px ${face.numberFont}`;
        const titleFont = `${face.titleWeight} ${titleSize}px ${face.titleFont}`;
        const textFont = `400 ${textSize}px ${face.textFont}`;

        ctx.fillStyle = '#fff';
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';

        ctx.font = numberFont;
        const numberLines = wrapText(ctx, face.number, maxWidth);
        ctx.font = titleFont;
        const titleLines = wrapText(ctx, face.title, maxWidth);
        ctx.font = textFont;
        const textLines = wrapText(ctx, face.excerpt, maxWidth);

        const gap = 10 * scale;
        const total = numberLines.length * numberSize * 1.15
            + titleLines.length * titleSize * 1.2
            + textLines.length * textSize * 1.45
            + gap * 2;
        let y = (side - total) / 2;

        ctx.font = numberFont;
        numberLines.forEach((line) => {
            ctx.fillText(line, padding, y);
            y += numberSize * 1.15;
        });
        y += gap * .4;

        ctx.font = titleFont;
        titleLines.forEach((line) => {
            ctx.fillText(line, padding, y);
            y += titleSize * 1.2;
        });
        y += gap * 1.6;

        ctx.font = textFont;
        textLines.forEach((line) => {
            ctx.fillText(line, padding, y);
            y += textSize * 1.45;
        });

        return texture;
    };

    const buildTextures = () => {
        faces.forEach((face) => {
            face.texture = buildTexture(face);
        });
    };

    const convexHull = (points) => {
        const sorted = points.slice().sort((a, b) => a[0] - b[0] || a[1] - b[1]);
        const cross = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);
        const build = (list) => {
            const hull = [];

            list.forEach((point) => {
                while (hull.length >= 2 && cross(hull[hull.length - 2], hull[hull.length - 1], point) <= 0) {
                    hull.pop();
                }

                hull.push(point);
            });
            hull.pop();

            return hull;
        };

        return build(sorted).concat(build(sorted.slice().reverse()));
    };

    // Squircle-like rounded polygon: each corner is a cubic with controls pushed toward the vertex.
    const roundedPath = (points, radius) => {
        const count = points.length;
        const along = (from, to, distance) => {
            const length = Math.hypot(to[0] - from[0], to[1] - from[1]) || 1;
            const amount = Math.min(distance, length / 2) / length;

            return [from[0] + (to[0] - from[0]) * amount, from[1] + (to[1] - from[1]) * amount];
        };

        context.beginPath();

        for (let index = 0; index < count; index += 1) {
            const vertex = points[index];
            const entry = along(vertex, points[(index + count - 1) % count], radius);
            const exit = along(vertex, points[(index + 1) % count], radius);
            const c1 = [entry[0] + (vertex[0] - entry[0]) * .78, entry[1] + (vertex[1] - entry[1]) * .78];
            const c2 = [exit[0] + (vertex[0] - exit[0]) * .78, exit[1] + (vertex[1] - exit[1]) * .78];

            if (index === 0) {
                context.moveTo(entry[0], entry[1]);
            } else {
                context.lineTo(entry[0], entry[1]);
            }

            context.bezierCurveTo(c1[0], c1[1], c2[0], c2[1], exit[0], exit[1]);
        }

        context.closePath();
    };

    const draw = () => {
        if (!size) {
            return;
        }

        const [autoX, autoY] = getAutoRotation();
        const cubeSize = Math.min(BASE_SIZE, window.innerWidth * .68);
        const half = cubeSize / 2;
        const cornerRadius = 2.25 * (parseFloat(getComputedStyle(document.documentElement).fontSize) || 16);
        const distance = cubeSize * 3.67;
        const centerX = size / 2;
        const centerY = size / 2;
        const transform = (vector) => rotateX(
            rotateY(rotateX(rotateY(vector, state.currentY), state.currentX), autoY),
            autoX
        );
        const project = (vector) => {
            const factor = distance / (distance - vector[2] * half);

            return [centerX + vector[0] * half * factor, centerY + vector[1] * half * factor];
        };

        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
        context.clearRect(0, 0, size, size);

        // Rounded solid silhouette from the projected cube vertices.
        const vertices = [];

        [-1, 1].forEach((x) => [-1, 1].forEach((y) => [-1, 1].forEach((z) => {
            vertices.push(project(transform([x, y, z])));
        })));

        roundedPath(convexHull(vertices), cornerRadius);
        context.fillStyle = rgb(mix(baseColor, [0, 0, 0], .22));
        context.fill();
        context.save();
        context.clip();

        faces.forEach((face) => {
            const n = transform(face.n);
            const u = transform(face.u);
            const v = transform(face.v);
            const center = [n[0], n[1], n[2]];
            const at = (a, b) => project([
                center[0] + u[0] * a + v[0] * b,
                center[1] + u[1] * a + v[1] * b,
                center[2] + u[2] * a + v[2] * b,
            ]);
            // Corners in texture order: top-left, top-right, bottom-right, bottom-left.
            const corner = [at(-1, -1), at(1, -1), at(1, 1), at(-1, 1)];
            const winding = (corner[1][0] - corner[0][0]) * (corner[3][1] - corner[0][1])
                - (corner[1][1] - corner[0][1]) * (corner[3][0] - corner[0][0]);

            if (winding <= 0) {
                return;
            }

            const brightness = n[0] * lightDirection[0] + n[1] * lightDirection[1] + n[2] * lightDirection[2] - .45;
            const color = brightness >= 0
                ? mix(baseColor, [255, 255, 255], Math.min(brightness * .3, .2))
                : mix(baseColor, [0, 0, 0], Math.min(-brightness * .55, .45));

            // Face outline with rounded corners, so the three faces meeting at a vertex leave a rounded notch.
            const radius = Math.min(cornerRadius / half, .9);
            const outline = [];

            [[1, 1, 0], [-1, 1, 90], [-1, -1, 180], [1, -1, 270]].forEach(([sx, sy, start]) => {
                for (let k = 0; k <= 10; k += 1) {
                    const angle = (start + 90 * k / 10) * Math.PI / 180;
                    const cos = Math.cos(angle);
                    const sin = Math.sin(angle);

                    // Superellipse (exponent 4) corner, matching CSS corner-shape: squircle.
                    outline.push(at(
                        sx * (1 - radius) + Math.sign(cos) * Math.abs(cos) ** .5 * radius,
                        sy * (1 - radius) + Math.sign(sin) * Math.abs(sin) ** .5 * radius
                    ));
                }
            });

            const tracePath = () => {
                context.beginPath();
                outline.forEach((p, index) => (index ? context.lineTo(p[0], p[1]) : context.moveTo(p[0], p[1])));
                context.closePath();
            };

            tracePath();
            context.fillStyle = rgb(color);
            context.fill();
            context.strokeStyle = rgb(color);
            context.lineWidth = 1;
            context.stroke();

            // Perspective-correct text: textured grid of small affine triangles.
            const { texture } = face;
            const side = texture.width;
            const step = side / GRID;
            const grid = [];

            for (let j = 0; j <= GRID; j += 1) {
                grid[j] = [];

                for (let i = 0; i <= GRID; i += 1) {
                    grid[j][i] = at(-1 + 2 * i / GRID, -1 + 2 * j / GRID);
                }
            }

            const mapTriangle = (a, b, c, sa, sb, sc) => {
                // Maps texture points sa,sb,sc to screen points a,b,c.
                const det = (sb[0] - sa[0]) * (sc[1] - sa[1]) - (sc[0] - sa[0]) * (sb[1] - sa[1]);
                const m11 = ((b[0] - a[0]) * (sc[1] - sa[1]) - (c[0] - a[0]) * (sb[1] - sa[1])) / det;
                const m12 = ((b[1] - a[1]) * (sc[1] - sa[1]) - (c[1] - a[1]) * (sb[1] - sa[1])) / det;
                const m21 = ((c[0] - a[0]) * (sb[0] - sa[0]) - (b[0] - a[0]) * (sc[0] - sa[0])) / det;
                const m22 = ((c[1] - a[1]) * (sb[0] - sa[0]) - (b[1] - a[1]) * (sc[0] - sa[0])) / det;
                const e = a[0] - m11 * sa[0] - m21 * sa[1];
                const f = a[1] - m12 * sa[0] - m22 * sa[1];

                context.save();
                context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
                context.beginPath();
                [a, b, c].forEach((p, index) => (index ? context.lineTo(p[0], p[1]) : context.moveTo(p[0], p[1])));
                context.closePath();
                context.clip();
                context.setTransform(pixelRatio * m11, pixelRatio * m12, pixelRatio * m21, pixelRatio * m22, pixelRatio * e, pixelRatio * f);
                context.drawImage(texture, 0, 0);
                context.restore();
            };

            for (let j = 0; j < GRID; j += 1) {
                for (let i = 0; i < GRID; i += 1) {
                    const x0 = i * step;
                    const y0 = j * step;
                    const p00 = grid[j][i];
                    const p10 = grid[j][i + 1];
                    const p01 = grid[j + 1][i];
                    const p11 = grid[j + 1][i + 1];

                    mapTriangle(p00, p10, p01, [x0, y0], [x0 + step, y0], [x0, y0 + step]);
                    mapTriangle(p11, p01, p10, [x0 + step, y0 + step], [x0, y0 + step], [x0 + step, y0]);
                }
            }

            tracePath();
            context.strokeStyle = 'rgba(0, 0, 0, .2)';
            context.lineWidth = 1.5;
            context.stroke();
        });

        context.restore();
    };

    const shouldAnimate = () => isVisible && !document.hidden;

    const tick = (time) => {
        frameId = 0;
        const delta = lastTime ? Math.min(time - lastTime, 100) : 0;
        lastTime = time;

        if (!drag) {
            const follow = 1 - Math.exp(-delta / 110);

            state.currentX += (state.targetX - state.currentX) * follow;
            state.currentY += (state.targetY - state.currentY) * follow;
        }

        if (!drag && !isAutoPaused && !reducedMotion.matches) {
            state.autoTime += delta;
        }

        draw();

        if (shouldAnimate()) {
            frameId = requestAnimationFrame(tick);
        }
    };

    const start = () => {
        lastTime = 0;

        if (shouldAnimate() && !frameId) {
            frameId = requestAnimationFrame(tick);
        }
    };
    const stop = () => {
        if (frameId) {
            cancelAnimationFrame(frameId);
            frameId = 0;
        }
    };

    const resize = () => {
        const bounds = scene.getBoundingClientRect();

        size = Math.round(bounds.width * 1.3);
        pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(size * pixelRatio);
        canvas.height = Math.round(size * pixelRatio);
        draw();
    };

    const pauseAutoRotation = () => {
        isAutoPaused = true;
        window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(() => {
            isAutoPaused = false;
            resumeTimer = null;
        }, 1400);
    };

    scene.tabIndex = 0;
    scene.setAttribute('role', 'group');
    scene.setAttribute(
        'aria-label',
        isEnglish
            ? 'Interactive six-sided data cube. Use the arrow keys to rotate it.'
            : 'Cubo interactivo con seis datos. Usa las flechas del teclado para girarlo.'
    );
    numbers.classList.add('is-cube');
    buildTextures();
    resize();

    if ('ResizeObserver' in window) {
        new ResizeObserver(resize).observe(scene);
    } else {
        window.addEventListener('resize', resize, { passive: true });
    }

    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            isVisible = entries.some((entry) => entry.isIntersecting);
            isVisible ? start() : stop();
        }).observe(scene);
    } else {
        start();
    }

    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    reducedMotion.addEventListener('change', () => draw());

    if (document.fonts?.ready) {
        document.fonts.ready.then(() => {
            baseColor = readBaseColor();
            buildTextures();
            draw();
        });
    }

    scene.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        window.clearTimeout(resumeTimer);
        resumeTimer = null;
        isAutoPaused = false;
        drag = {
            pointerId: event.pointerId,
            startX: event.clientX,
            startY: event.clientY,
            rotationX: state.currentX,
            rotationY: state.currentY,
        };
        numbers.classList.add('is-dragging');
        scene.setPointerCapture(event.pointerId);
    });

    scene.addEventListener('pointermove', (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        state.targetY = state.currentY = drag.rotationY + (event.clientX - drag.startX) * .7;
        state.targetX = state.currentX = drag.rotationX - (event.clientY - drag.startY) * .7;
        draw();
    });

    const stopDragging = (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        drag = null;
        numbers.classList.remove('is-dragging');
        pauseAutoRotation();
    };

    scene.addEventListener('pointerup', stopDragging);
    scene.addEventListener('pointercancel', stopDragging);
    scene.addEventListener('lostpointercapture', stopDragging);

    scene.addEventListener('keydown', (event) => {
        const step = 15;

        switch (event.key) {
            case 'ArrowLeft':
                state.targetY -= step;
                break;
            case 'ArrowRight':
                state.targetY += step;
                break;
            case 'ArrowUp':
                state.targetX += step;
                break;
            case 'ArrowDown':
                state.targetX -= step;
                break;
            case 'Home':
                state.targetX = 0;
                state.targetY = HOME_Y;
                break;
            default:
                return;
        }

        event.preventDefault();
        pauseAutoRotation();
        start();

        if (reducedMotion.matches || !shouldAnimate()) {
            state.currentX = state.targetX;
            state.currentY = state.targetY;
            draw();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.querySelector('[data-voice-pulses]');

    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const context = canvas.getContext('2d');
    const decoration = canvas.parentElement;

    if (!context || !decoration) {
        console.error('Unable to initialize the hero voice-pulse canvas.');
        return;
    }

    const styles = getComputedStyle(decoration);
    const accent = styles.getPropertyValue('--color-primary-accent').trim();
    const accentLight = styles.getPropertyValue('--color-primary-accent-light').trim();

    if (!accent || !accentLight) {
        console.error('Hero voice-pulse colors are missing from the theme palette.');
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const desktopViewport = window.matchMedia('(min-width: 768px)');
    const hasIntersectionObserver = 'IntersectionObserver' in window;
    let width = 0;
    let height = 0;
    let frameId = 0;
    let isVisible = !hasIntersectionObserver;

    const getEnvelope = (progress) => (
        0.08 + 0.92 * Math.pow(Math.sin(Math.PI * progress), 1.35)
    );

    const draw = (time = 0) => {
        if (!width || !height || !desktopViewport.matches) {
            return;
        }

        context.clearRect(0, 0, width, height);

        const startX = 0;
        const endX = width;
        const centerY = height * 0.52;
        const amplitude = Math.min(38, height * 0.06);
        const colors = [accent, accentLight];

        colors.forEach((color, layer) => {
            context.beginPath();

            for (let x = startX; x <= endX; x += 2) {
                const progress = (x - startX) / (endX - startX);
                const envelope = getEnvelope(progress);
                const modulation = 0.68 + 0.32 * Math.sin(time * 0.0011 + layer * 1.3);
                const carrier = (
                    Math.sin(progress * 120 - time * 0.0045 + layer * 0.85) * 0.58
                    + Math.sin(progress * 69 + time * 0.003 + layer * 1.7) * 0.27
                    + Math.sin(progress * 197 - time * 0.0022) * 0.15
                );
                const y = centerY + carrier * amplitude * envelope * modulation + (layer ? 3 : -3);

                if (x === startX) {
                    context.moveTo(x, y);
                } else {
                    context.lineTo(x, y);
                }
            }

            context.globalAlpha = layer ? 0.34 : 0.52;
            context.strokeStyle = color;
            context.lineWidth = layer ? 1.2 : 1.8;
            context.stroke();
        });

        context.fillStyle = accent;
        for (let x = startX; x < endX; x += 7) {
            const progress = (x - startX) / (endX - startX);
            const envelope = getEnvelope(progress);
            const pulse = 0.55 + 0.45 * Math.abs(Math.sin(time * 0.002));
            const barHeight = 2 + amplitude * envelope * pulse * 0.35;

            context.globalAlpha = 0.16 + envelope * 0.18;
            context.fillRect(x, centerY - barHeight / 2, 1.5, barHeight);
        }

        context.globalAlpha = 1;
    };

    const resize = () => {
        if (!desktopViewport.matches) {
            width = 0;
            height = 0;
            canvas.width = 0;
            canvas.height = 0;
            return;
        }

        const bounds = canvas.getBoundingClientRect();
        const pixelRatio = Math.min(window.devicePixelRatio || 1, 2);

        width = bounds.width;
        height = bounds.height;
        canvas.width = Math.round(width * pixelRatio);
        canvas.height = Math.round(height * pixelRatio);
        context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
        draw(reducedMotion.matches ? 0 : performance.now());
    };

    const shouldAnimate = () => (
        isVisible
        && !document.hidden
        && desktopViewport.matches
        && !reducedMotion.matches
    );

    const stop = () => {
        if (frameId) {
            cancelAnimationFrame(frameId);
            frameId = 0;
        }
    };

    const animate = (time) => {
        frameId = 0;
        draw(time);

        if (shouldAnimate()) {
            frameId = requestAnimationFrame(animate);
        }
    };

    const start = () => {
        if (!desktopViewport.matches) {
            stop();
        } else if (reducedMotion.matches) {
            stop();
            draw(0);
        } else if (shouldAnimate() && !frameId) {
            frameId = requestAnimationFrame(animate);
        }
    };

    resize();

    if ('ResizeObserver' in window) {
        new ResizeObserver(resize).observe(decoration);
    } else {
        window.addEventListener('resize', resize, { passive: true });
    }

    if (hasIntersectionObserver) {
        const observer = new IntersectionObserver((entries) => {
            isVisible = entries.some((entry) => entry.isIntersecting);

            if (isVisible) {
                start();
            } else {
                stop();
            }
        });
        observer.observe(canvas);
    } else {
        start();
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    reducedMotion.addEventListener('change', start);
    desktopViewport.addEventListener('change', () => {
        resize();
        start();
    });
});

// Pause infinite CSS animations while their element is outside the viewport.
document.addEventListener('DOMContentLoaded', () => {
    const targets = document.querySelectorAll('.blog-pulse-origin');

    if (!targets.length || !('IntersectionObserver' in window)) {
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            entry.target.classList.toggle('is-offscreen', !entry.isIntersecting);
        });
    }, { rootMargin: '80px' });

    targets.forEach((target) => {
        target.classList.add('is-offscreen');
        observer.observe(target);
    });
});

document.addEventListener('DOMContentLoaded', () => {
    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
        || !('IntersectionObserver' in window)
    ) {
        return;
    }

    const selectors = [
        '#main-header .site-brand',
        '#main-header .main-navigation li',
        '#main-header .header-actions > *',
        '#main-header .stories-custom-searchform',
        '#hero .presentation > .block-title',
        '#hero .presentation > .subtitle',
        '#hero .buttons > a',
        '#hero .picture-wrapper',
        '#biography .info > *',
        '#biography .numbers',
        '#services .title-wrapper > *',
        '#services .card',
        '#testimonies .title-wrapper > *',
        '#testimonies .testimonial-card',
        '#blog .content > header > *',
        '#blog .content > div > .post',
        '#blog .content > div > .tags',
        '#blog .content > div > .blog-all-posts',
        '#blog .youtube-player',
        '#blog .youtube-video-list > li',
        '#blog .youtube-pagination > *',
        '#blog .youtube-feed-message',
        '#contact .content',
        '#cta .content > div:first-child > *',
        '#cta .ce-contact__details > *',
        '#main-footer .middle-footer .about > :not(.social)',
        '#main-footer .social li',
        '#main-footer .other-links .group-links > .title-section',
        '#main-footer .other-links .group-links nav li',
    ];
    const elements = new Set();

    selectors.forEach((selector) => {
        document.querySelectorAll(selector).forEach((element, index) => {
            if (elements.has(element)) {
                return;
            }

            elements.add(element);
            element.style.setProperty('--ce-entry-delay', `${Math.min(index, 4) * 55}ms`);
        });
    });

    if (!elements.size) {
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-entry-visible');
            currentObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -32px 0px',
    });

    elements.forEach((element) => {
        element.classList.add('ce-entry-reveal');
        observer.observe(element);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const lightbox = document.getElementById('front-page-lightbox');
    if (!lightbox) return;

    document.body.appendChild(lightbox);

    const title = document.getElementById('front-page-lightbox-title');
    const body = lightbox.querySelector('.front-page-lightbox-body');
    const closeButton = lightbox.querySelector('.front-page-lightbox-close');
    const panes = Array.from(lightbox.querySelectorAll('.front-page-lightbox-pane'));
    let previousActiveElement = null;
    let savedScrollY = 0;
    let previousBodyTop = '';
    let previousBodyPaddingRight = '';

    function openLightbox(paneId, trigger) {
        const activePane = panes.find(function (pane) {
            return pane.dataset.pane === paneId;
        });

        if (!activePane || lightbox.classList.contains('active')) return;

        previousActiveElement = trigger || document.activeElement;
        savedScrollY = window.scrollY || window.pageYOffset || 0;
        previousBodyTop = document.body.style.top;
        previousBodyPaddingRight = document.body.style.paddingRight;

        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = scrollbarWidth + 'px';
        }

        document.body.style.top = '-' + savedScrollY + 'px';
        document.documentElement.classList.add('front-page-lightbox-open');
        document.body.classList.add('front-page-lightbox-open');

        panes.forEach(function (pane) {
            pane.hidden = pane !== activePane;
        });
        title.textContent = activePane.dataset.title || '';
        lightbox.classList.add('active');
        lightbox.setAttribute('aria-hidden', 'false');
        body.scrollTop = 0;
        closeButton.focus();
    }

    function closeLightbox() {
        if (!lightbox.classList.contains('active')) return;

        lightbox.classList.remove('active');
        lightbox.setAttribute('aria-hidden', 'true');
        document.documentElement.classList.remove('front-page-lightbox-open');
        document.body.classList.remove('front-page-lightbox-open');
        document.body.style.top = previousBodyTop;
        document.body.style.paddingRight = previousBodyPaddingRight;
        window.scrollTo(0, savedScrollY);

        if (previousActiveElement && typeof previousActiveElement.focus === 'function') {
            previousActiveElement.focus();
        }
    }

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-open-lightbox]');
        if (trigger) {
            const paneId = trigger.getAttribute('data-open-lightbox');
            if (panes.some(function (pane) { return pane.dataset.pane === paneId; })) {
                event.preventDefault();
                openLightbox(paneId, trigger);
            }
            return;
        }

        if (event.target.closest('[data-close-lightbox]')) {
            event.preventDefault();
            closeLightbox();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (!lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            closeLightbox();
            return;
        }

        if (event.key !== 'Tab') return;

        const focusableElements = Array.from(lightbox.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )).filter(function (element) {
            return !element.hidden;
        });
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        if (!firstElement || !lastElement) {
            event.preventDefault();
        } else if (event.shiftKey && document.activeElement === firstElement) {
            event.preventDefault();
            lastElement.focus();
        } else if (!event.shiftKey && document.activeElement === lastElement) {
            event.preventDefault();
            firstElement.focus();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.getElementById('front-page-lightbox');
    const articles = document.querySelectorAll('.lightbox-article[data-slideshow]');

    if (!lightbox || !articles.length) {
        return;
    }

    const isEnglish = document.querySelector('main[data-language]')?.dataset.language === 'en';
    const labels = isEnglish
        ? { previous: 'Previous slide', next: 'Next slide', goTo: 'Go to slide', slides: 'Slides' }
        : { previous: 'Diapositiva anterior', next: 'Siguiente diapositiva', goTo: 'Ir a la diapositiva', slides: 'Presentación' };
    const arrow = (direction) => `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${direction === 'prev' ? 'M15 18l-6-6 6-6' : 'M9 6l6 6-6 6'}"/></svg>`;
    const slideshows = [];

    articles.forEach((article) => {
        const items = Array.from(article.children).filter((node) => node.textContent.trim() !== '' || node.querySelector('img'));

        if (!items.length) {
            return;
        }

        const isSingleSlide = items.length === 1;
        const pane = article.closest('.front-page-lightbox-pane');
        const stage = document.createElement('div');
        const controls = document.createElement('div');
        const previous = document.createElement('button');
        const next = document.createElement('button');
        const dots = document.createElement('div');
        const counter = document.createElement('span');
        const progress = document.createElement('div');
        const slides = items.map((item, index) => {
            const slide = document.createElement('div');

            slide.className = 'lightbox-slide';
            slide.setAttribute('role', 'group');
            slide.setAttribute('aria-roledescription', 'slide');
            slide.setAttribute('aria-label', `${index + 1} / ${items.length}`);
            slide.append(item);
            stage.append(slide);

            return slide;
        });
        const dotButtons = slides.map((_, index) => {
            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'lightbox-slideshow-dot';
            dot.setAttribute('aria-label', `${labels.goTo} ${index + 1}`);
            dot.addEventListener('click', () => show(index));
            dots.append(dot);

            return dot;
        });
        let current = 0;
        let direction = 1;

        function show(index) {
            if (index < 0 || index >= slides.length) {
                return;
            }

            direction = index >= current ? 1 : -1;
            current = index;
            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === current;

                slide.classList.toggle('is-active', isActive);
                slide.classList.toggle('is-before', slideIndex < current);
                slide.classList.toggle('is-after', slideIndex > current);
                slide.setAttribute('aria-hidden', String(!isActive));
                slide.inert = !isActive;
            });
            dotButtons.forEach((dot, dotIndex) => {
                dot.classList.toggle('is-active', dotIndex === current);
                dot.toggleAttribute('aria-current', dotIndex === current);
            });
            counter.textContent = `${current + 1} / ${slides.length}`;
            progress.style.setProperty('--slideshow-progress', String((current + 1) / slides.length));
            previous.disabled = current === 0;
            next.disabled = current === slides.length - 1;
            slides[current].scrollTop = 0;
        }

        article.classList.add('is-slideshow');
        article.classList.toggle('is-single-slide', isSingleSlide);
        stage.className = 'lightbox-slides';
        stage.setAttribute('aria-live', 'polite');
        controls.className = 'lightbox-slideshow-controls';
        controls.setAttribute('role', 'group');
        controls.setAttribute('aria-label', labels.slides);
        previous.type = next.type = 'button';
        previous.className = 'lightbox-slideshow-button';
        next.className = 'lightbox-slideshow-button';
        previous.innerHTML = arrow('prev');
        next.innerHTML = arrow('next');
        previous.setAttribute('aria-label', labels.previous);
        next.setAttribute('aria-label', labels.next);
        dots.className = 'lightbox-slideshow-dots';
        counter.className = 'lightbox-slideshow-counter';
        progress.className = 'lightbox-slideshow-progress';
        progress.setAttribute('aria-hidden', 'true');
        previous.addEventListener('click', () => show(current - 1));
        next.addEventListener('click', () => show(current + 1));
        controls.append(previous, dots, counter, next);
        article.replaceChildren(progress, stage, controls);
        show(0);

        // Touch swipe.
        let touchStart = null;

        stage.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'touch') {
                touchStart = { x: event.clientX, y: event.clientY };
            }
        });
        stage.addEventListener('pointerup', (event) => {
            if (!touchStart) {
                return;
            }

            const deltaX = event.clientX - touchStart.x;
            const deltaY = event.clientY - touchStart.y;

            touchStart = null;

            if (Math.abs(deltaX) > 50 && Math.abs(deltaX) > Math.abs(deltaY) * 1.5) {
                show(current + (deltaX < 0 ? 1 : -1));
            }
        });
        stage.addEventListener('pointercancel', () => {
            touchStart = null;
        });

        if (!isSingleSlide) {
            slideshows.push({ pane, show, step: (amount) => show(current + amount), reset: () => show(0), controls });
        }
    });

    if (!slideshows.length) {
        return;
    }

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open-lightbox]');

        if (!trigger) {
            return;
        }

        window.setTimeout(() => {
            slideshows.forEach((slideshow) => {
                if (slideshow.pane && !slideshow.pane.hidden) {
                    slideshow.reset();
                }
            });
        }, 0);
    });

    document.addEventListener('keydown', (event) => {
        if (!lightbox.classList.contains('active') || event.altKey || event.ctrlKey || event.metaKey) {
            return;
        }

        const active = slideshows.find((slideshow) => slideshow.pane && !slideshow.pane.hidden);

        if (!active) {
            return;
        }

        const keys = { ArrowRight: 1, ArrowLeft: -1, PageDown: 1, PageUp: -1 };

        if (event.key in keys) {
            event.preventDefault();
            active.step(keys[event.key]);
        } else if (event.key === ' ' && !event.target.closest('button, a')) {
            event.preventDefault();
            active.step(event.shiftKey ? -1 : 1);
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const browser = document.querySelector('[data-youtube-video-browser]');

    if (!browser) {
        return;
    }

    const player = browser.querySelector('.youtube-player');
    const videoList = browser.querySelector('.youtube-video-list');
    const pagination = browser.querySelector('.youtube-pagination');
    const status = browser.querySelector('.youtube-ajax-status');
    const isEnglish = document.querySelector('main[data-language]')?.dataset.language === 'en';
    const ajaxConfig = {
        ajaxUrl: browser.dataset.ajaxUrl,
        nonce: browser.dataset.ajaxNonce,
        pageId: browser.dataset.pageId,
    };
    const titleTranslations = JSON.parse(browser.dataset.titleTranslations || '{}');

    if (!player || !videoList || !pagination || !status) {
        return;
    }

    let activeRequest = null;
    const translateError = (message) => {
        if (!isEnglish) {
            return message;
        }

        const translations = {
            'La página o el canal de videos no está disponible.': 'The page or video channel is unavailable.',
            'La solicitud de videos expiró. Recarga la página e inténtalo de nuevo.': 'The video request expired. Reload the page and try again.',
            'No se pudieron cargar los videos. Inténtalo de nuevo.': 'Unable to load videos. Please try again.',
        };

        return translations[message] || message;
    };

    const isModifiedClick = (event) => (
        event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey
    );

    const getLocalizedTitle = (video) => {
        const translation = titleTranslations[video.id];
        return typeof translation === 'string' && translation.trim() ? translation : video.title;
    };

    const getPageUrl = (page, videoId = '') => {
        const url = new URL(window.location.href);

        url.searchParams.delete('youtube_page');
        url.searchParams.delete('youtube_video');

        if (page > 1) {
            url.searchParams.set('youtube_page', String(page));
        }

        if (videoId) {
            url.searchParams.set('youtube_video', videoId);
        }

        url.hash = 'youtube-videos';
        return url.href;
    };

    const showPoster = (video) => {
        const poster = document.createElement('a');
        poster.className = 'youtube-player-poster is-entering';
        poster.href = video.url;
        poster.target = '_blank';
        poster.rel = 'noopener noreferrer';
        poster.dataset.videoId = video.id;
        poster.dataset.videoTitle = video.title;
        poster.dataset.videoThumbnail = video.thumbnail;
        poster.setAttribute('aria-label', `${isEnglish ? 'Play video: ' : 'Reproducir video: '}${video.title}`);

        const image = document.createElement('img');
        image.src = video.thumbnail;
        image.alt = '';
        image.width = 480;
        image.height = 360;
        image.decoding = 'async';

        const playIcon = document.createElement('span');
        playIcon.className = 'youtube-play-icon';
        playIcon.setAttribute('aria-hidden', 'true');

        poster.append(image, playIcon);
        player.replaceChildren(poster);
    };

    const renderPage = (data) => {
        browser.dataset.currentPage = String(data.page);

        if (!data.videos.length) {
            player.replaceChildren();
            videoList.replaceChildren();
            pagination.replaceChildren();
            pagination.hidden = true;
            status.classList.remove('error');
            status.textContent = isEnglish ? 'No videos are available right now.' : 'No hay videos disponibles en este momento.';
            status.hidden = false;
            return;
        }

        const selectedVideo = data.videos.find((video) => video.id === data.selectedVideoId) || data.videos[0];

        showPoster({
            id: selectedVideo.id,
            title: getLocalizedTitle(selectedVideo),
            url: `https://www.youtube.com/watch?v=${encodeURIComponent(selectedVideo.id)}`,
            thumbnail: selectedVideo.thumbnail,
        });

        const videoItems = data.videos.map((video, index) => {
            const isSelected = video.id === selectedVideo.id;
            const title = getLocalizedTitle(video);
            const item = document.createElement('li');
            item.className = `youtube-video is-entering${isSelected ? ' selected' : ''}`;
            item.style.setProperty('--youtube-entry-delay', `${index * 45}ms`);

            const link = document.createElement('a');
            link.className = 'youtube-video-select';
            link.href = getPageUrl(data.page, video.id);
            link.dataset.videoId = video.id;
            link.dataset.videoTitle = title;
            link.dataset.videoUrl = `https://www.youtube.com/watch?v=${encodeURIComponent(video.id)}`;
            link.dataset.videoThumbnail = video.thumbnail;
            link.textContent = title;

            if (isSelected) {
                link.setAttribute('aria-current', 'true');
            }

            item.append(link);
            return item;
        });

        videoList.replaceChildren(...videoItems);
        pagination.replaceChildren();
        pagination.hidden = data.totalPages <= 1;

        for (let page = 1; page <= data.totalPages; page += 1) {
            if (page === data.page) {
                const currentPage = document.createElement('span');
                currentPage.className = 'youtube-page current';
                currentPage.setAttribute('aria-current', 'page');
                currentPage.tabIndex = -1;
                currentPage.textContent = String(page);
                pagination.append(currentPage);
                continue;
            }

            const pageLink = document.createElement('a');
            pageLink.className = 'youtube-page';
            pageLink.href = getPageUrl(page);
            pageLink.setAttribute('aria-label', isEnglish ? `Go to video page ${page}` : `Ir a la página ${page} de videos`);
            pageLink.textContent = String(page);
            pagination.append(pageLink);
        }

        status.classList.remove('error');
        status.textContent = '';
        status.hidden = true;
    };

    const loadPage = async (page, { updateHistory = true, videoId = '' } = {}) => {
        if (!ajaxConfig?.ajaxUrl || !ajaxConfig?.nonce) {
            return;
        }

        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;

        browser.setAttribute('aria-busy', 'true');
        status.classList.remove('error');
        status.textContent = '';
        status.hidden = true;

        const body = new URLSearchParams({
            action: 'carolinaeslava_youtube_page',
            nonce: ajaxConfig.nonce,
            page_id: ajaxConfig.pageId,
            page: String(page),
            video_id: videoId,
        });

        try {
            const response = await fetch(ajaxConfig.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                },
                body,
                signal: request.signal,
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(translateError(result.data?.message || 'No se pudieron cargar los videos. Inténtalo de nuevo.'));
            }

            renderPage(result.data);

            if (updateHistory) {
                const url = getPageUrl(result.data.page, result.data.selectedVideoId);
                window.history.pushState({ youtubePage: result.data.page }, '', url);
                pagination.querySelector('.youtube-page.current')?.focus({ preventScroll: true });
            }
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('No se pudo actualizar la paginación de YouTube:', error);
            status.classList.add('error');
            status.textContent = translateError(error.message || 'No se pudieron cargar los videos. Inténtalo de nuevo.');
            status.hidden = false;
        } finally {
            if (activeRequest === request) {
                activeRequest = null;
                browser.removeAttribute('aria-busy');
            }
        }
    };

    browser.addEventListener('click', (event) => {
        const titleLink = event.target.closest('.youtube-video-select');

        if (titleLink && browser.contains(titleLink)) {
            if (isModifiedClick(event)) {
                return;
            }

            event.preventDefault();
            activeRequest?.abort();
            activeRequest = null;
            browser.removeAttribute('aria-busy');
            status.hidden = true;

            showPoster({
                id: titleLink.dataset.videoId,
                title: titleLink.dataset.videoTitle,
                url: titleLink.dataset.videoUrl,
                thumbnail: titleLink.dataset.videoThumbnail,
            });

            browser.querySelectorAll('.youtube-video').forEach((item) => {
                const isSelected = item.contains(titleLink);
                const selectedLink = item.querySelector('.youtube-video-select');

                item.classList.toggle('selected', isSelected);

                if (isSelected) {
                    selectedLink.setAttribute('aria-current', 'true');
                } else {
                    selectedLink.removeAttribute('aria-current');
                }
            });

            window.history.replaceState(window.history.state, '', titleLink.href);
            return;
        }

        const poster = event.target.closest('.youtube-player-poster');

        if (poster && browser.contains(poster)) {
            if (isModifiedClick(event)) {
                return;
            }

            event.preventDefault();

            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(poster.dataset.videoId)}?rel=0&autoplay=1`;
            iframe.title = `Video de YouTube: ${poster.dataset.videoTitle}`;
            iframe.loading = 'lazy';
            iframe.referrerPolicy = 'strict-origin-when-cross-origin';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            player.replaceChildren(iframe);
            return;
        }

        const paginationLink = event.target.closest('.youtube-page');

        if (
            !paginationLink
            || !browser.contains(paginationLink)
            || paginationLink.tagName !== 'A'
            || isModifiedClick(event)
            || !ajaxConfig?.ajaxUrl
            || !ajaxConfig?.nonce
        ) {
            return;
        }

        event.preventDefault();
        const pageUrl = new URL(paginationLink.href);
        const page = Number(pageUrl.searchParams.get('youtube_page') || 1);
        const videoId = pageUrl.searchParams.get('youtube_video') || '';

        loadPage(page, { videoId });
    });

    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        const page = Number(url.searchParams.get('youtube_page') || 1);
        const videoId = url.searchParams.get('youtube_video') || '';

        loadPage(page, { updateHistory: false, videoId });
    });
});
