(() => {
  const canvas = document.querySelector('canvas.holiday-snow');
  if (!canvas || typeof window.requestAnimationFrame !== 'function') return;

  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const reducedCapacity = (navigator.deviceMemory && navigator.deviceMemory <= 2) ||
    (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2);

  const settings = {
    counts: { phone: 105, tablet: 195, desktop: 350 },
    maxPixelRatio: 1.5,
    maxPixels: 3000000,
    minQuality: 0.55,
    wind: 5,
    exposure: 0.025,
  };

  // Depth slots out of 20: distribution, apparent diameter, projected fall speed and opacity.
  const layers = [
    { slots: 8, size: [0.4, 1.2], speed: [10, 20], opacity: [0.22, 0.56], softness: 0.16 },
    { slots: 15, size: [1, 2.5], speed: [18, 33], opacity: [0.27, 0.67], softness: 0.08 },
    { slots: 19, size: [2.5, 4.5], speed: [30, 51], opacity: [0.23, 0.59], softness: 0.30 },
    { slots: 20, size: [4.5, 9], speed: [46, 65], opacity: [0.15, 0.36], softness: 0.64 },
  ];

  const tile = 32;
  const shapes = 6;
  const margin = 24;
  const tau = 2 * Math.PI;
  const random = (min, max) => min + Math.random() * (max - min);
  const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
  const mix = (a, b, fraction) => a + (b - a) * fraction;
  const smooth = value => value * value * (3 - 2 * value);

  let context;
  let atlas;
  let width = 0;
  let height = 0;
  let pixelRatio = 1;
  let baseCount = 0;
  let activeCount = 0;
  let frame = null;
  let lastFrame = null;
  let elapsed = random(0, 100);
  let quality = reducedCapacity ? 0.72 : 1;
  let frameAverage = 16.7;
  let qualitySample = 0;
  let resizePending = true;
  const particles = [];

  // Seed a gradient-noise lattice once. Nearby particles sample the same evolving wind.
  const lattice = new Uint8Array(256);
  for (let i = 0; i < lattice.length; i++) lattice[i] = Math.random() * 8;

  function gradient(x, y, dx, dy) {
    const direction = lattice[(Math.imul(x, 73) ^ Math.imul(y, 151)) & 255];
    const a = direction < 4 ? dx : dy;
    const b = direction < 4 ? dy : dx;
    return (direction & 1 ? -a : a) + (direction & 2 ? -b : b) * 0.5;
  }

  function windNoise(x, y) {
    const ix = Math.floor(x);
    const iy = Math.floor(y);
    const dx = x - ix;
    const dy = y - iy;
    const u = dx * dx * dx * (dx * (dx * 6 - 15) + 10);
    const v = dy * dy * dy * (dy * (dy * 6 - 15) + 10);
    return mix(
      mix(gradient(ix, iy, dx, dy), gradient(ix + 1, iy, dx - 1, dy), u),
      mix(gradient(ix, iy + 1, dx, dy - 1), gradient(ix + 1, iy + 1, dx - 1, dy - 1), u),
      v,
    );
  }

  function bakeAtlas() {
    const texture = document.createElement('canvas');
    texture.width = tile * shapes;
    texture.height = tile * layers.length;
    const paint = texture.getContext('2d');
    if (!paint) return null;

    for (let shape = 0; shape < shapes; shape++) {
      const angle = random(0, tau);
      const aspect = random(0.72, 1.16);
      const tint = random(222, 246);
      for (let depth = 0; depth < layers.length; depth++) {
        const softness = layers[depth].softness;
        const image = paint.createImageData(tile, tile);
        for (let y = 0; y < tile; y++) {
          for (let x = 0; x < tile; x++) {
            const dx = (x + 0.5 - tile / 2) / 11;
            const dy = (y + 0.5 - tile / 2) / (11 * aspect);
            const theta = Math.atan2(dy, dx) + angle;
            const outline = 0.90 + 0.15 * Math.sin(3 * theta) + 0.09 * Math.cos(5 * theta + angle);
            const radius = Math.hypot(dx, dy) / mix(outline, 1, softness);
            const edge = 1 - smooth(clamp((radius - 1 + softness) / (0.17 + softness), 0, 1));
            const detail = clamp(0.92 + dy * 0.14 + Math.sin(dx * 6 + dy * 3) * 0.08, 0, 1);
            const offset = (y * tile + x) * 4;
            image.data[offset] = tint;
            image.data[offset + 1] = tint + 2;
            image.data[offset + 2] = tint + 4;
            image.data[offset + 3] = 255 * edge * detail;
          }
        }
        paint.putImageData(image, shape * tile, depth * tile);
      }
    }
    return texture;
  }

  function resetFlake(flake, seeded) {
    const layer = layers[flake.layer];
    const depth = Math.random();
    flake.mass = random(0.75, 1.35);
    flake.drag = random(0.75, 1.45);
    flake.terminal = mix(...layer.speed, depth) * (0.86 + flake.mass * 0.14);
    flake.size = random(...layer.size) * (width <= 600 ? 0.88 : 1);
    flake.opacity = random(...layer.opacity);
    flake.sensitivity = random(0.64, 1.22) * (1 + flake.layer * 0.24);
    flake.bias = random(-4, 4);
    flake.spin = random(-1.65, 1.65);
    flake.angle = random(0, tau);
    flake.shape = Math.floor(random(0, shapes)) * tile;
    flake.y = seeded ? random(0, height) : -random(margin, margin + 75);
    const band = windNoise(flake.y / 200 + elapsed * 0.05, 1.4) * width;
    const cluster = width * 0.5 + band;
    flake.x = Math.random() < 0.23 ? cluster + random(-width * 0.22, width * 0.22) : random(-margin, width + margin);
    flake.vx = random(-3, 8);
    flake.vy = flake.terminal * (seeded ? random(0.86, 1.09) : random(0.54, 0.89));
  }

  function resize() {
    const oldWidth = width;
    const oldHeight = height;
    width = canvas.clientWidth;
    height = canvas.clientHeight;
    if (!width || !height) return;

    const capacity = width <= 600 ? settings.counts.phone :
      width <= 1024 ? settings.counts.tablet : settings.counts.desktop;
    baseCount = Math.round(capacity * clamp(height / (width <= 600 ? 650 : 720), 0.72, 1.13));
    const pixelBudget = Math.sqrt(settings.maxPixels / (width * height));
    pixelRatio = Math.min(window.devicePixelRatio || 1, settings.maxPixelRatio, pixelBudget, reducedCapacity ? 1 : Infinity);
    canvas.width = Math.round(width * pixelRatio);
    canvas.height = Math.round(height * pixelRatio);

    // Preserve positions while the browser chrome or viewport changes size.
    if (oldWidth && oldHeight) {
      for (let i = 0; i < activeCount; i++) {
        particles[i].x *= width / oldWidth;
        particles[i].y *= height / oldHeight;
      }
    }
    resizePending = false;
  }

  function render(now) {
    frame = null;
    if (motion.matches || document.hidden) {
      sync();
      return;
    }
    if (resizePending) resize();
    const measured = lastFrame === null ? 16.7 : now - lastFrame;
    const dt = Math.min(measured, 50) / 1000;
    lastFrame = now;
    elapsed += dt;

    // Use a rolling frame-time average so transient work does not immediately thin the field.
    frameAverage += (Math.min(measured, 50) - frameAverage) * 0.04;
    qualitySample += dt;
    if (qualitySample >= 2.6) {
      if (frameAverage > 22) quality = Math.max(settings.minQuality, quality - 0.12);
      else if (frameAverage < 18.4 && !reducedCapacity) quality = Math.min(1, quality + 0.07);
      qualitySample = 0;
    }

    const gust = windNoise(elapsed * 0.17, 2.4);
    const density = 0.96 + 0.09 * windNoise(elapsed * 0.09, 8.3);
    const limit = Math.round(baseCount * quality * density);
    const seedField = particles.length === 0;

    while (activeCount < limit) {
      const slot = (activeCount * 7) % 20;
      const flake = particles[activeCount] ??= { layer: layers.findIndex(layer => slot < layer.slots) };
      resetFlake(flake, seedField);
      flake.coverage = seedField ? 1 : 0;
      activeCount++;
    }

    context.setTransform(1, 0, 0, 1, 0, 0);
    context.clearRect(0, 0, canvas.width, canvas.height);

    for (let i = 0; i < activeCount; i++) {
      const flake = particles[i];
      const turbulence = windNoise(flake.x / 270 + elapsed * 0.18, flake.y / 230 - elapsed * 0.13);
      const targetX = (settings.wind + 21 * gust + 17 * turbulence) * flake.sensitivity + flake.bias;
      const targetY = flake.terminal * (1 + turbulence * 0.24);
      flake.vx += (targetX - flake.vx) * dt * flake.drag;
      flake.vy += (targetY - flake.vy) * dt * flake.drag / flake.mass;
      flake.x += flake.vx * dt;
      flake.y += flake.vy * dt;
      flake.angle += (flake.spin + 0.5 * turbulence) * dt;
      flake.coverage = clamp(flake.coverage + (i < limit ? dt * 2.2 : -dt * 1.25), 0, 1);

      if (flake.y > height + margin || flake.x < -margin || flake.x > width + margin) {
        resetFlake(flake, false);
      }

      if (flake.y < -12 || flake.y > height + 12 || flake.coverage === 0) continue;

      const speed = Math.hypot(flake.vx, flake.vy);
      const streak = Math.min(flake.size * 0.37, speed * settings.exposure * flake.layer / 3);
      const direction = Math.atan2(flake.vy, flake.vx);
      const angle = flake.layer < 2 ? flake.angle : direction + 0.17 * Math.sin(flake.angle);
      const cos = Math.cos(angle) * pixelRatio;
      const sin = Math.sin(angle) * pixelRatio;
      const spriteSize = flake.size * (tile / 22);
      const length = spriteSize + streak;
      const lighting = 0.92 + turbulence * 0.16;

      context.globalAlpha = flake.opacity * flake.coverage * lighting;
      context.setTransform(cos, sin, -sin, cos, flake.x * pixelRatio, flake.y * pixelRatio);
      context.drawImage(atlas, flake.shape, flake.layer * tile, tile, tile,
        -length / 2, -spriteSize / 2, length, spriteSize);
    }

    while (activeCount > limit && particles[activeCount - 1].coverage === 0) activeCount--;
    frame = window.requestAnimationFrame(render);
  }

  function sync() {
    if (motion.matches || document.hidden) {
      if (frame !== null) window.cancelAnimationFrame(frame);
      frame = null;
      lastFrame = null;
      if (motion.matches) canvas.hidden = true;
      return;
    }
    if (!context) {
      context = canvas.getContext('2d');
      if (!context) return;
      atlas = bakeAtlas();
      if (!atlas) return;
    }
    if (!atlas || frame !== null) return;
    canvas.hidden = false;
    resizePending = true;
    frame = window.requestAnimationFrame(render);
  }

  window.addEventListener('resize', () => { resizePending = true; }, { passive: true });
  document.addEventListener('visibilitychange', sync);
  if (motion.addEventListener) motion.addEventListener('change', sync);
  else motion.addListener(sync);
  sync();
})();
