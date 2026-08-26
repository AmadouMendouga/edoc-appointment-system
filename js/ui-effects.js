/**
 * Small, dependency-free ports of two ui.aceternity.com patterns, wired to
 * classes already used across the site so a single include covers every page.
 *
 * - Card Spotlight: a radial glow that follows the cursor on dashboard cards
 *   and stat tiles. CSS reads --spot-x/--spot-y (see css/main.css).
 * - Stateful Button: disables the submit button and shows a loading sweep
 *   for the round-trip after a form is submitted, so a click never looks
 *   like it did nothing (the site audit flagged this as a double-booking risk).
 */

function initCardSpotlight() {
  const cards = document.querySelectorAll('.dashboard-items, .sub-table, .spotlight-card');
  cards.forEach((card) => {
    card.addEventListener('pointermove', (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--spot-x', `${e.clientX - rect.left}px`);
      card.style.setProperty('--spot-y', `${e.clientY - rect.top}px`);
      card.classList.add('is-spotlit');
    });
    card.addEventListener('pointerleave', () => {
      card.classList.remove('is-spotlit');
    });
  });
}

function initStatefulButtons() {
  // Listen on click, not submit: this project opens some <form> tags mid
  // <tr>, which the HTML parser's table foster-parenting detaches from the
  // form's DOM subtree. The browser still submits them correctly (the
  // control keeps a .form owner), but doesn't reliably dispatch a listenable
  // 'submit' event for that detached form in this configuration, verified by
  // testing a listener directly on the form element. The click on the
  // button itself is unaffected by any of this, so it's the reliable hook.
  document.querySelectorAll('input[type="submit"], button[type="submit"]').forEach((submitter) => {
    submitter.addEventListener('click', () => {
      if (submitter.disabled) return;
      // Native validation (required/pattern) can silently block the actual
      // submission; don't lock the button into a loading state it can never
      // leave when that happens.
      if (submitter.form && !submitter.form.checkValidity()) return;
      submitter.classList.add('is-loading');
      // Deferred to the next tick: disabling a submit control synchronously,
      // inside its own click handler, can cancel the browser's default
      // submit action in some engines. Letting the click finish first keeps
      // the real submission intact; the page navigates away moments later
      // regardless, so the delay is never visible.
      setTimeout(() => { submitter.disabled = true; }, 0);
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initCardSpotlight();
  initStatefulButtons();
});
