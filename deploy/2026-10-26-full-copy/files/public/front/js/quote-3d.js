// 3D preview of the quote page: loads the quote product's .glb scene and shows / hides its parts
// and paints its materials as the customer picks choices (state in [data-quote-3d-state]).
const card = document.querySelector('[data-quote-3d]');

if (card) {
    const THREE = await import('three');
    const { GLTFLoader } = await import('three/addons/loaders/GLTFLoader.js');
    const { DRACOLoader } = await import('three/addons/loaders/DRACOLoader.js');
    const { OrbitControls } = await import('three/addons/controls/OrbitControls.js');
    const { RoomEnvironment } = await import('three/addons/environments/RoomEnvironment.js');

    const box = card.querySelector('[data-quote-3d-canvas]');
    const loading = card.querySelector('[data-quote-3d-loading]');

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.shadowMap.enabled = true;
    box.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    // reflections for the aluminium and the glass
    scene.environment = new THREE.PMREMGenerator(renderer).fromScene(new RoomEnvironment(), 0.04).texture;
    scene.add(new THREE.HemisphereLight(0xffffff, 0x8a8f99, 0.6));
    const sun = new THREE.DirectionalLight(0xffffff, 1.6);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    scene.add(sun);

    const camera = new THREE.PerspectiveCamera(40, 1, 0.05, 500);
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.enablePan = false;
    controls.maxPolarAngle = Math.PI / 2.05;

    const resize = () => {
        const { width, height } = box.getBoundingClientRect();
        if (!width || !height) return;
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    };
    new ResizeObserver(resize).observe(box);
    resize();

    const parts = {};      // part name => { object, scale }
    const materials = {};  // material name => [material, ...]
    const animations = new Map();

    const animateTo = (part, show, instant) => {
        const { object, scale } = part;
        if (instant) {
            animations.delete(object);
            object.visible = show;
            object.scale.copy(scale);
            return;
        }
        if (show === object.visible && !animations.has(object)) return;
        object.visible = true;
        animations.set(object, { from: show ? 0.001 : 1, to: show ? 1 : 0.001, start: performance.now(), show, scale });
    };

    const originalColors = new Map(); // material => { color, opacity, transmission } in the file
    // paint a material; tinted glass gets less see-through, or its colour would hardly show
    const paint = (m, hex) => {
        const base = originalColors.get(m);
        m.color.set(hex);
        if (base && base.transmission > 0) {
            const tinted = m.color.getHSL({}).l < 0.9;
            m.opacity = tinted ? Math.max(base.opacity, 0.6) : base.opacity;
            m.transmission = tinted ? base.transmission * 0.5 : base.transmission;
        }
    };
    const setState = (state, instant) => {
        (state.hide || []).forEach(name => parts[name] && animateTo(parts[name], false, instant));
        (state.show || []).forEach(name => parts[name] && animateTo(parts[name], true, instant));
        originalColors.forEach((base, m) => Object.assign(m, { opacity: base.opacity, transmission: base.transmission }).color.copy(base.color));
        Object.entries(state.colors || {}).forEach(([name, color]) => (materials[name] || []).forEach(m => paint(m, color)));
    };

    let current = '{}'; // state shown in the preview (JSON)
    const apply = (instant = false) => {
        // looked up each time: Livewire may replace the element when it re-renders
        const json = card.querySelector('[data-quote-3d-state]')?.dataset.state || '{}';
        if (json === current && !instant) return;
        try { setState(JSON.parse(json), instant); current = json; } catch (e) { /* keep the last state */ }
    };

    // Card images of the choices: the scene with that choice and the current other choices (colour too)
    const thumbs = new Map(); // state JSON => image
    const thumbCanvas = Object.assign(document.createElement('canvas'), { width: 320, height: 240 });
    let thumbCamera = null;
    const lampParts = new Set(); // parts with glowing meshes
    const thumbTarget = new THREE.Vector3();
    // a card of e.g. the lighting step zooms in on the parts of that step (lights), seen a little from below
    const focusCamera = (names) => {
        const box = new THREE.Box3();
        names.forEach(name => parts[name] && box.expandByObject(parts[name].object));
        if (box.isEmpty()) return thumbCamera;
        const center = box.getCenter(new THREE.Vector3());
        const reach = Math.max(box.getSize(new THREE.Vector3()).length() / 2, 0.8);
        const view = thumbCamera.position.clone().sub(thumbTarget).normalize();
        const cam = thumbCamera.clone();
        cam.position.copy(center).addScaledVector(view, reach * 2.2);
        // lights hang under the roof: seen from below; other parts (roof, gutter) from above
        const glows = names.some(name => parts[name] && lampParts.has(name));
        cam.position.y = glows ? Math.max(center.y - reach * 0.9, 0.5) : center.y + reach * 0.8;
        cam.lookAt(center);
        return cam;
    };

    const renderThumbs = () => {
        if (!thumbCamera || animations.size) return;
        let drawn = false;
        document.querySelectorAll('img[data-quote-3d-thumb]').forEach((img) => {
            const json = img.getAttribute('data-quote-3d-thumb');
            const focus = img.getAttribute('data-quote-3d-focus') || '[]';
            const key = json + focus;
            if (!thumbs.has(key)) {
                let names;
                try { setState(JSON.parse(json), true); names = JSON.parse(focus); } catch (e) { return; }
                renderer.render(scene, focusCamera(names));
                // copied in the same task as the render, so the drawing buffer is still there
                const ctx = thumbCanvas.getContext('2d');
                // same sky as the preview box (the scene itself is transparent)
                const sky = ctx.createLinearGradient(0, 0, 0, 240);
                sky.addColorStop(0, '#e0f2fe');
                sky.addColorStop(0.4, '#f0f9ff');
                sky.addColorStop(1, '#d1d5db');
                ctx.fillStyle = sky;
                ctx.fillRect(0, 0, 320, 240);
                ctx.drawImage(renderer.domElement, 0, 0, 320, 240);
                thumbs.set(key, thumbCanvas.toDataURL('image/jpeg', 0.85));
                drawn = true;
            }
            if (img.src !== thumbs.get(key)) img.src = thumbs.get(key);
        });
        if (drawn) {
            setState(JSON.parse(current), true);
            renderer.render(scene, camera);
        }
    };

    const draco = new DRACOLoader().setDecoderPath('https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/libs/draco/');
    new GLTFLoader().setDRACOLoader(draco).load(card.getAttribute('data-quote-3d'), (gltf) => {
        const model = gltf.scene;
        model.traverse((node) => {
            if (node.isMesh) {
                node.castShadow = node.receiveShadow = true;
                [].concat(node.material).forEach((m) => {
                    if (!m?.name) return;
                    materials[m.name] ||= [];
                    if (!materials[m.name].includes(m)) materials[m.name].push(m);
                });
            }
        });
        // glowing parts (LED spots) light their surroundings, so they show even in the small card images
        model.updateMatrixWorld(true);
        const lamps = [];
        model.traverse((node) => {
            const m = [].concat(node.material || [])[0];
            if (node.isMesh && m?.emissive && m.emissive.getHex() !== 0) lamps.push([node, m]);
        });
        lamps.forEach(([node, m]) => {
            m.emissiveIntensity = Math.max(m.emissiveIntensity || 1, 4);
            const lamp = new THREE.PointLight(m.emissive, 6 / Math.sqrt(lamps.length), 3.5, 2);
            lamp.position.copy(new THREE.Box3().setFromObject(node).getCenter(new THREE.Vector3()));
            node.parent.worldToLocal(lamp.position);
            node.parent.add(lamp); // hidden with its part
            let part = node;
            while (part.parent && part.parent !== model) part = part.parent;
            lampParts.add(part.name);
        });
        model.children.forEach(node => { parts[node.name] = { object: node, scale: node.scale.clone() }; });
        scene.add(model);

        // frame the whole scene, seen from the front-right and a little above
        const bounds = new THREE.Box3().setFromObject(model);
        const size = bounds.getSize(new THREE.Vector3());
        const center = bounds.getCenter(new THREE.Vector3());
        const radius = size.length() / 2;
        controls.target.copy(center);
        camera.position.copy(center).add(new THREE.Vector3(radius * 1.1, radius * 0.7, radius * 1.5));
        controls.minDistance = radius * 0.6;
        controls.maxDistance = radius * 4;
        sun.position.copy(center).add(new THREE.Vector3(radius, radius * 2, radius));
        sun.target.position.copy(center);
        Object.assign(sun.shadow.camera, { left: -radius, right: radius, top: radius, bottom: -radius, far: radius * 6 });
        sun.shadow.camera.updateProjectionMatrix();

        model.traverse(n => n.isMesh && [].concat(n.material).forEach(m => m?.color && originalColors.set(m, { color: m.color.clone(), opacity: m.opacity, transmission: m.transmission || 0 })));

        // card images: a closer, lower view so the roof underside (lights) shows too
        thumbCamera = camera.clone();
        thumbCamera.position.copy(center).add(new THREE.Vector3(radius * 0.85, radius * 0.3, radius * 1.15));
        thumbCamera.lookAt(center);
        thumbTarget.copy(center);

        apply(true);
        loading?.remove();
        renderThumbs();
    }, undefined, () => loading && (loading.textContent = loading.dataset.error || 'Error'));

    // Livewire updates the state and the cards after every choice; card images first, from the shown state
    const root = card.closest('.config-grid') || document.body;
    new MutationObserver(() => { renderThumbs(); apply(); }).observe(root, { attributes: true, attributeFilter: ['data-state', 'data-quote-3d-thumb', 'data-quote-3d-focus', 'src'], childList: true, subtree: true });

    // a clicked card already holds the scene it leads to: show it at once, before the server answers
    root.addEventListener('click', (event) => {
        const json = event.target.closest('.option-card, .sub-option')?.querySelector('[data-quote-3d-thumb]')?.getAttribute('data-quote-3d-thumb');
        if (!json || json === current || !thumbCamera) return;
        try { setState(JSON.parse(json), false); current = json; } catch (e) { /* the server state follows anyway */ }
    }, true);

    card.querySelector('[data-quote-3d-fullscreen]')?.addEventListener('click', () => {
        const target = card.querySelector('.veranda-preview-container');
        document.fullscreenElement ? document.exitFullscreen() : target.requestFullscreen?.();
    });

    renderer.setAnimationLoop((now) => {
        animations.forEach((a, object) => {
            const t = Math.min((now - a.start) / 350, 1);
            const k = a.from + (a.to - a.from) * (1 - Math.pow(1 - t, 3));
            object.scale.copy(a.scale).multiplyScalar(k);
            if (t === 1) {
                object.visible = a.show;
                object.scale.copy(a.scale);
                animations.delete(object);
                if (!animations.size) queueMicrotask(renderThumbs);
            }
        });
        controls.update();
        renderer.render(scene, camera);
    });
}
