/**
 * Bottom sheet built on Apple's "fluid interfaces" rules (WWDC 2018):
 * - 1:1 tracking with the pointer while dragging (no easing on the way down).
 * - Progressive rubber-band resistance past the fully-open (top) edge.
 * - Open/close decided by release velocity, not by how far it was dragged.
 * - Interruptible: grabbing the sheet mid-animation cancels the spring and
 *   resumes 1:1 tracking from wherever it currently is on screen.
 *
 * No CSS transitions/keyframes drive the motion (they can't be smoothly
 * grabbed and reversed mid-flight). A small analytic spring integrator does
 * every settle animation instead, so it can be retargeted at any instant.
 */

class Spring {
  constructor(value, { dampingRatio = 1, response = 0.35 } = {}) {
    this.value = value;
    this.velocity = 0;
    this.target = value;
    this.setParams(dampingRatio, response);
  }

  setParams(dampingRatio, response) {
    const omega = (2 * Math.PI) / Math.max(response, 0.01);
    this.stiffness = omega * omega;
    this.damping = 2 * dampingRatio * omega;
  }

  setTarget(target, velocity) {
    this.target = target;
    if (velocity !== undefined) this.velocity = velocity;
  }

  // Advances the simulation by dt seconds. Returns the live value.
  step(dt) {
    const displacement = this.value - this.target;
    const springForce = -this.stiffness * displacement;
    const dampingForce = -this.damping * this.velocity;
    const acceleration = springForce + dampingForce;

    this.velocity += acceleration * dt;
    this.value += this.velocity * dt;
    return this.value;
  }

  isSettled() {
    return Math.abs(this.value - this.target) < 0.5 && Math.abs(this.velocity) < 20;
  }
}

// Apple's rubber-band curve from "Designing Fluid Interfaces": resistance
// grows the further past the boundary you pull, it never hard-stops.
function rubberband(overshoot, dimension, constant = 0.55) {
  return (overshoot * dimension * constant) / (dimension + constant * Math.abs(overshoot));
}

// Projects where a flick would coast to, exactly like scroll deceleration,
// so a fast flick can commit to a snap point the finger never reached.
function project(velocityPxPerSec, decelerationRate = 0.998) {
  return ((velocityPxPerSec / 1000) * decelerationRate) / (1 - decelerationRate);
}

export class BottomSheet {
  /**
   * @param {HTMLElement} sheetEl   the panel that slides up
   * @param {HTMLElement} backdropEl the dimming scrim behind it
   * @param {HTMLElement} handleEl  the draggable grab area (defaults to sheetEl)
   */
  constructor(sheetEl, backdropEl, handleEl) {
    this.sheet = sheetEl;
    this.backdrop = backdropEl;
    this.handle = handleEl || sheetEl;

    this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    this.closedY = 0; // measured on open, once we know the sheet's height
    this.y = 0; // current live translateY, 0 = fully open, closedY = fully closed
    this.spring = new Spring(0, { dampingRatio: 1, response: 0.35 });
    this.rafId = null;
    this.lastFrameTime = null;

    this.dragging = false;
    this.grabPointerY = 0;
    this.grabY = 0;
    this.history = []; // {t, y} samples for velocity, last ~100ms

    this.isOpen = false;

    this._onPointerDown = this._onPointerDown.bind(this);
    this._onPointerMove = this._onPointerMove.bind(this);
    this._onPointerUp = this._onPointerUp.bind(this);

    this.handle.addEventListener('pointerdown', this._onPointerDown);
    // setPointerCapture (called on pointerdown) redirects move/up/cancel to
    // the handle for the rest of the gesture, even once the finger leaves it.
    this.handle.addEventListener('pointermove', this._onPointerMove);
    this.handle.addEventListener('pointerup', this._onPointerUp);
    this.handle.addEventListener('pointercancel', this._onPointerUp);
    this.backdrop.addEventListener('pointerdown', () => this.close());
  }

  open() {
    this.closedY = this.sheet.offsetHeight;
    if (!this.isOpen) {
      this.y = this.closedY;
      this._applyTransform(this.y);
    }
    this.isOpen = true;
    this.sheet.setAttribute('aria-hidden', 'false');
    this._cancelSpringLoop();
    this._animateTo(0, 0);
  }

  close() {
    this._cancelSpringLoop();
    this._animateTo(this.closedY, 0);
  }

  _onPointerDown(e) {
    // Catch mid-animation: stop the spring exactly where it visually is,
    // don't let it finish, and start tracking the finger from there.
    this._cancelSpringLoop();

    this.dragging = true;
    this.handle.setPointerCapture(e.pointerId);
    this.grabPointerY = e.clientY;
    this.grabY = this.y;
    this.history = [{ t: performance.now(), y: this.y }];

    this.sheet.classList.add('is-dragging');
  }

  _onPointerMove(e) {
    if (!this.dragging) return;

    const delta = e.clientY - this.grabPointerY;
    let nextY = this.grabY + delta;

    if (nextY < 0) {
      // Past the top edge: progressive resistance, never a hard stop.
      nextY = -rubberband(-nextY, this.sheet.offsetHeight);
    } else if (nextY > this.closedY) {
      nextY = this.closedY; // no need to rubber-band past fully closed
    }

    this.y = nextY;
    this._applyTransform(this.y, true);

    this.history.push({ t: performance.now(), y: this.y });
    const cutoff = performance.now() - 100;
    while (this.history.length > 2 && this.history[0].t < cutoff) this.history.shift();
  }

  _onPointerUp() {
    if (!this.dragging) return;
    this.dragging = false;
    this.sheet.classList.remove('is-dragging');

    const velocity = this._releaseVelocity();
    const VELOCITY_THRESHOLD = 500; // px/s — a clear flick overrides position

    let target;
    if (velocity > VELOCITY_THRESHOLD) {
      target = this.closedY;
    } else if (velocity < -VELOCITY_THRESHOLD) {
      target = 0;
    } else {
      // Slow release: project momentum forward and snap to whichever
      // resting point that projection lands closest to.
      const projected = this.y + project(velocity);
      target = Math.abs(projected - 0) < Math.abs(projected - this.closedY) ? 0 : this.closedY;
    }

    this._animateTo(target, velocity);
  }

  _releaseVelocity() {
    if (this.history.length < 2) return 0;
    const first = this.history[0];
    const last = this.history[this.history.length - 1];
    const dt = (last.t - first.t) / 1000;
    if (dt <= 0) return 0;
    return (last.y - first.y) / dt;
  }

  _animateTo(target, initialVelocity) {
    this.isOpen = target === 0;

    if (this.reducedMotion) {
      // No spring, no rubber-band overshoot: a short, calm cross-fade.
      this.spring = new Spring(this.y, { dampingRatio: 1, response: 0.22 });
    } else {
      // Bounce only when the gesture itself carried momentum (Apple's rule:
      // overshoot on a flick feels right, overshoot on a passive settle doesn't).
      const hasMomentum = Math.abs(initialVelocity) > 100;
      this.spring = new Spring(this.y, {
        dampingRatio: hasMomentum ? 0.8 : 1,
        response: 0.3,
      });
    }
    this.spring.setTarget(target, initialVelocity);
    this._startSpringLoop();
  }

  _startSpringLoop() {
    this.lastFrameTime = null;
    const loop = (now) => {
      if (this.lastFrameTime === null) this.lastFrameTime = now;
      const dt = Math.min((now - this.lastFrameTime) / 1000, 1 / 30);
      this.lastFrameTime = now;

      this.y = this.spring.step(dt);
      this._applyTransform(this.y, true);

      if (this.spring.isSettled()) {
        this.y = this.spring.target;
        this._applyTransform(this.y, false);
        this.rafId = null;
        if (this.y >= this.closedY) {
          this.sheet.setAttribute('aria-hidden', 'true');
        }
        return;
      }
      this.rafId = requestAnimationFrame(loop);
    };
    this.rafId = requestAnimationFrame(loop);
  }

  _cancelSpringLoop() {
    if (this.rafId !== null) {
      cancelAnimationFrame(this.rafId);
      this.rafId = null;
    }
  }

  _applyTransform(y, dragging) {
    // transform/opacity only — both are compositor-friendly, never layout.
    this.sheet.style.transform = `translateY(${y}px)`;
    const progress = 1 - Math.min(Math.max(y / this.closedY, 0), 1);
    this.backdrop.style.opacity = String(progress * 0.5);
    this.backdrop.style.pointerEvents = progress > 0.02 ? 'auto' : 'none';
    if (!dragging) this.sheet.style.willChange = progress > 0 && progress < 1 ? 'transform' : 'auto';
  }
}
