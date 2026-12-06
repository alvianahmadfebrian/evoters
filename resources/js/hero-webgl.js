import * as THREE from 'three';
import { RoomEnvironment } from 'three/examples/jsm/environments/RoomEnvironment.js';

export function initHeroVotingWebGL(canvasId = 'hero-voting-webgl') {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const container = canvas.parentElement;
    const isSmallViewport = window.innerWidth < 768;
    const isLowCoreDevice = typeof navigator.hardwareConcurrency === 'number' && navigator.hardwareConcurrency <= 4;
    const prefersReducedMotion =
        typeof window.matchMedia === 'function' &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // -------------------------------------------------------------------------
    // 1. RENDERER, SCENE & SCULPTURAL STUDIO LIGHTING
    // -------------------------------------------------------------------------
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas,
            antialias: !isSmallViewport,
            alpha: true,
            powerPreference: 'high-performance',
        });
    } catch (err) {
        console.warn('WebGL tidak tersedia pada perangkat ini:', err);
        return;
    }

    const maxPixelRatio = isSmallViewport ? 1.0 : (isLowCoreDevice ? 1.15 : 1.5);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, maxPixelRatio));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.02;
    renderer.shadowMap.enabled = !isSmallViewport && !isLowCoreDevice;
    if (renderer.shadowMap.enabled) {
        renderer.shadowMap.type = THREE.PCFShadowMap;
    }

    const scene = new THREE.Scene();

    const pmremGenerator = new THREE.PMREMGenerator(renderer);
    const roomEnv = new RoomEnvironment();
    const envTexture = pmremGenerator.fromScene(roomEnv, 0.04).texture;
    roomEnv.dispose();
    pmremGenerator.dispose();
    scene.environment = envTexture;
    scene.environmentIntensity = 0.42;

    const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 50);
    camera.position.set(0.22, -0.05, 9.2);
    camera.lookAt(0.05, -0.14, 0);

    // Oblique raking studio lights so knuckles & finger contours read crisply in 3D
    const hemiLight = new THREE.HemisphereLight(0xfff8f0, 0x94a3b8, 0.45);
    scene.add(hemiLight);

    const keyLight = new THREE.DirectionalLight(0xfff3e6, 1.75);
    keyLight.position.set(4.6, 4.8, 2.8);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(512, 512);
    keyLight.shadow.bias = -0.0005;
    scene.add(keyLight);

    const sideRimLight = new THREE.DirectionalLight(0xfbbf24, 0.85);
    sideRimLight.position.set(-4.8, 2.0, 1.4);
    scene.add(sideRimLight);

    const fillLight = new THREE.DirectionalLight(0xbfdbfe, 0.4);
    fillLight.position.set(-1.5, -3.8, 3.2);
    scene.add(fillLight);

    // -------------------------------------------------------------------------
    // 2. MATERIALS PALETTE
    // -------------------------------------------------------------------------
    const titaniumMat = new THREE.MeshStandardMaterial({
        color: 0x0f172a,
        metalness: 0.86,
        roughness: 0.23,
    });

    const goldMetalMat = new THREE.MeshStandardMaterial({
        color: 0xd49830,
        metalness: 0.92,
        roughness: 0.19,
    });

    const skinMat = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        vertexColors: true,
        roughness: 0.56,
        metalness: 0.0,
        envMapIntensity: 0.55,
    });

    const nailMat = new THREE.MeshStandardMaterial({
        color: 0xefc7b7,
        roughness: 0.24,
        metalness: 0.04,
        envMapIntensity: 0.9,
    });

    const suitNavyMat = new THREE.MeshStandardMaterial({
        color: 0x131f38,
        roughness: 0.78,
        metalness: 0.05,
    });

    const shirtWhiteMat = new THREE.MeshStandardMaterial({
        color: 0xf8fafc,
        roughness: 0.45,
        metalness: 0.02,
    });

    const colBaseSkin = new THREE.Color(0xe5ac8b);
    const colKnuckleWarm = new THREE.Color(0xdc9779);
    const colCreaseAO = new THREE.Color(0xc57f64);
    const colTipFlush = new THREE.Color(0xdf9579);
    const tmpColor = new THREE.Color();

    // -------------------------------------------------------------------------
    // 3. ANATOMICAL SPLINE FINGER & SCULPTED PALM GEOMETRY BUILDERS
    // -------------------------------------------------------------------------
    /**
     * Generates a seamless, closed-both-ends organic finger along a 3D spline.
     * - Root tapers gracefully (so buried roots NEVER create sharp protruding seams)
     * - Subtle phalanx taper & PIP/DIP knuckle curves
     * - Smooth hemispherical rounded fingertip cap
     * - Vertex-colored subsurface warmth & crease occlusion
     */
    function buildSmoothFingerGeometry(
        controlPoints,
        baseRadius,
        tipRadius,
        radialSegs = 28,
        tubularSegs = 44,
        initialNormal = new THREE.Vector3(0, 0, 1)
    ) {
        const geo = new THREE.BufferGeometry();
        const ringCount = tubularSegs + 1;
        const vertCount = ringCount * (radialSegs + 1);

        const positions = new Float32Array(vertCount * 3);
        const colors = new Float32Array(vertCount * 3);
        const indices = [];

        for (let i = 0; i < tubularSegs; i++) {
            for (let j = 0; j < radialSegs; j++) {
                const a = i * (radialSegs + 1) + j;
                const b = (i + 1) * (radialSegs + 1) + j;
                const c = (i + 1) * (radialSegs + 1) + (j + 1);
                const d = i * (radialSegs + 1) + (j + 1);
                indices.push(a, d, b);
                indices.push(d, c, b);
            }
        }
        geo.setIndex(indices);
        geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        geo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

        updateSmoothFingerGeometry(
            geo,
            controlPoints,
            baseRadius,
            tipRadius,
            radialSegs,
            tubularSegs,
            initialNormal
        );
        return geo;
    }

    const _splinePrevNormal = new THREE.Vector3();
    const _splineTangent = new THREE.Vector3();
    const _splineNormal = new THREE.Vector3();
    const _splineBinormal = new THREE.Vector3();
    const _splinePt = new THREE.Vector3();
    const _nailDir = new THREE.Vector3();
    const _nailDorsal = new THREE.Vector3();
    const _nailBinormal = new THREE.Vector3();
    const _nailBasis = new THREE.Matrix4();

    function updateSmoothFingerGeometry(
        geo,
        controlPoints,
        baseRadius,
        tipRadius,
        radialSegs = 20,
        tubularSegs = 30,
        initialNormal = new THREE.Vector3(0, 0, 1)
    ) {
        const curve = new THREE.CatmullRomCurve3(controlPoints, false, 'centripetal', 0.45);
        const posAttr = geo.attributes.position;
        const colAttr = geo.attributes.color;
        const arr = posAttr.array;
        const colArr = colAttr.array;

        const prevNormal = _splinePrevNormal.copy(initialNormal).normalize();
        const tangent = _splineTangent;
        const normal = _splineNormal;
        const binormal = _splineBinormal;
        const pt = _splinePt;

        let ptr = 0;
        let cPtr = 0;
        for (let i = 0; i <= tubularSegs; i++) {
            const t = i / tubularSegs;
            curve.getPointAt(t, pt);
            curve.getTangentAt(t, tangent).normalize();

            // Twist-free parallel-transport frame
            normal.copy(prevNormal).addScaledVector(tangent, -prevNormal.dot(tangent));
            if (normal.lengthSq() < 1e-5) {
                normal.set(0, 0, 1).addScaledVector(tangent, -tangent.z);
                if (normal.lengthSq() < 1e-5) normal.set(1, 0, 0);
            }
            normal.normalize();
            prevNormal.copy(normal);
            binormal.crossVectors(tangent, normal).normalize();

            // Smooth anatomical radius profile (closed at root t=0 and tip t=1)
            let r = baseRadius * (1 - t) + tipRadius * t;
            const pipSwell = Math.exp(-Math.pow((t - 0.44) / 0.10, 2)) * (baseRadius * 0.055);
            const dipSwell = Math.exp(-Math.pow((t - 0.72) / 0.085, 2)) * (baseRadius * 0.036);
            r += pipSwell + dipSwell;

            // Closed smooth root entry (buried inside palm, zero sharp cut line!)
            if (t < 0.08) {
                const rootT = t / 0.08;
                r *= Math.sin(rootT * Math.PI * 0.5);
            }

            // Smooth hemispherical fingertip dome
            if (t > 0.87) {
                const capT = (t - 0.87) / 0.13;
                r *= Math.cos(capT * Math.PI * 0.496);
            }

            const rx = r * 1.02;
            const rz = r * 0.86;

            // Subtle ambient occlusion near the interdigital web root + warm flush on joints & tip
            const rootAO = t < 0.24 ? (1 - t / 0.24) * 0.42 : 0;
            const tipFlush = t > 0.72 ? Math.min(1, (t - 0.72) / 0.26) * 0.48 : 0;
            const jointWarm =
                (Math.exp(-Math.pow((t - 0.44) / 0.09, 2)) +
                    Math.exp(-Math.pow((t - 0.72) / 0.08, 2))) *
                0.28;

            for (let j = 0; j <= radialSegs; j++) {
                const theta = (j / radialSegs) * Math.PI * 2;
                const cosT = Math.cos(theta);
                const sinT = Math.sin(theta);

                const padFlatten = cosT < 0 ? 0.90 : 1.0;

                arr[ptr++] = pt.x + binormal.x * sinT * rx + normal.x * cosT * rz * padFlatten;
                arr[ptr++] = pt.y + binormal.y * sinT * rx + normal.y * cosT * rz * padFlatten;
                arr[ptr++] = pt.z + binormal.z * sinT * rx + normal.z * cosT * rz * padFlatten;

                tmpColor.copy(colBaseSkin);
                if (rootAO > 0) tmpColor.lerp(colCreaseAO, rootAO);
                if (tipFlush > 0) tmpColor.lerp(colTipFlush, tipFlush);
                if (jointWarm > 0 && cosT > 0) tmpColor.lerp(colKnuckleWarm, jointWarm * cosT);
                if (cosT < -0.25) tmpColor.lerp(colCreaseAO, (-cosT - 0.25) * 0.32);

                colArr[cPtr++] = tmpColor.r;
                colArr[cPtr++] = tmpColor.g;
                colArr[cPtr++] = tmpColor.b;
            }
        }

        posAttr.needsUpdate = true;
        colAttr.needsUpdate = true;
        geo.computeVertexNormals();
    }

    /**
     * Builds a sleek, curved conformal fingernail plate that sits slightly recessed
     * into the dorsal fingertip contour (zero floating edges).
     */
    function buildConformalNailGeometry(width = 0.068, length = 0.098, archRadius = 0.056) {
        const segX = 12;
        const segY = 12;
        const geo = new THREE.BufferGeometry();
        const positions = [];
        const indices = [];

        for (let iy = 0; iy <= segY; iy++) {
            const v = iy / segY; // 0 = cuticle, 1 = tip
            const y = (v - 0.5) * length;
            const ovalFactor = Math.sin(Math.acos(Math.min(0.985, Math.abs(v - 0.5) * 1.94)));
            const halfW = width * 0.5 * (0.35 + 0.65 * ovalFactor);

            for (let ix = 0; ix <= segX; ix++) {
                const u = (ix / segX) * 2 - 1;
                const x = u * halfW;
                const theta = (x / archRadius) * 0.92;
                // Hugs finger curve tightly and tucks edges slightly inward (-0.005)
                const edgeTuck = u * u * 0.004 + Math.pow(Math.max(0, v - 0.55), 2) * 0.022;
                const z = Math.cos(theta) * archRadius - archRadius - edgeTuck;
                positions.push(x, y, z);
            }
        }

        for (let iy = 0; iy < segY; iy++) {
            for (let ix = 0; ix < segX; ix++) {
                const a = iy * (segX + 1) + ix;
                const b = (iy + 1) * (segX + 1) + ix;
                const c = (iy + 1) * (segX + 1) + (ix + 1);
                const d = iy * (segX + 1) + (ix + 1);
                indices.push(a, d, b);
                indices.push(d, c, b);
            }
        }

        geo.setIndex(indices);
        geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
        geo.computeVertexNormals();
        return geo;
    }

    /**
     * Positions a nail flush onto the distal phalanx of any spline given its DIP & Tip points.
     */
    function placeNailOnSpline(nailMesh, dipPt, tipPt, dorsalHint, offsetDist = 0.052, lerpT = 0.52) {
        const dir = _nailDir.subVectors(tipPt, dipPt).normalize();
        const dorsal = _nailDorsal
            .copy(dorsalHint)
            .addScaledVector(dir, -dorsalHint.dot(dir))
            .normalize();
        const binormal = _nailBinormal.crossVectors(dir, dorsal).normalize();

        _nailBasis.makeBasis(binormal, dir, dorsal);
        nailMesh.quaternion.setFromRotationMatrix(_nailBasis);
        nailMesh.position
            .copy(dipPt)
            .lerp(tipPt, lerpT)
            .addScaledVector(dorsal, offsetDist);
    }

    /**
     * Builds a seamless sculpted Metacarpal Palm + Wrist loft with:
     * - Gently curved anatomical knuckle arch (no flat horizontal shelf!)
     * - 4 subtle MCP knuckle mounds aligned with the 4 fingers
     * - Muscular thenar (thumb) & hypothenar (pinky) palm contours
     */
    function buildSculptedPalmAndWristGeometry(mirrorX = false) {
        const radialSegs = 28;
        const rings = 22;
        const geo = new THREE.BufferGeometry();
        const positions = [];
        const colors = [];
        const indices = [];

        const mcpXs = [-0.24, -0.075, 0.09, 0.245];

        for (let i = 0; i <= rings; i++) {
            const v = i / rings;
            const baseY = -0.82 + v * 1.18;

            let halfW, halfD, centerX, centerZ;
            if (v < 0.30) {
                // Forearm tapering into wrist
                const k = v / 0.30;
                const ease = k * k * (3 - 2 * k);
                halfW = 0.255 - ease * 0.025;
                halfD = 0.175 - ease * 0.035;
                centerX = 0.025 * (1 - ease);
                centerZ = -0.015;
            } else if (v < 0.78) {
                // Wrist flaring organically into trapezoidal metacarpal palm
                const k = (v - 0.30) / 0.48;
                const ease = Math.sin(k * Math.PI * 0.5);
                halfW = 0.23 + ease * 0.14; // palm halfW ~0.37 (total width 0.74)
                halfD = 0.14 - k * 0.018;
                centerX = -0.005 * ease;
                centerZ = -0.012;
            } else {
                // Gradual rounded closure over the top 22% (eliminates flat horizontal step!)
                const k = (v - 0.78) / 0.22;
                const cap = Math.cos(k * Math.PI * 0.495);
                halfW = 0.37 * (0.78 + 0.22 * cap) * Math.pow(cap, 0.28);
                halfD = 0.122 * cap;
                centerX = -0.005;
                centerZ = -0.01;
            }

            for (let j = 0; j <= radialSegs; j++) {
                const theta = (j / radialSegs) * Math.PI * 2;
                const sinT = Math.sin(theta); // -1 = radial (thumb/index), +1 = ulnar (pinky)
                const cosT = Math.cos(theta); // +1 = dorsal, -1 = palmar

                let x = centerX + sinT * halfW;

                // Natural curved anatomical knuckle arch: highest near index/middle, sloping gracefully toward pinky
                const archCurve = Math.cos((sinT + 0.18) * 1.15) * 0.055 - Math.max(0, sinT) * 0.048;
                const archWeight = v > 0.42 ? Math.pow((v - 0.42) / 0.58, 1.3) : 0;
                const y = baseY + archCurve * archWeight;

                // Dorsal metacarpal arch + 4 subtle MCP knuckle mounds
                const dorsalArch =
                    cosT > 0 && v > 0.3
                        ? Math.cos(sinT * 1.15) * 0.025 * Math.sin(((v - 0.3) / 0.7) * Math.PI)
                        : 0;

                let knuckleBump = 0;
                if (cosT > 0.15 && v > 0.65 && v < 0.96) {
                    const vBand = Math.exp(-Math.pow((v - 0.84) / 0.09, 2));
                    mcpXs.forEach((kx) => {
                        knuckleBump += Math.exp(-Math.pow((x - kx) / 0.072, 2)) * vBand * 0.018 * cosT;
                    });
                }

                // Muscular thenar eminence (thumb pad) smoothly blending into palm
                const thenarSwell =
                    sinT < -0.1 && v > 0.25 && v < 0.75
                        ? Math.exp(-Math.pow((v - 0.48) / 0.17, 2)) * (-sinT - 0.1) * 0.072
                        : 0;

                let z = centerZ + cosT * halfD + dorsalArch + knuckleBump;
                if (cosT < 0) z -= thenarSwell * 0.42;
                x -= thenarSwell * 0.32;

                if (mirrorX) x = -x;
                positions.push(x, y, z);

                // Subtle anatomical vertex color shading (knuckle warmth + crease AO)
                tmpColor.copy(colBaseSkin);
                if (knuckleBump > 0.004) tmpColor.lerp(colKnuckleWarm, Math.min(0.45, knuckleBump * 22));
                if (v > 0.86) tmpColor.lerp(colCreaseAO, (v - 0.86) * 1.8);
                if (cosT < -0.2) tmpColor.lerp(colCreaseAO, (-cosT - 0.2) * 0.28);
                colors.push(tmpColor.r, tmpColor.g, tmpColor.b);
            }
        }

        for (let i = 0; i < rings; i++) {
            for (let j = 0; j < radialSegs; j++) {
                const a = i * (radialSegs + 1) + j;
                const b = (i + 1) * (radialSegs + 1) + j;
                const c = (i + 1) * (radialSegs + 1) + (j + 1);
                const d = i * (radialSegs + 1) + (j + 1);
                if (mirrorX) {
                    indices.push(a, b, d);
                    indices.push(d, b, c);
                } else {
                    indices.push(a, d, b);
                    indices.push(d, c, b);
                }
            }
        }

        geo.setIndex(indices);
        geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
        geo.setAttribute('color', new THREE.Float32BufferAttribute(colors, 3));
        geo.computeVertexNormals();
        return geo;
    }

    // -------------------------------------------------------------------------
    // 4. OPTIMIZED DYNAMIC 2D BALLOT SCREEN CANVAS TEXTURE
    // -------------------------------------------------------------------------
    const VIRTUAL_W = 720;
    const VIRTUAL_H = 1480;
    const CANVAS_SCALE = 0.65; // ~468x962: cuts canvas fill & GPU upload by ~58% while staying sharp
    const scrCanvas = document.createElement('canvas');
    scrCanvas.width = Math.round(VIRTUAL_W * CANVAS_SCALE);
    scrCanvas.height = Math.round(VIRTUAL_H * CANVAS_SCALE);
    const ctx = scrCanvas.getContext('2d', { alpha: false });

    const screenTexture = new THREE.CanvasTexture(scrCanvas);
    screenTexture.colorSpace = THREE.SRGBColorSpace;
    screenTexture.generateMipmaps = false;
    screenTexture.minFilter = THREE.LinearFilter;
    screenTexture.magFilter = THREE.LinearFilter;
    screenTexture.anisotropy = 2;

    function roundRect(c, x, y, w, h, r) {
        c.beginPath();
        c.moveTo(x + r, y);
        c.arcTo(x + w, y, x + w, y + h, r);
        c.arcTo(x + w, y + h, x, y + h, r);
        c.arcTo(x, y + h, x, y, r);
        c.arcTo(x, y, x + w, y, r);
        c.closePath();
    }

    let lastDrawnScreenKey = '';

    function drawBallotScreen(state, force = false) {
        const qPress = Math.round(state.btnPress * 25) / 25;
        const qRippleAlpha = state.rippleAlpha > 0.01 ? Math.round(state.rippleAlpha * 25) / 25 : 0;
        const qRippleRad = qRippleAlpha > 0 ? Math.round(state.rippleRadius * 0.5) * 2 : 0;
        const qBanner = state.bannerProgress > 0.01 ? Math.round(state.bannerProgress * 25) / 25 : 0;
        const stateKey = `${state.selected}|${state.voted ? 1 : 0}|${qPress}|${qRippleAlpha}|${qRippleRad}|${qBanner}`;

        if (!force && stateKey === lastDrawnScreenKey) {
            return;
        }
        lastDrawnScreenKey = stateKey;

        const W = VIRTUAL_W;
        const H = VIRTUAL_H;

        ctx.save();
        ctx.setTransform(CANVAS_SCALE, 0, 0, CANVAS_SCALE, 0, 0);

        const bgGrad = ctx.createLinearGradient(0, 0, 0, H);
        bgGrad.addColorStop(0, '#fdfbf7');
        bgGrad.addColorStop(0.45, '#f8fafc');
        bgGrad.addColorStop(1, '#f1f5f9');
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        const topGlow = ctx.createRadialGradient(W * 0.5, 90, 20, W * 0.5, 90, 380);
        topGlow.addColorStop(0, 'rgba(212, 152, 48, 0.18)');
        topGlow.addColorStop(1, 'rgba(212, 152, 48, 0)');
        ctx.fillStyle = topGlow;
        ctx.fillRect(0, 0, W, 500);

        ctx.fillStyle = '#0f172a';
        ctx.font = '700 24px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'left';
        ctx.fillText('09:41', 56, 66);

        roundRect(ctx, W - 98, 48, 46, 22, 6);
        ctx.strokeStyle = '#0f172a';
        ctx.lineWidth = 2.5;
        ctx.stroke();
        roundRect(ctx, W - 94, 52, 34, 14, 3);
        ctx.fill();

        ctx.textAlign = 'left';
        ctx.font = '800 30px "Plus Jakarta Sans", sans-serif';
        ctx.fillStyle = '#0f172a';
        ctx.fillText('e-', 48, 148);
        ctx.fillStyle = '#b8791e';
        ctx.fillText('Voters', 80, 148);
        ctx.fillStyle = '#0f172a';
        ctx.fillText('.id', 176, 148);

        roundRect(ctx, W - 188, 120, 140, 40, 20);
        ctx.fillStyle = '#ecfdf5';
        ctx.fill();
        ctx.strokeStyle = '#a7f3d0';
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.beginPath();
        ctx.arc(W - 162, 140, 6, 0, Math.PI * 2);
        ctx.fillStyle = '#10b981';
        ctx.fill();

        ctx.fillStyle = '#047857';
        ctx.font = '800 18px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('LIVE SYNC', W - 146, 146);

        roundRect(ctx, 44, 190, W - 88, 156, 28);
        const heroGrad = ctx.createLinearGradient(44, 190, W - 44, 346);
        heroGrad.addColorStop(0, '#0f172a');
        heroGrad.addColorStop(1, '#1e293b');
        ctx.fillStyle = heroGrad;
        ctx.fill();

        ctx.fillStyle = '#eccb83';
        ctx.font = '800 18px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('PEMILIHAN UMUM DIGITAL 2026', 74, 238);

        ctx.fillStyle = '#ffffff';
        ctx.font = '800 28px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('Kertas Suara Resmi', 74, 280);

        ctx.fillStyle = '#94a3b8';
        ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
        const totalVotesNum = 1248 + (state.voted ? 1 : 0);
        ctx.fillText(`Total Suara Masuk: ${totalVotesNum.toLocaleString('id-ID')} Suara`, 74, 316);

        ctx.fillStyle = '#64748b';
        ctx.font = '800 19px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('PILIH KANDIDAT FAVORIT ANDA', 48, 396);

        const c1Pct = state.voted ? 58 : 56;
        const c2Pct = 100 - c1Pct;
        const candidates = [
            {
                num: '01',
                name: 'Kandidat Nomor 01',
                sub: 'Inovasi, Transparansi & Kolaborasi',
                pct: c1Pct,
                votes: state.voted ? '725 Suara' : '724 Suara',
                y: 422,
                selected: state.selected === 1,
                avatarBg: '#fbf2dd',
                avatarFg: '#b8791e',
            },
            {
                num: '02',
                name: 'Kandidat Nomor 02',
                sub: 'Integritas & Kemajuan Bersama',
                pct: c2Pct,
                votes: '524 Suara',
                y: 726,
                selected: state.selected === 2,
                avatarBg: '#eff6ff',
                avatarFg: '#2563eb',
            },
        ];

        candidates.forEach((cand) => {
            const cardH = 274;
            roundRect(ctx, 44, cand.y, W - 88, cardH, 32);

            if (cand.selected) {
                const selGrad = ctx.createLinearGradient(44, cand.y, W - 44, cand.y + cardH);
                selGrad.addColorStop(0, '#fffdf7');
                selGrad.addColorStop(1, '#fdf5e2');
                ctx.fillStyle = selGrad;
                ctx.fill();
                ctx.strokeStyle = '#ce922c';
                ctx.lineWidth = 5;
                ctx.stroke();
            } else {
                ctx.fillStyle = '#ffffff';
                ctx.fill();
                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 2.5;
                ctx.stroke();
            }

            roundRect(ctx, 74, cand.y + 30, 92, 92, 24);
            ctx.fillStyle = cand.selected ? '#b8791e' : cand.avatarBg;
            ctx.fill();

            ctx.fillStyle = cand.selected ? '#ffffff' : cand.avatarFg;
            ctx.font = '800 34px "Plus Jakarta Sans", sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(cand.num, 120, cand.y + 88);

            ctx.textAlign = 'left';
            ctx.fillStyle = '#0f172a';
            ctx.font = '800 28px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(cand.name, 190, cand.y + 68);

            ctx.fillStyle = '#64748b';
            ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(cand.sub, 190, cand.y + 104);

            const cx = W - 102;
            const cy = cand.y + 76;
            ctx.beginPath();
            ctx.arc(cx, cy, 24, 0, Math.PI * 2);
            if (cand.selected) {
                ctx.fillStyle = '#10b981';
                ctx.fill();
                ctx.beginPath();
                ctx.moveTo(cx - 10, cy);
                ctx.lineTo(cx - 3, cy + 8);
                ctx.lineTo(cx + 11, cy - 8);
                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 4.5;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.stroke();
            } else {
                ctx.fillStyle = '#f8fafc';
                ctx.fill();
                ctx.strokeStyle = '#cbd5e1';
                ctx.lineWidth = 3;
                ctx.stroke();
            }

            const barX = 74;
            const barY = cand.y + 162;
            const barW = W - 148;
            ctx.fillStyle = '#64748b';
            ctx.font = '700 19px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(cand.votes, barX, barY);

            ctx.textAlign = 'right';
            ctx.fillStyle = cand.selected ? '#b8791e' : '#334155';
            ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(`${cand.pct}%`, barX + barW, barY);
            ctx.textAlign = 'left';

            roundRect(ctx, barX, barY + 18, barW, 18, 9);
            ctx.fillStyle = '#e2e8f0';
            ctx.fill();

            const fillW = Math.max(24, (barW * cand.pct) / 100);
            roundRect(ctx, barX, barY + 18, fillW, 18, 9);
            ctx.fillStyle = cand.selected ? '#ce922c' : '#94a3b8';
            ctx.fill();
        });

        const btnY = 1150 + state.btnPress * 8;
        const btnH = 114;
        roundRect(ctx, 44, btnY, W - 88, btnH, 30);

        if (state.voted) {
            const okGrad = ctx.createLinearGradient(44, btnY, W - 44, btnY + btnH);
            okGrad.addColorStop(0, '#059669');
            okGrad.addColorStop(1, '#047857');
            ctx.fillStyle = okGrad;
        } else if (state.selected) {
            const goldGrad = ctx.createLinearGradient(44, btnY, W - 44, btnY + btnH);
            goldGrad.addColorStop(0, '#d49830');
            goldGrad.addColorStop(0.5, '#b8791e');
            goldGrad.addColorStop(1, '#965c19');
            ctx.fillStyle = goldGrad;
        } else {
            ctx.fillStyle = '#cbd5e1';
        }
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.font = '800 28px "Plus Jakarta Sans", sans-serif';
        ctx.textAlign = 'center';
        const btnLabel = state.voted
            ? 'SUARA TERVERIFIKASI ✓'
            : state.selected
            ? 'KIRIM SUARA SEKARANG →'
            : 'PILIH KANDIDAT DAHULU';
        ctx.fillText(btnLabel, W / 2, btnY + 67);

        ctx.fillStyle = '#94a3b8';
        ctx.font = '600 18px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('Enkripsi SSL 256-Bit • QRIS & Token Resmi', W / 2, 1335);

        roundRect(ctx, W / 2 - 90, 1425, 180, 10, 5);
        ctx.fillStyle = '#0f172a';
        ctx.fill();

        if (state.rippleAlpha > 0.01) {
            ctx.save();
            ctx.beginPath();
            ctx.arc(state.rippleX, state.rippleY, state.rippleRadius, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(212, 152, 48, ${state.rippleAlpha * 0.28})`;
            ctx.fill();
            ctx.lineWidth = 5;
            ctx.strokeStyle = `rgba(212, 152, 48, ${state.rippleAlpha * 0.9})`;
            ctx.stroke();
            ctx.restore();
        }

        if (state.bannerProgress > 0.01) {
            const p = state.bannerProgress;
            const slideY = 185 + (1 - p) * -40;
            ctx.save();
            ctx.globalAlpha = p;
            roundRect(ctx, 56, slideY, W - 112, 134, 26);
            ctx.fillStyle = '#064e3b';
            ctx.fill();
            ctx.strokeStyle = '#34d399';
            ctx.lineWidth = 3;
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(118, slideY + 67, 30, 0, Math.PI * 2);
            ctx.fillStyle = '#10b981';
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(106, slideY + 67);
            ctx.lineTo(115, slideY + 76);
            ctx.lineTo(132, slideY + 57);
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 5;
            ctx.stroke();

            ctx.textAlign = 'left';
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 25px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('Suara Berhasil Tercatat!', 168, slideY + 58);

            ctx.fillStyle = '#a7f3d0';
            ctx.font = '600 19px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('Kandidat No. 01 (+1 Suara Sah)', 168, slideY + 92);
            ctx.restore();
        }

        ctx.restore();
        screenTexture.needsUpdate = true;
    }

    // -------------------------------------------------------------------------
    // 5. BUILD 3D SMARTPHONE RIG
    // -------------------------------------------------------------------------
    const worldRig = new THREE.Group();
    scene.add(worldRig);

    const phoneGroup = new THREE.Group();
    worldRig.add(phoneGroup);

    const phoneW = 2.12;
    const phoneH = 4.28;
    const phoneDepth = 0.16;
    const cornerR = 0.31;

    function createRoundedRectShape(w, h, r) {
        const s = new THREE.Shape();
        const x = -w / 2;
        const y = -h / 2;
        s.moveTo(x + r, y);
        s.lineTo(x + w - r, y);
        s.absarc(x + w - r, y + r, r, -Math.PI / 2, 0, false);
        s.lineTo(x + w, y + h - r);
        s.absarc(x + w - r, y + h - r, r, 0, Math.PI / 2, false);
        s.lineTo(x + r, y + h);
        s.absarc(x + r, y + h - r, r, Math.PI / 2, Math.PI, false);
        s.lineTo(x, y + r);
        s.absarc(x + r, y + r, r, Math.PI, Math.PI * 1.5, false);
        return s;
    }

    const bodyGeo = new THREE.ExtrudeGeometry(createRoundedRectShape(phoneW, phoneH, cornerR), {
        depth: phoneDepth,
        bevelEnabled: true,
        bevelSegments: 5,
        steps: 1,
        bevelSize: 0.025,
        bevelThickness: 0.025,
    });
    bodyGeo.center();
    const phoneBody = new THREE.Mesh(bodyGeo, titaniumMat);
    phoneBody.castShadow = true;
    phoneBody.receiveShadow = true;
    phoneGroup.add(phoneBody);

    const rimShape = createRoundedRectShape(phoneW + 0.02, phoneH + 0.02, cornerR + 0.01);
    rimShape.holes.push(createRoundedRectShape(phoneW - 0.06, phoneH - 0.06, cornerR - 0.03));
    const rimGeo = new THREE.ExtrudeGeometry(rimShape, {
        depth: 0.02,
        bevelEnabled: true,
        bevelSegments: 3,
        bevelSize: 0.01,
        bevelThickness: 0.01,
    });
    rimGeo.center();
    const goldRim = new THREE.Mesh(rimGeo, goldMetalMat);
    goldRim.position.z = phoneDepth / 2 + 0.018;
    phoneGroup.add(goldRim);

    const powerBtn = new THREE.Mesh(new THREE.CapsuleGeometry(0.018, 0.28, 8, 12), goldMetalMat);
    powerBtn.position.set(phoneW / 2 + 0.03, 0.65, 0);
    phoneGroup.add(powerBtn);

    const volUpBtn = new THREE.Mesh(new THREE.CapsuleGeometry(0.018, 0.22, 8, 12), goldMetalMat);
    volUpBtn.position.set(-phoneW / 2 - 0.03, 0.85, 0);
    phoneGroup.add(volUpBtn);

    const volDnBtn = new THREE.Mesh(new THREE.CapsuleGeometry(0.018, 0.22, 8, 12), goldMetalMat);
    volDnBtn.position.set(-phoneW / 2 - 0.03, 0.48, 0);
    phoneGroup.add(volDnBtn);

    const scrW = 1.96;
    const scrH = 4.04;
    const scrGeo = new THREE.ShapeGeometry(createRoundedRectShape(scrW, scrH, 0.24), 24);
    const posAttr = scrGeo.attributes.position;
    const uvAttr = scrGeo.attributes.uv;
    for (let i = 0; i < posAttr.count; i++) {
        uvAttr.setXY(
            i,
            (posAttr.getX(i) + scrW / 2) / scrW,
            (posAttr.getY(i) + scrH / 2) / scrH
        );
    }
    const screenMesh = new THREE.Mesh(scrGeo, new THREE.MeshBasicMaterial({ map: screenTexture }));
    screenMesh.position.z = phoneDepth / 2 + 0.028;
    phoneGroup.add(screenMesh);

    const glassOverlay = new THREE.Mesh(
        scrGeo,
        new THREE.MeshStandardMaterial({
            color: 0xffffff,
            transparent: true,
            opacity: 0.06,
            roughness: 0.06,
            metalness: 0.25,
        })
    );
    glassOverlay.position.z = phoneDepth / 2 + 0.03;
    phoneGroup.add(glassOverlay);

    const islandGeo = new THREE.CapsuleGeometry(0.055, 0.34, 8, 16);
    islandGeo.rotateZ(Math.PI / 2);
    const dynamicIsland = new THREE.Mesh(islandGeo, new THREE.MeshBasicMaterial({ color: 0x050811 }));
    dynamicIsland.position.set(0, scrH / 2 - 0.16, phoneDepth / 2 + 0.032);
    phoneGroup.add(dynamicIsland);

    // -------------------------------------------------------------------------
    // 6. SEAMLESS SCULPTED LEFT HOLDING HAND
    // -------------------------------------------------------------------------
    const leftHandGroup = new THREE.Group();
    phoneGroup.add(leftHandGroup);

    const leftPalm = new THREE.Mesh(buildSculptedPalmAndWristGeometry(true), skinMat);
    leftPalm.position.set(-0.62, -0.78, -0.27);
    leftPalm.rotation.set(0.06, -0.18, -0.34);
    leftPalm.scale.set(1.12, 1.06, 1.0);
    leftPalm.castShadow = true;
    leftPalm.receiveShadow = true;
    leftHandGroup.add(leftPalm);

    // Left Thumb — root buried smoothly inside leftPalm (-0.72, -1.10, -0.24)
    const leftThumbPts = [
        new THREE.Vector3(-0.72, -1.10, -0.24),
        new THREE.Vector3(-0.98, -0.82, -0.09),
        new THREE.Vector3(-1.13, -0.54, 0.04),
        new THREE.Vector3(-1.11, -0.26, 0.115),
        new THREE.Vector3(-1.045, -0.02, 0.132),
    ];
    const leftThumbGeo = buildSmoothFingerGeometry(
        leftThumbPts,
        0.132,
        0.076,
        18,
        26,
        new THREE.Vector3(-1, 0, 0.4)
    );
    const leftThumbMesh = new THREE.Mesh(leftThumbGeo, skinMat);
    leftThumbMesh.castShadow = true;
    leftHandGroup.add(leftThumbMesh);

    const leftThumbNail = new THREE.Mesh(buildConformalNailGeometry(0.078, 0.106, 0.062), nailMat);
    placeNailOnSpline(
        leftThumbNail,
        leftThumbPts[3],
        leftThumbPts[4],
        new THREE.Vector3(-0.85, 0.15, 0.5),
        0.068,
        0.48
    );
    leftHandGroup.add(leftThumbNail);

    // Four Left Fingers wrapping cleanly from behind phone onto right bezel
    const leftGripSpecs = [
        { y: 0.48, rBase: 0.094, rTip: 0.062, reachX: 1.055 },
        { y: 0.14, rBase: 0.098, rTip: 0.065, reachX: 1.048 },
        { y: -0.20, rBase: 0.092, rTip: 0.060, reachX: 1.055 },
        { y: -0.52, rBase: 0.082, rTip: 0.054, reachX: 1.068 },
    ];

    leftGripSpecs.forEach((f, idx) => {
        const yOff = idx * 0.02;
        const pts = [
            new THREE.Vector3(0.16, f.y - 0.14, -0.24),
            new THREE.Vector3(0.76, f.y - 0.06, -0.20),
            new THREE.Vector3(1.135, f.y + 0.01, -0.09),
            new THREE.Vector3(1.145, f.y - 0.01, 0.065),
            new THREE.Vector3(f.reachX, f.y - 0.045 - yOff, 0.132),
        ];
        const wrapGeo = buildSmoothFingerGeometry(
            pts,
            f.rBase,
            f.rTip,
            16,
            24,
            new THREE.Vector3(1, 0, 0.35)
        );
        const wrapMesh = new THREE.Mesh(wrapGeo, skinMat);
        wrapMesh.castShadow = true;
        leftHandGroup.add(wrapMesh);

        const gripNail = new THREE.Mesh(
            buildConformalNailGeometry(f.rTip * 1.05, f.rTip * 1.4, f.rTip * 0.86),
            nailMat
        );
        placeNailOnSpline(gripNail, pts[3], pts[4], new THREE.Vector3(0.75, 0.1, 0.65), f.rTip * 0.72, 0.48);
        leftHandGroup.add(gripNail);
    });

    const leftCuff = new THREE.Mesh(new THREE.CapsuleGeometry(0.36, 0.18, 16, 28), shirtWhiteMat);
    leftCuff.scale.set(1.1, 1.0, 0.78);
    leftCuff.position.set(-0.96, -1.66, -0.30);
    leftCuff.rotation.set(0.06, -0.18, -0.34);
    leftHandGroup.add(leftCuff);

    const leftSleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.42, 0.78, 16, 28), suitNavyMat);
    leftSleeve.scale.set(1.12, 1.0, 0.82);
    leftSleeve.position.set(-1.14, -2.14, -0.33);
    leftSleeve.rotation.set(0.06, -0.18, -0.34);
    leftSleeve.castShadow = true;
    leftHandGroup.add(leftSleeve);

    // -------------------------------------------------------------------------
    // 7. SEAMLESS ANATOMICAL SCULPTED RIGHT VOTING HAND
    // -------------------------------------------------------------------------
    const rightHandRig = new THREE.Group();
    phoneGroup.add(rightHandRig);

    const handPivot = new THREE.Group();
    handPivot.rotation.set(-0.38, 0.22, 0.35);
    rightHandRig.add(handPivot);

    // A) Unified Lofted Metacarpal Palm + Wrist (curved knuckle arch + 4 MCP mounds)
    const sculptedPalm = new THREE.Mesh(buildSculptedPalmAndWristGeometry(false), skinMat);
    sculptedPalm.castShadow = true;
    sculptedPalm.receiveShadow = true;
    handPivot.add(sculptedPalm);

    // B) Index Finger — rooted deep inside palm (y=0.06), passes smoothly through MCP knuckle (y=0.31)
    function getIndexPoints(flex = 0) {
        return [
            new THREE.Vector3(-0.22, 0.06, -0.015), // Buried inside palm!
            new THREE.Vector3(-0.245, 0.31, 0.012), // MCP Knuckle (aligned with palm arch!)
            new THREE.Vector3(-0.26, 0.59, -0.005 - flex * 0.045), // PIP Joint
            new THREE.Vector3(-0.265, 0.83, -0.052 - flex * 0.105), // DIP Joint
            new THREE.Vector3(-0.265, 1.04, -0.12 - flex * 0.18), // Rounded Fingertip Pad
        ];
    }

    const indexGeo = buildSmoothFingerGeometry(getIndexPoints(0), 0.088, 0.059, 20, 30);
    const indexMesh = new THREE.Mesh(indexGeo, skinMat);
    indexMesh.castShadow = true;
    handPivot.add(indexMesh);

    const indexNail = new THREE.Mesh(buildConformalNailGeometry(0.066, 0.096, 0.052), nailMat);
    handPivot.add(indexNail);

    const indexTipMarker = new THREE.Object3D();
    handPivot.add(indexTipMarker);

    // C) Middle Finger — rooted deep inside palm, aligned to mcpXs[1] = -0.075
    function getMiddlePoints(subFlex = 0) {
        return [
            new THREE.Vector3(-0.07, 0.08, -0.015),
            new THREE.Vector3(-0.075, 0.33, 0.016),
            new THREE.Vector3(-0.07, 0.56, -0.055 - subFlex * 0.02),
            new THREE.Vector3(-0.065, 0.49, -0.23 - subFlex * 0.02),
            new THREE.Vector3(-0.065, 0.31, -0.295 - subFlex * 0.015),
        ];
    }
    const middleGeo = buildSmoothFingerGeometry(getMiddlePoints(0), 0.090, 0.061, 18, 26);
    const middleMesh = new THREE.Mesh(middleGeo, skinMat);
    middleMesh.castShadow = true;
    handPivot.add(middleMesh);

    // D) Ring Finger — rooted inside palm, aligned to mcpXs[2] = +0.09
    function getRingPoints(subFlex = 0) {
        return [
            new THREE.Vector3(0.085, 0.06, -0.015),
            new THREE.Vector3(0.09, 0.30, 0.012),
            new THREE.Vector3(0.095, 0.51, -0.065 - subFlex * 0.02),
            new THREE.Vector3(0.09, 0.43, -0.235 - subFlex * 0.02),
            new THREE.Vector3(0.07, 0.26, -0.29 - subFlex * 0.015),
        ];
    }
    const ringGeo = buildSmoothFingerGeometry(getRingPoints(0), 0.084, 0.057, 18, 26);
    const ringMesh = new THREE.Mesh(ringGeo, skinMat);
    ringMesh.castShadow = true;
    handPivot.add(ringMesh);

    const goldRingBand = new THREE.Mesh(new THREE.TorusGeometry(0.083, 0.015, 14, 32), goldMetalMat);
    goldRingBand.position.set(0.092, 0.415, -0.016);
    goldRingBand.rotation.set(1.22, 0.04, -0.05);
    handPivot.add(goldRingBand);

    // E) Pinky Finger — aligned to ulnar arch mcpXs[3] = +0.245 (lower knuckle slope!)
    function getPinkyPoints(subFlex = 0) {
        return [
            new THREE.Vector3(0.22, 0.03, -0.018),
            new THREE.Vector3(0.245, 0.24, 0.004),
            new THREE.Vector3(0.26, 0.41, -0.07 - subFlex * 0.015),
            new THREE.Vector3(0.24, 0.34, -0.215 - subFlex * 0.015),
            new THREE.Vector3(0.20, 0.20, -0.26 - subFlex * 0.01),
        ];
    }
    const pinkyGeo = buildSmoothFingerGeometry(getPinkyPoints(0), 0.074, 0.050, 16, 24);
    const pinkyMesh = new THREE.Mesh(pinkyGeo, skinMat);
    pinkyMesh.castShadow = true;
    handPivot.add(pinkyMesh);

    // F) Thumb — Root buried deep inside palm center (-0.11, -0.34, -0.01) so ZERO sharp cut edge!
    const thumbPts = [
        new THREE.Vector3(-0.11, -0.34, -0.01), // Buried deep inside palm core!
        new THREE.Vector3(-0.27, -0.14, -0.01), // Muscular thenar sweep inside palm
        new THREE.Vector3(-0.37, 0.07, -0.025), // Thumb MCP contour
        new THREE.Vector3(-0.39, 0.27, -0.055), // Thumb IP joint
        new THREE.Vector3(-0.34, 0.43, -0.095), // Tapered thumb tip tucked neatly beside index
    ];
    const thumbGeo = buildSmoothFingerGeometry(
        thumbPts,
        0.132,
        0.070,
        18,
        26,
        new THREE.Vector3(-0.65, 0.15, 0.75)
    );
    const thumbMesh = new THREE.Mesh(thumbGeo, skinMat);
    thumbMesh.castShadow = true;
    handPivot.add(thumbMesh);

    // Conformal nail aligned precisely to thumb's last two spline points (never sticks out!)
    const rightThumbNail = new THREE.Mesh(buildConformalNailGeometry(0.072, 0.102, 0.056), nailMat);
    placeNailOnSpline(
        rightThumbNail,
        thumbPts[3],
        thumbPts[4],
        new THREE.Vector3(-0.65, 0.15, 0.75),
        0.063,
        0.48
    );
    handPivot.add(rightThumbNail);

    // G) Tailored Executive Shirt Cuff & Navy Suit Sleeve
    const rCuff = new THREE.Mesh(new THREE.CapsuleGeometry(0.30, 0.16, 16, 28), shirtWhiteMat);
    rCuff.scale.set(1.12, 1.0, 0.78);
    rCuff.position.set(0.02, -0.76, -0.02);
    handPivot.add(rCuff);

    const rSleeve = new THREE.Mesh(new THREE.CapsuleGeometry(0.35, 0.74, 16, 28), suitNavyMat);
    rSleeve.scale.set(1.14, 1.0, 0.82);
    rSleeve.position.set(0.04, -1.22, -0.03);
    rSleeve.castShadow = true;
    handPivot.add(rSleeve);

    const cuffPin = new THREE.Mesh(new THREE.CylinderGeometry(0.038, 0.038, 0.026, 18), goldMetalMat);
    cuffPin.rotation.x = Math.PI / 2;
    cuffPin.position.set(0.19, -1.02, 0.27);
    handPivot.add(cuffPin);

    // -------------------------------------------------------------------------
    // 8. 3D TOUCH SHOCKWAVE, HOLOGRAM VERIFICATION BADGE & GOLD PARTICLES
    // -------------------------------------------------------------------------
    const touchRingMat = new THREE.MeshBasicMaterial({
        color: 0xfbbf24,
        transparent: true,
        opacity: 0,
        side: THREE.DoubleSide,
    });
    const touchRingMesh = new THREE.Mesh(new THREE.RingGeometry(0.08, 0.13, 36), touchRingMat);
    touchRingMesh.position.z = phoneDepth / 2 + 0.04;
    phoneGroup.add(touchRingMesh);

    const holoBadge = new THREE.Group();
    holoBadge.position.set(0, 0.32, 0.58);
    holoBadge.scale.setScalar(0.001);
    phoneGroup.add(holoBadge);

    holoBadge.add(new THREE.Mesh(new THREE.TorusGeometry(0.36, 0.032, 16, 48), goldMetalMat));

    const holoDisc = new THREE.Mesh(
        new THREE.CylinderGeometry(0.32, 0.32, 0.055, 28),
        new THREE.MeshStandardMaterial({
            color: 0x10b981,
            emissive: 0x059669,
            emissiveIntensity: 0.32,
            roughness: 0.25,
            metalness: 0.2,
            transparent: true,
            opacity: 0.94,
        })
    );
    holoDisc.rotation.x = Math.PI / 2;
    holoBadge.add(holoDisc);

    const checkGroup = new THREE.Group();
    checkGroup.position.z = 0.05;
    const chkShort = new THREE.Mesh(new THREE.CapsuleGeometry(0.036, 0.12, 8, 12), shirtWhiteMat);
    chkShort.position.set(-0.075, -0.025, 0);
    chkShort.rotation.z = 0.78;
    checkGroup.add(chkShort);

    const chkLong = new THREE.Mesh(new THREE.CapsuleGeometry(0.036, 0.24, 8, 12), shirtWhiteMat);
    chkLong.position.set(0.055, 0.02, 0);
    chkLong.rotation.z = -0.68;
    checkGroup.add(chkLong);
    holoBadge.add(checkGroup);

    const PARTICLE_COUNT = 24;
    const particles = [];
    const particleGeo = new THREE.SphereGeometry(0.03, 10, 10);
    for (let i = 0; i < PARTICLE_COUNT; i++) {
        const pMat = new THREE.MeshBasicMaterial({
            color: i % 3 === 0 ? 0x34d399 : 0xfbbf24,
            transparent: true,
            opacity: 0,
        });
        const mesh = new THREE.Mesh(particleGeo, pMat);
        phoneGroup.add(mesh);
        particles.push({ mesh, vx: 0, vy: 0, vz: 0, life: 0, maxLife: 1 });
    }

    function spawnCelebrationParticles(originX, originY) {
        particles.forEach((p, idx) => {
            const angle = (idx / PARTICLE_COUNT) * Math.PI * 2 + Math.random() * 0.4;
            const speed = 0.55 + Math.random() * 1.05;
            p.mesh.position.set(originX + (Math.random() - 0.5) * 0.28, originY, phoneDepth / 2 + 0.08);
            p.vx = Math.cos(angle) * speed * 0.75;
            p.vy = Math.abs(Math.sin(angle)) * speed + 0.5;
            p.vz = 0.32 + Math.random() * 0.6;
            p.life = 0.001;
            p.maxLife = 0.9 + Math.random() * 0.5;
        });
    }

    // -------------------------------------------------------------------------
    // 9. EXACT FINGERTIP TARGETING & CHOREOGRAPHY
    // -------------------------------------------------------------------------
    function canvasToPhoneLocal(cx, cy) {
        return {
            x: (cx / VIRTUAL_W - 0.5) * scrW,
            y: (1 - cy / VIRTUAL_H - 0.5) * scrH,
        };
    }

    const cand1Target = canvasToPhoneLocal(545, 540);
    const voteBtnTarget = canvasToPhoneLocal(410, 1207);
    const restHoverTarget = { x: 0.68, y: -0.48 };

    let lastFlex = -1;
    let lastSymFlex = -1;
    const _indexDorsalHint = new THREE.Vector3(0, 0, 1);
    const _tipDir = new THREE.Vector3();
    const _tipDorsal = new THREE.Vector3();
    const _tipWorld = new THREE.Vector3();

    function updateHandPoseAndTip(tipX, tipY, tipZ, pressAmount) {
        if (Math.abs(pressAmount - lastFlex) > 0.008) {
            lastFlex = pressAmount;
            const pts = getIndexPoints(pressAmount);
            updateSmoothFingerGeometry(indexGeo, pts, 0.088, 0.059, 20, 30);

            if (Math.abs(pressAmount - lastSymFlex) > 0.02 || pressAmount === 0) {
                lastSymFlex = pressAmount;
                const symFlex = pressAmount * 0.45;
                updateSmoothFingerGeometry(middleGeo, getMiddlePoints(symFlex), 0.090, 0.061, 18, 26);
                updateSmoothFingerGeometry(ringGeo, getRingPoints(symFlex), 0.084, 0.057, 18, 26);
                updateSmoothFingerGeometry(pinkyGeo, getPinkyPoints(symFlex), 0.074, 0.050, 16, 24);
            }

            const dipPt = pts[3];
            const tipPt = pts[4];
            placeNailOnSpline(
                indexNail,
                dipPt,
                tipPt,
                _indexDorsalHint,
                0.0525,
                0.48
            );

            _tipDir.subVectors(tipPt, dipPt).normalize();
            _tipDorsal.set(0, -_tipDir.z, _tipDir.y).normalize();
            indexTipMarker.position
                .copy(dipPt)
                .lerp(tipPt, 0.84)
                .addScaledVector(_tipDorsal, -0.050);
        }

        rightHandRig.position.set(0, 0, 0);
        phoneGroup.updateMatrixWorld(true);
        indexTipMarker.getWorldPosition(_tipWorld);
        phoneGroup.worldToLocal(_tipWorld);
        rightHandRig.position.set(
            tipX - _tipWorld.x,
            tipY - _tipWorld.y,
            tipZ - _tipWorld.z
        );
    }

    function smoothstep(edge0, edge1, x) {
        const t = Math.max(0, Math.min(1, (x - edge0) / (edge1 - edge0)));
        return t * t * (3 - 2 * t);
    }

    function lerp(a, b, t) {
        return a + (b - a) * t;
    }

    const pointer = { x: 0, y: 0, targetX: 0, targetY: 0 };
    let cycleClock = 0;
    const CYCLE_DURATION = 6.4;
    let triggeredSelectRipple = false;
    let triggeredVoteBurst = false;

    const screenState = {
        selected: 0,
        voted: false,
        btnPress: 0,
        rippleX: 0,
        rippleY: 0,
        rippleRadius: 10,
        rippleAlpha: 0,
        bannerProgress: 0,
    };

    if (container) {
        container.addEventListener('pointermove', (e) => {
            const rect = container.getBoundingClientRect();
            pointer.targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            pointer.targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
        });

        container.addEventListener('pointerleave', () => {
            pointer.targetX = 0;
            pointer.targetY = 0;
        });

        container.addEventListener('click', () => {
            if (cycleClock < 1.9 || cycleClock > 4.6) {
                cycleClock = 1.95;
                triggeredVoteBurst = false;
                screenState.selected = 1;
            }
        });
    }

    function resizeRenderer() {
        if (!container) return;
        const w = container.clientWidth || 420;
        const h = container.clientHeight || 480;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    resizeRenderer();
    if ('ResizeObserver' in window && container) {
        const ro = new ResizeObserver(resizeRenderer);
        ro.observe(container);
    } else {
        window.addEventListener('resize', resizeRenderer);
    }

    // -------------------------------------------------------------------------
    // 10. VIEWPORT-AWARE ANIMATION LOOP (PAUSES WHEN OFFSCREEN / TAB HIDDEN)
    // -------------------------------------------------------------------------
    const surfaceZ = phoneDepth / 2 + 0.04;
    const hoverZ = surfaceZ + 0.42;
    let lastTime = performance.now();
    let activeRipple3D = { time: 99, x: 0, y: 0, cx: 0, cy: 0 };
    let rafId = null;
    let isCanvasVisible = true;
    let isTabVisible = !document.hidden;

    function triggerTouchEffect(localPt, canvasX, canvasY) {
        activeRipple3D = { time: 0, x: localPt.x, y: localPt.y, cx: canvasX, cy: canvasY };
    }

    function stepScene(now, dt) {
        cycleClock += dt;

        if (cycleClock >= CYCLE_DURATION) {
            cycleClock %= CYCLE_DURATION;
            triggeredSelectRipple = false;
            triggeredVoteBurst = false;
        }

        const t = cycleClock;
        let tipX = restHoverTarget.x;
        let tipY = restHoverTarget.y;
        let tipZ = hoverZ;
        let pressAmt = 0;
        let phonePushZ = 0;

        if (t < 0.9) {
            const p = smoothstep(0.0, 0.9, t);
            tipX = lerp(restHoverTarget.x, cand1Target.x, p);
            tipY = lerp(restHoverTarget.y, cand1Target.y, p);
            tipZ = lerp(hoverZ + 0.1, surfaceZ + 0.22, p);
            screenState.selected = 0;
            screenState.voted = false;
            screenState.btnPress = 0;
            screenState.bannerProgress = 0;
        } else if (t < 1.35) {
            const down = t < 1.1 ? smoothstep(0.9, 1.1, t) : 1 - smoothstep(1.1, 1.35, t);
            tipX = cand1Target.x;
            tipY = cand1Target.y;
            tipZ = lerp(surfaceZ + 0.22, surfaceZ, down);
            pressAmt = down;
            phonePushZ = -down * 0.035;

            if (t >= 1.06) {
                screenState.selected = 1;
                if (!triggeredSelectRipple) {
                    triggeredSelectRipple = true;
                    triggerTouchEffect(cand1Target, 545, 540);
                }
            }
        } else if (t < 2.15) {
            const p = smoothstep(1.35, 2.15, t);
            tipX = lerp(cand1Target.x, voteBtnTarget.x, p);
            tipY = lerp(cand1Target.y, voteBtnTarget.y, p);
            tipZ = surfaceZ + 0.22 + Math.sin(p * Math.PI) * 0.16;
            screenState.selected = 1;
        } else if (t < 2.65) {
            const down = t < 2.38 ? smoothstep(2.15, 2.38, t) : 1 - smoothstep(2.38, 2.65, t);
            tipX = voteBtnTarget.x;
            tipY = voteBtnTarget.y;
            tipZ = lerp(surfaceZ + 0.22, surfaceZ - 0.01, down);
            pressAmt = down * 1.15;
            screenState.btnPress = down;
            phonePushZ = -down * 0.055;

            if (t >= 2.35) {
                screenState.voted = true;
                if (!triggeredVoteBurst) {
                    triggeredVoteBurst = true;
                    triggerTouchEffect(voteBtnTarget, 410, 1207);
                    spawnCelebrationParticles(voteBtnTarget.x, voteBtnTarget.y + 0.35);
                }
            }
        } else if (t < 5.3) {
            const p = smoothstep(2.65, 3.45, t);
            tipX = lerp(voteBtnTarget.x, restHoverTarget.x + 0.16, p);
            tipY = lerp(voteBtnTarget.y, restHoverTarget.y - 0.08, p);
            tipZ = lerp(surfaceZ + 0.22, hoverZ + 0.18, p);
            screenState.selected = 1;
            screenState.voted = true;
            screenState.btnPress = 0;

            const bannerIn = smoothstep(2.45, 2.85, t);
            const bannerOut = 1 - smoothstep(4.85, 5.25, t);
            screenState.bannerProgress = bannerIn * bannerOut;
        } else {
            const p = smoothstep(5.3, 6.4, t);
            tipX = lerp(restHoverTarget.x + 0.16, restHoverTarget.x, p);
            tipY = lerp(restHoverTarget.y - 0.08, restHoverTarget.y, p);
            tipZ = hoverZ + 0.1;
            screenState.selected = 0;
            screenState.voted = false;
            screenState.bannerProgress = 0;
        }

        // Hologram Verification Badge
        let holoScale = 0.001;
        if (t >= 2.38 && t <= 5.15) {
            const popIn = smoothstep(2.38, 2.75, t);
            const popOut = 1 - smoothstep(4.75, 5.15, t);
            const overshoot = t < 2.85 ? 1 + Math.sin(popIn * Math.PI) * 0.14 : 1;
            holoScale = Math.max(0.001, popIn * popOut * overshoot);
        }
        holoBadge.scale.setScalar(holoScale);
        holoBadge.rotation.y = Math.sin(now * 0.0025) * 0.28;
        holoBadge.position.y = 0.35 + Math.sin(now * 0.004) * 0.05;

        // Touch Ripple
        if (activeRipple3D.time < 0.75) {
            activeRipple3D.time += dt;
            const rp = activeRipple3D.time / 0.75;
            touchRingMesh.position.set(activeRipple3D.x, activeRipple3D.y, phoneDepth / 2 + 0.036);
            touchRingMesh.scale.setScalar(1 + rp * 3.4);
            touchRingMat.opacity = (1 - rp) * 0.85;

            screenState.rippleX = activeRipple3D.cx;
            screenState.rippleY = activeRipple3D.cy;
            screenState.rippleRadius = 22 + rp * 95;
            screenState.rippleAlpha = 1 - rp;
        } else {
            touchRingMat.opacity = 0;
            screenState.rippleAlpha = 0;
        }

        // Particles
        particles.forEach((p) => {
            if (p.life > 0) {
                p.life += dt;
                if (p.life >= p.maxLife) {
                    p.life = 0;
                    p.mesh.material.opacity = 0;
                } else {
                    const prog = p.life / p.maxLife;
                    p.mesh.position.x += p.vx * dt;
                    p.mesh.position.y += p.vy * dt;
                    p.mesh.position.z += p.vz * dt;
                    p.vy -= 1.2 * dt;
                    p.mesh.scale.setScalar((1 - prog * 0.6) * 1.15);
                    p.mesh.material.opacity = Math.sin(prog * Math.PI) * 0.95;
                }
            }
        });

        updateHandPoseAndTip(tipX, tipY, tipZ, pressAmt);

        pointer.x += (pointer.targetX - pointer.x) * 0.08;
        pointer.y += (pointer.targetY - pointer.y) * 0.08;

        const floatY = Math.sin(now * 0.0018) * 0.065;
        const floatRotZ = Math.cos(now * 0.0014) * 0.016;

        phoneGroup.position.set(-0.04, 0.22 + floatY, phonePushZ);
        phoneGroup.rotation.y = -0.18 + pointer.x * 0.24;
        phoneGroup.rotation.x = -0.06 - pointer.y * 0.16 - phonePushZ * 0.6;
        phoneGroup.rotation.z = 0.02 + floatRotZ;

        drawBallotScreen(screenState);
        renderer.render(scene, camera);
    }

    const minFrameMs = isSmallViewport || isLowCoreDevice ? 33 : 0;

    function animate(now) {
        if (!isCanvasVisible || !isTabVisible) {
            rafId = null;
            return;
        }
        rafId = requestAnimationFrame(animate);
        const elapsedMs = now - lastTime;
        if (minFrameMs > 0 && elapsedMs < minFrameMs) {
            return;
        }
        const dt = Math.min(0.05, Math.max(0, elapsedMs / 1000));
        lastTime = now;
        stepScene(now, dt);
    }

    function startLoop() {
        if (prefersReducedMotion) {
            cycleClock = 3.2;
            screenState.selected = 1;
            screenState.voted = true;
            screenState.bannerProgress = 1;
            stepScene(performance.now(), 0);
            drawBallotScreen(screenState, true);
            renderer.render(scene, camera);
            return;
        }
        if (rafId === null && isCanvasVisible && isTabVisible) {
            lastTime = performance.now();
            rafId = requestAnimationFrame(animate);
        }
    }

    function stopLoop() {
        if (rafId !== null) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
    }

    if ('IntersectionObserver' in window) {
        const visObserver = new IntersectionObserver(
            (entries) => {
                isCanvasVisible = entries.some((e) => e.isIntersecting);
                if (isCanvasVisible && isTabVisible) {
                    startLoop();
                } else {
                    stopLoop();
                }
            },
            { threshold: 0.01 }
        );
        visObserver.observe(container || canvas);
    }

    document.addEventListener('visibilitychange', () => {
        isTabVisible = !document.hidden;
        if (isCanvasVisible && isTabVisible) {
            startLoop();
        } else {
            stopLoop();
        }
    });

    drawBallotScreen(screenState, true);
    startLoop();
}
