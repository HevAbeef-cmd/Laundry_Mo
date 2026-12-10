@extends('layouts.app')

@section('title', 'Sign In')

@push('styles')
<style>
    .login-shell {
        min-height: calc(100vh - 90px);
        position: relative;
        z-index: 1;
    }

    .login-form-card {
        border: 1px solid var(--border-subtle);
        border-radius: 1.15rem;
        background-color: var(--bg-surface);
        box-shadow: 0 24px 60px -15px rgba(0, 0, 0, 0.14), 0 4px 16px -4px rgba(0, 0, 0, 0.06);
        backdrop-filter: blur(8px);
    }

    .login-art-stage {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        perspective: 1100px;
    }

    .dotted-washer-wrap {
        position: relative;
        width: 100%;
        height: 620px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: grab;
        touch-action: none;
        transform-style: preserve-3d;
        transition: transform 0.15s ease-out;
    }

    .dotted-washer-wrap:active {
        cursor: grabbing;
    }

    #dottedWasherCanvas {
        width: 100%;
        height: 100%;
        display: block;
    }

    .washer-floor-shadow {
        width: 56%;
        height: 24px;
        margin-top: -18px;
        border-radius: 50%;
        background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.24) 0%, transparent 72%);
        filter: blur(6px);
        pointer-events: none;
    }

    [data-bs-theme="dark"] .washer-floor-shadow,
    [data-theme="dark"] .washer-floor-shadow {
        background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.14) 0%, transparent 72%);
    }

    .login-form-panel .input-group-text {
        background-color: var(--bg-surface-elevated);
        border-color: var(--border-subtle);
        color: var(--text-muted);
    }

    .login-form-panel .form-control {
        border-color: var(--border-subtle);
        padding-top: 0.62rem;
        padding-bottom: 0.62rem;
    }

    .login-form-panel .form-control:focus {
        border-color: var(--text-main);
        box-shadow: 0 0 0 0.2rem rgba(128, 128, 128, 0.18);
    }

    @media (max-width: 767.98px) {
        .login-shell {
            min-height: auto;
        }
        .dotted-washer-wrap {
            height: 280px;
        }
    }
</style>
@endpush

@section('content')
@include('partials.washer-rain')

<div class="row justify-content-center align-items-center login-shell py-3 py-lg-4">
    <div class="col-12 col-xl-11">
        <div class="row g-4 g-lg-5 align-items-center">
            <!-- Left Side: Giant 3D Interactive Dotted Washing Machine -->
            <div class="col-md-7 login-art-stage order-1">
                <div class="dotted-washer-wrap" id="dottedWasherWrap">
                    <canvas id="dottedWasherCanvas" aria-label="Interactive 3D dotted washing machine graphic"></canvas>
                </div>
                <div class="washer-floor-shadow"></div>
                <p class="text-muted small mt-2 mb-0 opacity-75">
                    <i class="bi bi-cursor me-1"></i> Hover or drag across the washing machine to interact
                </p>
            </div>

            <!-- Right Side: Sign-In Form Box -->
            <div class="col-md-5 order-2">
                <article class="card login-form-card login-form-panel p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <span class="badge bg-surface-elevated text-body border px-2 py-1 mb-2" style="font-size: 0.7rem; letter-spacing: 0.06em;">
                                <i class="bi bi-droplet-half me-1"></i> OPERATIONS PORTAL
                            </span>
                            <h1 class="h3 mb-1" style="font-weight: 900; letter-spacing: -0.03em;">
                                {{ \App\Models\Setting::get('shop_name', 'Laundry man') }}
                            </h1>
                            <p class="text-muted small mb-0">Sign in to manage orders, customers, and daily sales.</p>
                        </div>
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary border-0"
                                id="loginThemeToggle"
                                title="Switch Light / Dark Theme"
                                aria-label="Switch Light or Dark Theme">
                            <i class="bi bi-sun-fill" id="themeIcon"></i>
                        </button>
                    </div>

                    <!-- Sign-in form (forms/autofill-sign-in-form.md) -->
                    <form method="POST" action="{{ route('login') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="Enter your email address"
                                       required
                                       autocomplete="username"
                                       autocorrect="off"
                                       autocapitalize="none"
                                       spellcheck="false"
                                       enterkeyhint="next"
                                       autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label small fw-semibold mb-0">Password <span class="text-danger">*</span></label>
                                <button type="button"
                                        id="togglePasswordBtn"
                                        class="btn btn-sm btn-link text-decoration-none p-0 text-muted"
                                        aria-pressed="false"
                                        aria-label="Show password in plain text">
                                    <i class="bi bi-eye me-1" id="togglePasswordIcon"></i> <span id="togglePasswordText">Show</span>
                                </button>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       required
                                       autocomplete="current-password"
                                       enterkeyhint="done">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check mb-0">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">Remember my session</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Sign In
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center">
                        <p class="text-muted small mb-2">Customer checking a laundry order?</p>
                        <a href="{{ route('track.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-qr-code-scan me-1"></i> Open Public Order Tracker
                        </a>
                        <div class="mt-3">
                            <a href="{{ route('privacy') }}" class="small text-muted text-decoration-underline">
                                <i class="bi bi-shield-check me-1"></i>Privacy Policy (RA 10173)
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password unmasking toggle
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passInput = document.getElementById('password');
        const toggleIcon = document.getElementById('togglePasswordIcon');
        const toggleText = document.getElementById('togglePasswordText');

        if (toggleBtn && passInput) {
            toggleBtn.addEventListener('click', function() {
                const isShowing = passInput.type === 'text';
                passInput.type = isShowing ? 'password' : 'text';
                this.setAttribute('aria-pressed', (!isShowing).toString());
                toggleIcon.className = isShowing ? 'bi bi-eye me-1' : 'bi bi-eye-slash me-1';
                toggleText.textContent = isShowing ? 'Show' : 'Hide';
            });
        }

        // Theme toggle
        const themeBtn = document.getElementById('loginThemeToggle');
        if (themeBtn && typeof setAppTheme === 'function') {
            themeBtn.addEventListener('click', function() {
                const current = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
                setAppTheme(current === 'dark' ? 'light' : 'dark');
            });
        }

        // True 3D Point-Cloud Washing Machine (no raster jagged edges)
        const canvas = document.getElementById('dottedWasherCanvas');
        const wrap = document.getElementById('dottedWasherWrap');
        if (!canvas || !wrap) return;

        const ctx = canvas.getContext('2d');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let dots = [];
        let width = 0;
        let height = 0;
        let dpr = Math.min(window.devicePixelRatio || 1, 2);
        const pointer = { x: -9999, y: -9999, nx: 0, ny: 0, active: false, lookActive: false, dragging: false };

        function addPoint(ox, oy, oz, r, a, accent = false, swirlCenterY = null) {
            dots.push({
                ox, oy, oz,
                x: width / 2 + ox,
                y: height / 2 + oy,
                vx: 0, vy: 0,
                r, a, accent,
                swirl: swirlCenterY !== null,
                cy: swirlCenterY || 0,
                angle: swirlCenterY !== null ? Math.atan2(oy - swirlCenterY, ox) : 0,
                dist: swirlCenterY !== null ? Math.hypot(ox, oy - swirlCenterY) : 0
            });
        }

        function build3DWasher() {
            const rect = wrap.getBoundingClientRect();
            width = Math.max(260, Math.floor(rect.width));
            height = Math.max(260, Math.floor(rect.height));
            dpr = Math.min(window.devicePixelRatio || 1, 2);

            canvas.width = width * dpr;
            canvas.height = height * dpr;
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            dots = [];
            const s = Math.min(width, height) * 0.255; // generous margin so top/bottom never clip
            const W = s * 0.88;
            const H = s * 1.18;
            const D = s * 0.78;

            // 1. Rounded 3D Cabinet Edges (smoothly beveled corners, dense points)
            const R = s * 0.14; // corner radius
            const edgeSteps = 38;
            const arcSteps = 8;

            function addLine(x1, y1, z1, x2, y2, z2, steps = edgeSteps) {
                for (let k = 0; k <= steps; k++) {
                    const t = k / steps;
                    addPoint(x1 + (x2 - x1) * t, y1 + (y2 - y1) * t, z1 + (z2 - z1) * t, 1.75, 0.9);
                }
            }

            // Rounded perimeter loops for front (Z=+D) and back (Z=-D)
            [D, -D].forEach(z => {
                // Straight segments inset by corner radius R
                addLine(-W + R, -H, z,  W - R, -H, z); // top
                addLine(-W + R,  H, z,  W - R,  H, z); // bottom
                addLine(-W, -H + R, z, -W,  H - R, z); // left
                addLine( W, -H + R, z,  W,  H - R, z); // right

                // 4 rounded corner arcs
                const cornerCenters = [
                    [ W - R, -H + R, -Math.PI / 2, 0],
                    [ W - R,  H - R,  0, Math.PI / 2],
                    [-W + R,  H - R,  Math.PI / 2, Math.PI],
                    [-W + R, -H + R,  Math.PI, Math.PI * 1.5],
                ];
                cornerCenters.forEach(([ccx, ccy, a0, a1]) => {
                    for (let k = 1; k < arcSteps; k++) {
                        const ang = a0 + (a1 - a0) * (k / arcSteps);
                        addPoint(ccx + Math.cos(ang) * R, ccy + Math.sin(ang) * R, z, 1.65, 0.85);
                    }
                });
            });

            // 4 Depth edges inset slightly from corners for smooth bevel look
            const dInset = R * 0.45;
            [
                [-W + dInset, -H + dInset],
                [ W - dInset, -H + dInset],
                [ W - dInset,  H - dInset],
                [-W + dInset,  H - dInset],
            ].forEach(([cxp, cyp]) => {
                addLine(cxp, cyp, -D + dInset, cxp, cyp, D - dInset, 30);
            });

            // 2. Dense Cabinet Face Dot Grids (all 6 faces)
            const gridStep = 8;
            for (let x = -W + gridStep; x <= W - gridStep; x += gridStep) {
                for (let z = -D + gridStep; z <= D - gridStep; z += gridStep) {
                    addPoint(x, -H, z, 1.15, 0.34); // top face
                    addPoint(x,  H, z, 1.0,  0.22); // bottom face
                }
            }
            for (let y = -H + gridStep; y <= H - gridStep; y += gridStep) {
                for (let z = -D + gridStep; z <= D - gridStep; z += gridStep) {
                    addPoint( W, y, z, 1.15, 0.32); // right side face
                    addPoint(-W, y, z, 1.15, 0.32); // left side face
                }
            }
            // Front & back face dense grid outside the drum circle
            const drumY = H * 0.16;
            const drumR = W * 0.64;
            for (let x = -W + gridStep; x <= W - gridStep; x += gridStep) {
                for (let y = -H + gridStep; y <= H - gridStep; y += gridStep) {
                    addPoint(x, y, -D, 1.0, 0.20); // back face
                    if (Math.hypot(x, y - drumY) > drumR * 1.04) {
                        addPoint(x, y, D, 1.15, 0.34); // front face
                    }
                }
            }

            // 3. Control Panel Divider + Detergent Drawer + Glowing Dial
            const panelY = -H * 0.54;
            for (let x = -W; x <= W; x += 8) {
                addPoint(x, panelY, D + 2, 1.5, 0.7);
            }
            // Detergent drawer rectangle
            const dw = W * 0.42, dh = H * 0.12, dx0 = -W * 0.56, dy0 = -H * 0.76;
            for (let x = dx0 - dw/2; x <= dx0 + dw/2; x += 8) {
                addPoint(x, dy0 - dh/2, D + 4, 1.35, 0.65);
                addPoint(x, dy0 + dh/2, D + 4, 1.35, 0.65);
            }
            // Glowing 3D Dial in center-top
            const dialY = -H * 0.76;
            for (let rRing = 10; rRing <= 20; rRing += 5) {
                const count = Math.floor(rRing * 1.4);
                for (let i = 0; i < count; i++) {
                    const ang = (i / count) * Math.PI * 2;
                    addPoint(Math.cos(ang) * rRing, dialY + Math.sin(ang) * rRing, D + 8, 1.75, 0.95, true);
                }
            }
            // Status LED dots on right of control panel
            for (let i = 0; i < 4; i++) {
                addPoint(W * 0.38 + i * 11, dialY - 5, D + 5, 1.6, 0.9, i === 0);
                addPoint(W * 0.38 + i * 11, dialY + 6, D + 5, 1.4, 0.6);
            }

            // 4. 3D Protruding Chrome Drum Bezel (dense concentric 3D rings)
            const bezelRings = [
                { r: drumR,        z: D + 14, size: 2.1, alpha: 0.95, accent: false },
                { r: drumR * 0.94, z: D + 18, size: 1.9, alpha: 0.90, accent: false },
                { r: drumR * 0.87, z: D + 14, size: 1.7, alpha: 0.80, accent: false },
                { r: drumR * 0.78, z: D + 6,  size: 1.5, alpha: 0.65, accent: false },
                { r: drumR * 0.66, z: D - 10, size: 1.35, alpha: 0.50, accent: false },
                { r: drumR * 0.50, z: D - 24, size: 1.2, alpha: 0.38, accent: false },
            ];
            bezelRings.forEach(ring => {
                const count = Math.floor(ring.r * 1.35);
                for (let i = 0; i < count; i++) {
                    const ang = (i / count) * Math.PI * 2;
                    addPoint(
                        Math.cos(ang) * ring.r,
                        drumY + Math.sin(ang) * ring.r,
                        ring.z,
                        ring.size,
                        ring.alpha,
                        ring.accent
                    );
                }
            });

            // 5. Animated Water/Bubble Swirl Inside Drum
            for (let i = 0; i < 84; i++) {
                const t = i / 84;
                const ang = t * Math.PI * 4;
                const rad = drumR * (0.15 + t * 0.52);
                addPoint(
                    Math.cos(ang) * rad,
                    drumY + Math.sin(ang) * rad,
                    D - 14 + t * 10,
                    1.6,
                    0.75,
                    i % 3 === 0,
                    drumY
                );
            }
        }

        let baseAngleY = 0; // straight-on at rest
        let baseAngleX = 0;
        let tiltX = 0;
        let tiltY = 0;
        let spinPhase = 0;

        function render() {
            ctx.clearRect(0, 0, width, height);
            const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark' || document.documentElement.getAttribute('data-theme') === 'dark';
            const baseDotColor = isDark ? '#f4f4f5' : '#09090b';
            const accentColor = isDark ? '#38bdf8' : '#0284c7';

            if (!reducedMotion) {
                spinPhase += 0.015;
            }

            const targetTiltY = (!reducedMotion && pointer.lookActive)
                ? -pointer.nx * 0.45
                : 0;
            const targetTiltX = (!reducedMotion && pointer.lookActive)
                ? -pointer.ny * 0.28
                : 0;

            tiltX += (targetTiltX - tiltX) * 0.09;
            tiltY += (targetTiltY - tiltY) * 0.09;

            const cosY = Math.cos(tiltY);
            const sinY = Math.sin(tiltY);
            const cosX = Math.cos(tiltX);
            const sinX = Math.sin(tiltX);
            const fov = 1150;
            const cx = width / 2;
            const cy = height * 0.53;

            const interactRadius = pointer.dragging ? 120 : 85;
            const forceStrength = pointer.dragging ? 16 : 9;

            for (let i = 0; i < dots.length; i++) {
                const d = dots[i];
                let lx = d.ox;
                let ly = d.oy;

                if (d.swirl && !reducedMotion) {
                    const ang = d.angle + spinPhase;
                    lx = Math.cos(ang) * d.dist;
                    ly = d.cy + Math.sin(ang) * d.dist;
                }

                const x1 = lx * cosY - d.oz * sinY;
                const z1 = d.oz * cosY + lx * sinY;
                const y2 = ly * cosX - z1 * sinX;
                const z2 = z1 * cosX + ly * sinX;

                const perspective = fov / (fov - z2);
                const targetX = cx + x1 * perspective;
                const targetY = cy + y2 * perspective;

                if (!reducedMotion && pointer.active) {
                    const dx = d.x - pointer.x;
                    const dy = d.y - pointer.y;
                    const dist = Math.hypot(dx, dy);

                    if (dist < interactRadius && dist > 0.01) {
                        const force = (1 - dist / interactRadius) * forceStrength;
                        d.vx += (dx / dist) * force;
                        d.vy += (dy / dist) * force;
                    }
                }

                d.vx += (targetX - d.x) * 0.14;
                d.vy += (targetY - d.y) * 0.14;
                d.vx *= 0.78;
                d.vy *= 0.78;
                d.x += d.vx;
                d.y += d.vy;

                const speed = Math.abs(d.vx) + Math.abs(d.vy);
                const drawR = Math.min(3.8, (d.r * perspective) + speed * 0.06);

                ctx.fillStyle = (d.accent || speed > 2.2) ? accentColor : baseDotColor;
                ctx.globalAlpha = Math.min(1, d.a * (0.7 + perspective * 0.3) + speed * 0.05);
                ctx.beginPath();
                ctx.arc(d.x, d.y, drawR, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.globalAlpha = 1;
            requestAnimationFrame(render);
        }

        function updateLook(e) {
            const rect = canvas.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            pointer.nx = Math.max(-1, Math.min(1, (e.clientX - cx) / Math.max(1, rect.width * 0.8)));
            pointer.ny = Math.max(-1, Math.min(1, (e.clientY - cy) / Math.max(1, rect.height * 0.8)));
            pointer.lookActive = true;
        }

        function updatePointer(e) {
            const rect = canvas.getBoundingClientRect();
            pointer.x = e.clientX - rect.left;
            pointer.y = e.clientY - rect.top;
            pointer.active = true;
            updateLook(e);
        }

        window.addEventListener('pointermove', updateLook);
        wrap.addEventListener('pointerdown', function(e) {
            pointer.dragging = true;
            updatePointer(e);
        });
        wrap.addEventListener('pointermove', updatePointer);
        window.addEventListener('pointerup', function() {
            pointer.dragging = false;
        });
        wrap.addEventListener('pointerleave', function() {
            pointer.active = false;
            pointer.dragging = false;
        });
        document.addEventListener('pointerleave', function() {
            pointer.lookActive = false;
        });

        window.addEventListener('resize', build3DWasher);

        build3DWasher();
        render();
    });
</script>
@endpush
