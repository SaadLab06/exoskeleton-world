<?php
/**
 * Exoskeleton World - multi-step lead quiz.
 * Ported from exosquelette.fr, re-themed to the site palette/fonts and translated to English.
 * Fully self-contained (inline CSS + JS) so it is immune to stale-CDN asset caching.
 * To go live: set webhookUrl in the CONFIG block below (currently the placeholder = demo mode).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<style id="ev-quiz-css">

:root {
  --quiz-orange: #1E3A8A;
  --quiz-orange-h: #152C66;
  --quiz-orange-light: #EEF3FB;
  --quiz-orange-mid: #D6E2F5;
  --quiz-blue: #2B5FCC;
  --quiz-blue-light: #EFF6FF;
  --quiz-dark: #101319;
  --quiz-gray-100: #F6F6F4;
  --quiz-gray-200: #EBEBEB;
  --quiz-gray-400: #AAAAAA;
  --quiz-gray-600: #555;
  --quiz-white: #fff;
  --quiz-font-d: 'Saira', sans-serif;
  --quiz-font-b: 'Hanken Grotesk', sans-serif;
}

/* Overlay */
#quizOverlay {
  display: none;
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  z-index: 999999;
  justify-content: center;
  align-items: center;
  padding: 16px;
  backdrop-filter: blur(3px);
  -webkit-backdrop-filter: blur(3px);
}
#quizOverlay.visible {
  display: flex;
  animation: quizFadeIn 0.3s ease;
}
@keyframes quizFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* Popup container */
#quizOverlay .popup {
  background: var(--quiz-white);
  border-radius: 16px;
  box-shadow: 0 8px 36px rgba(0,0,0,.18);
  width: 100%;
  max-width: 520px;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  z-index: 1000000;
}

/* Reset WP theme conflicts */
#quizOverlay * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/* Close button */
#quizOverlay .popup-close {
  position: absolute;
  top: 12px; right: 12px;
  background: rgba(255,255,255,.2);
  border: none;
  border-radius: 50%;
  width: 30px; height: 30px;
  font-size: .9rem;
  cursor: pointer;
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  transition: background .15s;
}
#quizOverlay .popup-close:hover {
  background: rgba(255,255,255,.35);
}

/* Header */
#quizOverlay .popup-header {
  background: linear-gradient(135deg, var(--quiz-orange) 0%, var(--quiz-orange-h) 100%);
  padding: 24px 28px 18px;
  color: #fff;
}
#quizOverlay .popup-header.pro {
  background: linear-gradient(135deg, var(--quiz-blue) 0%, #0F4C8A 100%);
}
#quizOverlay .ptag {
  display: inline-block;
  background: rgba(255,255,255,.2);
  border-radius: 20px;
  padding: 3px 12px;
  font-size: .7rem;
  font-weight: 700;
  letter-spacing: .05em;
  margin-bottom: 10px;
}
#quizOverlay .popup-header h2 {
  font-family: var(--quiz-font-d);
  font-size: 1.5rem;
  font-weight: 900;
  margin-bottom: 4px;
  line-height: 1.2;
  color: #fff;
}
#quizOverlay .popup-header p {
  font-size: .82rem;
  opacity: .88;
  color: #fff;
}

/* Progress bar */
#quizOverlay .progress-wrap {
  padding: 12px 28px 0;
  background: var(--quiz-white);
}
#quizOverlay .progress-info {
  display: flex;
  justify-content: space-between;
  font-size: .74rem;
  color: var(--quiz-gray-600);
  margin-bottom: 5px;
}
#quizOverlay .progress-bar {
  height: 5px;
  background: var(--quiz-gray-200);
  border-radius: 3px;
  overflow: hidden;
}
#quizOverlay .progress-fill {
  height: 100%;
  background: var(--quiz-orange);
  border-radius: 3px;
  transition: width .4s ease;
}
#quizOverlay .progress-fill.pro {
  background: var(--quiz-blue);
}

/* Body */
#quizOverlay .popup-body {
  padding: 18px 28px 22px;
}
#quizOverlay .step {
  display: none;
}
#quizOverlay .step.active {
  display: block;
  animation: quizStepIn .22s ease;
}
@keyframes quizStepIn {
  from { opacity: 0; transform: translateX(10px); }
  to { opacity: 1; transform: translateX(0); }
}
#quizOverlay .step-question {
  font-size: .96rem;
  font-weight: 700;
  color: var(--quiz-dark);
  margin-bottom: 6px;
  line-height: 1.4;
  font-family: var(--quiz-font-b);
}
#quizOverlay .step-hint {
  font-size: .74rem;
  color: var(--quiz-gray-400);
  margin-bottom: 14px;
  display: flex;
  align-items: center;
  gap: 5px;
}
#quizOverlay .step-hint::before {
  content: 'ℹ️';
  font-size: .8rem;
}

/* Profile buttons (step 1) */
#quizOverlay .profil-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-bottom: 4px;
}
#quizOverlay .profil-btn {
  border: 2.5px solid var(--quiz-gray-200);
  border-radius: 12px;
  padding: 20px 14px;
  background: var(--quiz-white);
  cursor: pointer;
  text-align: center;
  transition: all .2s;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  font-family: var(--quiz-font-b);
}
#quizOverlay .profil-btn:hover {
  transform: translateY(-2px);
}
#quizOverlay .profil-btn.p-part:hover,
#quizOverlay .profil-btn.p-part.selected {
  border-color: var(--quiz-orange);
  background: var(--quiz-orange-light);
}
#quizOverlay .profil-btn.p-pro:hover,
#quizOverlay .profil-btn.p-pro.selected {
  border-color: var(--quiz-blue);
  background: var(--quiz-blue-light);
}
#quizOverlay .profil-icon {
  font-size: 2rem;
}
#quizOverlay .profil-label {
  font-size: .92rem;
  font-weight: 800;
  color: var(--quiz-dark);
}
#quizOverlay .profil-sub {
  font-size: .74rem;
  color: var(--quiz-gray-600);
}
#quizOverlay .profil-btn.p-part.selected .profil-label::after {
  content: ' ✓';
  color: var(--quiz-orange);
}
#quizOverlay .profil-btn.p-pro.selected .profil-label::after {
  content: ' ✓';
  color: var(--quiz-blue);
}

/* Options grid (steps 2-4) */
#quizOverlay .options-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 9px;
}
#quizOverlay .options-grid.cols1 {
  grid-template-columns: 1fr;
}
#quizOverlay .option-btn {
  border: 2px solid var(--quiz-gray-200);
  border-radius: 10px;
  padding: 13px 11px;
  background: var(--quiz-white);
  cursor: pointer;
  text-align: left;
  transition: all .15s;
  display: flex;
  flex-direction: column;
  gap: 3px;
  font-family: var(--quiz-font-b);
  position: relative;
}
#quizOverlay .option-btn:hover {
  border-color: var(--quiz-orange);
  background: var(--quiz-orange-light);
  transform: translateY(-1px);
}
#quizOverlay .option-btn.selected {
  border-color: var(--quiz-orange);
  background: var(--quiz-orange-light);
}
#quizOverlay .option-btn.selected-pro {
  border-color: var(--quiz-blue);
  background: var(--quiz-blue-light);
}
#quizOverlay .option-btn.selected-pro:hover {
  border-color: var(--quiz-blue);
  background: var(--quiz-blue-light);
}
#quizOverlay .popup-header.pro ~ .popup-body .option-btn:hover {
  border-color: var(--quiz-blue);
  background: var(--quiz-blue-light);
}
#quizOverlay .option-btn .opt-emoji {
  font-size: 1.25rem;
}
#quizOverlay .option-btn .opt-label {
  font-size: .86rem;
  font-weight: 700;
  color: var(--quiz-dark);
}
#quizOverlay .option-btn .opt-sub {
  font-size: .72rem;
  color: var(--quiz-gray-600);
}

/* Checkmark indicator */
#quizOverlay .check-indicator {
  position: absolute;
  top: 8px; right: 8px;
  width: 18px; height: 18px;
  border-radius: 50%;
  border: 2px solid var(--quiz-gray-200);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: .65rem;
  color: transparent;
  transition: all .15s;
  background: var(--quiz-white);
}
#quizOverlay .option-btn.selected .check-indicator {
  background: var(--quiz-orange);
  border-color: var(--quiz-orange);
  color: #fff;
}
#quizOverlay .option-btn.selected-pro .check-indicator {
  background: var(--quiz-blue);
  border-color: var(--quiz-blue);
  color: #fff;
}

/* Navigation */
#quizOverlay .step-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 14px;
}
#quizOverlay .btn-back {
  background: none;
  border: none;
  color: var(--quiz-gray-600);
  font-size: .84rem;
  cursor: pointer;
  padding: 6px 0;
  font-family: var(--quiz-font-b);
}
#quizOverlay .btn-back:hover {
  color: var(--quiz-dark);
}
#quizOverlay .btn-next {
  background: var(--quiz-orange);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 10px 22px;
  font-size: .88rem;
  font-weight: 700;
  cursor: pointer;
  margin-left: auto;
  font-family: var(--quiz-font-b);
  transition: background .15s;
}
#quizOverlay .btn-next.pro-style {
  background: var(--quiz-blue);
}
#quizOverlay .btn-next:hover {
  opacity: .9;
}
#quizOverlay .btn-next:disabled {
  background: var(--quiz-gray-200);
  color: var(--quiz-gray-400);
  cursor: not-allowed;
}

/* Email step */
#quizOverlay .result-preview {
  border-radius: 10px;
  padding: 13px 14px;
  margin-bottom: 14px;
  display: flex;
  align-items: flex-start;
  gap: 12px;
}
#quizOverlay .result-preview.part {
  background: var(--quiz-orange-light);
  border: 1px solid var(--quiz-orange-mid);
}
#quizOverlay .result-preview.pro {
  background: var(--quiz-blue-light);
  border: 1px solid #BFDBFE;
}
#quizOverlay .gift-icon {
  font-size: 1.8rem;
  flex-shrink: 0;
  margin-top: 2px;
}
#quizOverlay .result-preview p {
  font-size: .82rem;
  color: var(--quiz-gray-600);
  line-height: 1.55;
}
#quizOverlay .result-preview strong {
  color: var(--quiz-dark);
  font-size: .88rem;
  display: block;
  margin-bottom: 4px;
}

#quizOverlay .form-group {
  margin-bottom: 10px;
}
#quizOverlay .form-group label.required-pro::after {
  content: " *";
  color: #e23;
  font-weight: 700;
}
#quizOverlay .form-group label {
  display: block;
  font-size: .74rem;
  font-weight: 700;
  color: var(--quiz-gray-600);
  margin-bottom: 4px;
  text-transform: uppercase;
  letter-spacing: .04em;
  font-family: var(--quiz-font-b);
}
#quizOverlay .form-group input {
  width: 100%;
  border: 1.5px solid var(--quiz-gray-200);
  border-radius: 8px;
  padding: 9px 13px;
  font-size: .9rem;
  outline: none;
  transition: border-color .15s;
  font-family: var(--quiz-font-b);
  background: var(--quiz-white);
  color: var(--quiz-dark);
}
#quizOverlay .form-group input:focus {
  border-color: var(--quiz-orange);
}
#quizOverlay .form-group input.pro-focus:focus {
  border-color: var(--quiz-blue);
}
#quizOverlay .form-group select {
  width: 100%;
  border: 1.5px solid var(--quiz-gray-200);
  border-radius: 8px;
  padding: 9px 13px;
  font-size: .9rem;
  outline: none;
  transition: border-color .15s;
  font-family: var(--quiz-font-b);
  background: var(--quiz-white);
  color: var(--quiz-dark);
  cursor: pointer;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23555' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 32px;
}
#quizOverlay .form-group select:focus {
  border-color: var(--quiz-orange);
}
#quizOverlay .form-group select.pro-focus:focus {
  border-color: var(--quiz-blue);
}
/* "Autre" free-text input */
#quizOverlay .autre-input-wrap {
  margin-top: 9px;
}
#quizOverlay .autre-input {
  width: 100%;
  border: 1.5px solid var(--quiz-gray-200);
  border-radius: 8px;
  padding: 9px 13px;
  font-size: .85rem;
  outline: none;
  transition: border-color .15s;
  font-family: var(--quiz-font-b);
  background: var(--quiz-white);
  color: var(--quiz-dark);
}
#quizOverlay .autre-input:focus {
  border-color: var(--quiz-orange);
}
#quizOverlay .autre-input.pro-focus:focus {
  border-color: var(--quiz-blue);
}

#quizOverlay .form-row {
  display: flex;
  gap: 10px;
}
#quizOverlay .form-row .form-group {
  flex: 1;
}
#quizOverlay .optional-tag {
  font-size: .7rem;
  color: var(--quiz-gray-400);
  font-weight: 400;
  text-transform: none;
  letter-spacing: 0;
  margin-left: 4px;
}

#quizOverlay .submit-btn {
  width: 100%;
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 13px;
  font-size: .95rem;
  font-weight: 800;
  cursor: pointer;
  margin-top: 6px;
  font-family: var(--quiz-font-b);
  transition: background .15s;
  position: relative;
  overflow: hidden;
}
#quizOverlay .submit-btn.part {
  background: var(--quiz-orange);
}
#quizOverlay .submit-btn.part::after {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,.25), transparent);
  animation: quizShimmer 2.5s infinite;
}
@keyframes quizShimmer {
  0% { left: -100%; }
  60% { left: 150%; }
  100% { left: 150%; }
}
#quizOverlay .submit-btn.pro {
  background: var(--quiz-blue);
}
#quizOverlay .submit-btn:hover {
  opacity: .92;
}
#quizOverlay .legal-note {
  text-align: center;
  font-size: .69rem;
  color: var(--quiz-gray-400);
  margin-top: 8px;
  line-height: 1.5;
}

/* Results — Particulier */
#quizOverlay .result-cards {
  display: flex;
  flex-direction: column;
  gap: 9px;
  margin-bottom: 14px;
}
#quizOverlay .result-card {
  border: 1.5px solid var(--quiz-gray-200);
  border-radius: 10px;
  padding: 11px 13px;
  display: flex;
  align-items: center;
  gap: 11px;
  cursor: pointer;
  transition: border-color .15s;
}
#quizOverlay .result-card:hover {
  border-color: var(--quiz-orange);
}
#quizOverlay .result-card.top {
  border-color: var(--quiz-orange);
  background: var(--quiz-orange-light);
}
#quizOverlay .rc-ico {
  width: 46px; height: 46px;
  background: var(--quiz-gray-100);
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  flex-shrink: 0;
}
#quizOverlay .rc-info { flex: 1; }
#quizOverlay .rc-name {
  font-weight: 800;
  font-size: .88rem;
  color: var(--quiz-dark);
}
#quizOverlay .rc-desc {
  font-size: .73rem;
  color: var(--quiz-gray-600);
}
#quizOverlay .rc-price {
  font-weight: 800;
  color: var(--quiz-orange);
  font-size: .88rem;
  white-space: nowrap;
}
#quizOverlay .badge-top {
  background: var(--quiz-orange);
  color: #fff;
  border-radius: 4px;
  font-size: .62rem;
  font-weight: 700;
  padding: 2px 6px;
  margin-left: 6px;
  vertical-align: middle;
}

/* Results — Professionnel */
#quizOverlay .pro-results {
  background: var(--quiz-blue-light);
  border: 1.5px solid #BFDBFE;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 12px;
}
#quizOverlay .pro-results-title {
  font-weight: 800;
  font-size: .9rem;
  color: var(--quiz-blue);
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 6px;
}
#quizOverlay .pro-result-card {
  background: var(--quiz-white);
  border-radius: 8px;
  padding: 10px 12px;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  gap: 10px;
  border: 1px solid #BFDBFE;
}
#quizOverlay .pro-result-card:last-child {
  margin-bottom: 0;
}
#quizOverlay .prc-ico {
  width: 40px; height: 40px;
  background: var(--quiz-gray-100);
  border-radius: 7px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}
#quizOverlay .prc-info { flex: 1; }
#quizOverlay .prc-name {
  font-weight: 700;
  font-size: .85rem;
  color: var(--quiz-dark);
}
#quizOverlay .prc-cat {
  font-size: .72rem;
  color: var(--quiz-gray-600);
}
#quizOverlay .prc-contact-badge {
  background: var(--quiz-blue);
  color: #fff;
  border-radius: 6px;
  font-size: .7rem;
  font-weight: 700;
  padding: 4px 10px;
  white-space: nowrap;
  cursor: pointer;
  border: none;
  font-family: var(--quiz-font-b);
  transition: background .15s;
}
#quizOverlay .prc-contact-badge:hover {
  background: #0F4C8A;
}

#quizOverlay .contact-banner {
  background: linear-gradient(135deg, var(--quiz-blue), #0F4C8A);
  color: #fff;
  border-radius: 10px;
  padding: 14px 16px;
  margin-bottom: 12px;
  text-align: center;
}
#quizOverlay .contact-banner h3 {
  font-family: var(--quiz-font-d);
  font-size: 1.15rem;
  font-weight: 900;
  margin-bottom: 6px;
  color: #fff;
}
#quizOverlay .contact-banner p {
  font-size: .8rem;
  opacity: .88;
  line-height: 1.5;
  margin-bottom: 12px;
  color: #fff;
}
#quizOverlay .contact-cta {
  background: #fff;
  color: var(--quiz-blue);
  font-weight: 800;
  font-size: .88rem;
  border: none;
  border-radius: 8px;
  padding: 10px 20px;
  cursor: pointer;
  font-family: var(--quiz-font-b);
  transition: all .15s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
#quizOverlay .contact-cta:hover {
  background: var(--quiz-blue-light);
}

#quizOverlay .see-all {
  width: 100%;
  background: var(--quiz-white);
  border-radius: 9px;
  padding: 10px;
  font-size: .86rem;
  font-weight: 700;
  cursor: pointer;
  font-family: var(--quiz-font-b);
  transition: all .15s;
  border: 2px solid;
}
#quizOverlay .see-all.part {
  color: var(--quiz-orange);
  border-color: var(--quiz-orange);
}
#quizOverlay .see-all.part:hover {
  background: var(--quiz-orange-light);
}
#quizOverlay .see-all.pro {
  color: var(--quiz-blue);
  border-color: var(--quiz-blue);
}
#quizOverlay .see-all.pro:hover {
  background: var(--quiz-blue-light);
}

/* Mobile responsive */
@media (max-width: 480px) {
  #quizOverlay {
    padding: 8px;
    align-items: flex-end;
  }
  #quizOverlay .popup {
    max-height: 95vh;
    border-radius: 16px 16px 0 0;
  }
  #quizOverlay .popup-header {
    padding: 18px 20px 14px;
  }
  #quizOverlay .popup-header h2 {
    font-size: 1.3rem;
  }
  #quizOverlay .popup-body {
    padding: 14px 18px 18px;
  }
  #quizOverlay .profil-grid {
    grid-template-columns: 1fr;
    gap: 10px;
  }
  #quizOverlay .form-row {
    flex-direction: column;
    gap: 0;
  }
}

</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet"> <!-- ═══════════════════════════════════════════════════ -->
<!-- POPUP QUIZ v3 — exosquelette.fr                   -->
<!-- HTML Snippet — Paste into WPCode (Site Wide Footer) -->
<!-- ═══════════════════════════════════════════════════ -->


<div id="quizOverlay">
<div class="popup" id="popup">
  <button class="popup-close" id="quizClose">&#10005;</button>

  <!-- Header (change selon profil) -->
  <div class="popup-header" id="popupHeader">
    <h2 id="headerTitle">Quel exosquelette vous convient ?</h2>
  </div>

  <!-- Barre de progression -->
  <div class="progress-wrap" id="progressWrap">
    <div class="progress-info">
      <span id="stepLabel">Step 1 of 7</span>
      <span id="stepPct">14%</span>
    </div>
    <div class="progress-bar">
      <div class="progress-fill" id="progressFill" style="width:14%"></div>
    </div>
  </div>

  <div class="popup-body">

    <!-- ── ÉTAPE 1 : Profil ── -->
    <div class="step active" id="step1">
      <div class="step-question" data-i18n="quiz.step1.question">Vous êtes…</div>
      <div class="profil-grid">
        <button class="profil-btn p-part">
          <span class="profil-icon">🧍</span>
          <span class="profil-label" data-i18n="quiz.step1.profilPart.label">Un particulier</span>
          <span class="profil-sub" data-i18n="quiz.step1.profilPart.sub">Usage personnel, sport, sénior, rééducation</span>
        </button>
        <button class="profil-btn p-pro">
          <span class="profil-icon">🏭</span>
          <span class="profil-label" data-i18n="quiz.step1.profilPro.label">Un professionnel</span>
          <span class="profil-sub" data-i18n="quiz.step1.profilPro.sub">Entreprise, industrie, établissement médical</span>
        </button>
      </div>
      <div class="step-nav">
        <span></span>
        <button class="btn-next" id="next1" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 2 : Usage (multi-select) ── -->
    <div class="step" id="step2">
      <div class="step-question" data-i18n="quiz.step2.question">Pour quel usage ?</div>
      <div class="step-hint" data-i18n="quiz.step2.hint">Vous pouvez sélectionner plusieurs réponses</div>
      <div class="options-grid" id="usageGrid">
        <button class="option-btn" data-key="industrie">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">🏗️</span>
          <span class="opt-label" data-i18n="quiz.step2.options.industrie.label">Travail / Industrie</span>
          <span class="opt-sub" data-i18n="quiz.step2.options.industrie.sub">Port de charges, TMS</span>
        </button>
        <button class="option-btn" data-key="sport">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">⛷️</span>
          <span class="opt-label" data-i18n="quiz.step2.options.sport.label">Sport &amp; Loisir</span>
          <span class="opt-sub" data-i18n="quiz.step2.options.sport.sub">Ski, randonnée, trail</span>
        </button>
        <button class="option-btn" data-key="senior">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">🧓</span>
          <span class="opt-label" data-i18n="quiz.step2.options.senior.label">Particulier / Sénior</span>
          <span class="opt-sub" data-i18n="quiz.step2.options.senior.sub">Mobilité quotidienne</span>
        </button>
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next2" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 3 TRAVAIL : Contexte travail (conditionnelle) ── -->
    <div class="step" id="step3work">
      <div class="step-question" data-i18n="quiz.step3work.question">Précisez votre contexte</div>
      <div class="step-hint" data-i18n="quiz.step3work.hint">Vous pouvez sélectionner plusieurs réponses</div>
      <div class="options-grid cols1" id="contexteWorkGrid">
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="prevention_tms">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">🛡️</span>
          <div><span class="opt-label" data-i18n="quiz.step3work.options.prevention.label">Prévenir les accidents du travail / TMS</span><br><span class="opt-sub" data-i18n="quiz.step3work.options.prevention.sub">Réduire les risques de troubles musculosquelettiques</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="maintien_handicap">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">♿</span>
          <div><span class="opt-label" data-i18n="quiz.step3work.options.handicap.label">Maintenir dans l'emploi une personne en situation de handicap</span><br><span class="opt-sub" data-i18n="quiz.step3work.options.handicap.sub">Compensation du handicap, maintien au poste</span></div>
        </button>
        <button class="option-btn option-autre" style="flex-direction:row;align-items:center;gap:12px;" data-key="autre">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">✏️</span>
          <div><span class="opt-label" data-i18n="quiz.step3work.options.autre.label">Autre</span><br><span class="opt-sub" data-i18n="quiz.step3work.options.autre.sub">Précisez si vous le souhaitez</span></div>
        </button>
      </div>
      <div class="autre-input-wrap" id="autreWrap3work" style="display:none;">
        <input type="text" class="autre-input" id="autreInput3work" placeholder="Précisez votre contexte (facultatif)" data-i18n-placeholder="quiz.step3work.autrePlaceholder">
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next3work" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 3 MÉDICAL : Contexte médical (conditionnelle) ── -->
    <div class="step" id="step3med">
      <div class="step-question" data-i18n="quiz.step3med.question">Précisez votre contexte</div>
      <div class="step-hint" data-i18n="quiz.step3med.hint">Vous pouvez sélectionner plusieurs réponses</div>
      <div class="options-grid cols1" id="contexteMedGrid">
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="reeducation">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">🏋️</span>
          <div><span class="opt-label" data-i18n="quiz.step3med.options.reeducation.label">Retrouver de la mobilité après une blessure ou un arrêt</span><br><span class="opt-sub" data-i18n="quiz.step3med.options.reeducation.sub">Récupérer des capacités motrices après un accident ou une pathologie</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="mobilite">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">🚶</span>
          <div><span class="opt-label" data-i18n="quiz.step3med.options.mobilite.label">Mobilité quotidienne ou ponctuelle</span><br><span class="opt-sub" data-i18n="quiz.step3med.options.mobilite.sub">Faciliter la marche et les déplacements</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="compensation_neuro">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">🧠</span>
          <div><span class="opt-label" data-i18n="quiz.step3med.options.compensation.label">Compenser une faiblesse physique ou une perte d'autonomie</span><br><span class="opt-sub" data-i18n="quiz.step3med.options.compensation.sub">Compenser une faiblesse musculaire ou neurologique</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="prevention_musculaire">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">💪</span>
          <div><span class="opt-label" data-i18n="quiz.step3med.options.autonomie.label">Maintenir son autonomie physique</span><br><span class="opt-sub" data-i18n="quiz.step3med.options.autonomie.sub">Maintenir la masse musculaire et les capacités physiques</span></div>
        </button>
        <button class="option-btn option-autre" style="flex-direction:row;align-items:center;gap:12px;" data-key="autre">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">✏️</span>
          <div><span class="opt-label" data-i18n="quiz.step3med.options.autre.label">Autre</span></div>
        </button>
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next3med" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 4 : Partie du corps (multi-select) ── -->
    <div class="step" id="step4">
      <div class="step-question" data-i18n="quiz.step4.question">Quelle partie du corps ?</div>
      <div class="step-hint" data-i18n="quiz.step4.hint">Vous pouvez sélectionner plusieurs réponses</div>
      <div class="options-grid" id="corpsGrid">
        <button class="option-btn" data-key="dos">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">🦴</span>
          <span class="opt-label" data-i18n="quiz.step4.options.dos.label">Dos / Lombaires</span>
          <span class="opt-sub" data-i18n="quiz.step4.options.dos.sub">Flexions, charges</span>
        </button>
        <button class="option-btn" data-key="jambes">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">🦵</span>
          <span class="opt-label" data-i18n="quiz.step4.options.jambes.label">Jambes / Genoux</span>
          <span class="opt-sub" data-i18n="quiz.step4.options.jambes.sub">Marche, position debout</span>
        </button>
        <button class="option-btn" data-key="bras">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">💪</span>
          <span class="opt-label" data-i18n="quiz.step4.options.bras.label">Bras / Épaules</span>
          <span class="opt-sub" data-i18n="quiz.step4.options.bras.sub">Travail en hauteur</span>
        </button>
        <button class="option-btn" data-key="entier">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">🤖</span>
          <span class="opt-label" data-i18n="quiz.step4.options.entier.label">Corps entier</span>
          <span class="opt-sub" data-i18n="quiz.step4.options.entier.sub">Rééducation complète</span>
        </button>
        <button class="option-btn option-autre" data-key="autre">
          <div class="check-indicator">✓</div>
          <span class="opt-emoji">✏️</span>
          <span class="opt-label" data-i18n="quiz.step4.options.autre.label">Autre</span>
          <span class="opt-sub" data-i18n="quiz.step4.options.autre.sub">Précisez si vous le souhaitez</span>
        </button>
      </div>
      <div class="autre-input-wrap" id="autreWrap4" style="display:none;">
        <input type="text" class="autre-input" id="autreInput4" placeholder="Précisez la partie du corps (facultatif)" data-i18n-placeholder="quiz.step4.autrePlaceholder">
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next4" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 5 : Type d'exosquelette (NOUVELLE) ── -->
    <div class="step" id="step5">
      <div class="step-question" data-i18n="quiz.step5.question">Quel type d'exosquelette ?</div>
      <div class="step-hint" data-i18n="quiz.step5.hint">Vous pouvez sélectionner plusieurs réponses</div>
      <div class="options-grid cols1" id="typeExoGrid">
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="passif">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">⚙️</span>
          <div><span class="opt-label" data-i18n="quiz.step5.options.passif.label">Passif</span><br><span class="opt-sub" data-i18n="quiz.step5.options.passif.sub">Assistance mécanique, sans moteur</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="actif">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">⚡</span>
          <div><span class="opt-label" data-i18n="quiz.step5.options.actif.label">Actif</span><br><span class="opt-sub" data-i18n="quiz.step5.options.actif.sub">Motorisé, assistance électrique</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="indecis">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">💡</span>
          <div><span class="opt-label" data-i18n="quiz.step5.options.indecis.label">Je ne sais pas encore</span><br><span class="opt-sub" data-i18n="quiz.step5.options.indecis.sub">Conseillez-moi</span></div>
        </button>
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next5" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 6 : Budget (multi-select, 1 colonne) ── -->
    <div class="step" id="step6">
      <div class="step-question" data-i18n="quiz.step6.question">Quelle enveloppe budgétaire ?</div>
      <div class="step-hint" data-i18n="quiz.step6.hint">Plusieurs réponses possibles si vous hésitez entre des gammes</div>
      <div class="options-grid cols1" id="budgetGrid">
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="low">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">💶</span>
          <div><span class="opt-label" data-i18n="quiz.step6.options.low.label">Moins de 2 000 €</span><br><span class="opt-sub" data-i18n="quiz.step6.options.low.sub">Exosquelettes passifs, sport, sénior</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="mid">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">💶💶</span>
          <div><span class="opt-label" data-i18n="quiz.step6.options.mid.label">1 500 € – 10 000 €</span><br><span class="opt-sub" data-i18n="quiz.step6.options.mid.sub">Semi-actifs, industrie légère</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="high">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">💶💶💶</span>
          <div><span class="opt-label" data-i18n="quiz.step6.options.high.label">10 000 € – 50 000 €</span><br><span class="opt-sub" data-i18n="quiz.step6.options.high.sub">Actifs, industrie lourde</span></div>
        </button>
        <button class="option-btn" style="flex-direction:row;align-items:center;gap:12px;" data-key="premium">
          <div class="check-indicator" style="position:static;flex-shrink:0;">✓</div>
          <span class="opt-emoji">🏢</span>
          <div><span class="opt-label" data-i18n="quiz.step6.options.premium.label">+ de 50 000 €</span><br><span class="opt-sub" data-i18n="quiz.step6.options.premium.sub">Solutions avancées</span></div>
        </button>
      </div>
      <div class="step-nav">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
        <button class="btn-next" id="next6" disabled data-i18n="quiz.buttons.next">Suivant →</button>
      </div>
    </div>

    <!-- ── ÉTAPE 7 : Capture email + coordonnées ── -->
    <div class="step" id="step7">
      <!-- Message particulier -->
      <div id="emailMsgPart">
        <div class="result-preview part">
          <div class="gift-icon">🎯</div>
          <div>
            <strong data-i18n="quiz.step7.previewPart.title">Votre sélection personnalisée est prête !</strong>
            <p data-i18n="quiz.step7.previewPart.text">Recevez vos 3 meilleures recommandations par email avec comparatif complet et avis experts.</p>
          </div>
        </div>
      </div>
      <!-- Message professionnel -->
      <div id="emailMsgPro" style="display:none;">
        <div class="result-preview pro">
          <div class="gift-icon">🤝</div>
          <div>
            <strong data-i18n="quiz.step7.previewPro.title">Vos recommandations pro sont prêtes !</strong>
            <p data-i18n="quiz.step7.previewPro.text">En plus du comparatif, nous pouvons vous mettre en contact directement avec les marques sélectionnées pour un devis personnalisé.</p>
          </div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label data-i18n="quiz.step7.form.namePrenom.label">Nom et Prénom</label>
          <input type="text" id="inputPrenom" placeholder="Votre nom et prénom" data-i18n-placeholder="quiz.step7.form.namePrenom.placeholder">
        </div>
        <div class="form-group">
          <label data-i18n="quiz.step7.form.email.label">Email</label>
          <input type="email" id="inputEmail" placeholder="votre@email.com" data-i18n-placeholder="quiz.step7.form.email.placeholder">
        </div>
      </div>
      <!-- Champ entreprise (visible uniquement pour les pros) -->
      <div class="form-group" id="entrepriseGroup" style="display:none;">
        <label class="required-pro" data-i18n="quiz.step7.form.entreprise.label">Nom de l'entreprise</label>
        <input type="text" id="inputEntreprise" placeholder="Votre entreprise" data-i18n-placeholder="quiz.step7.form.entreprise.placeholder">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label><span data-i18n="quiz.step7.form.tel.label">Téléphone</span> <span class="optional-tag" data-i18n="quiz.step7.form.tel.optional">(optionnel)</span></label>
          <input type="tel" id="inputTel" placeholder="+33 6 00 00 00 00" data-i18n-placeholder="quiz.step7.form.tel.placeholder">
        </div>
        <div class="form-group" id="codePostalGroup" style="display:none;">
          <label class="required-pro" data-i18n="quiz.step7.form.codePostal.label">Code postal</label>
          <input type="text" id="inputCodePostal" placeholder="75000" maxlength="5" inputmode="numeric" data-i18n-placeholder="quiz.step7.form.codePostal.placeholder">
        </div>
      </div>
      <div class="form-group" id="secteurGroup" style="display:none;">
        <label class="required-pro" data-i18n="quiz.step7.form.secteur.label">Secteur d'activité</label>
        <select id="inputSecteur">
          <option value="" disabled selected data-i18n="quiz.step7.form.secteur.placeholder">Sélectionnez votre secteur</option>
          <option value="industrie" data-i18n="quiz.step7.form.secteur.options.industrie">Industrie</option>
          <option value="btp" data-i18n="quiz.step7.form.secteur.options.btp">BTP</option>
          <option value="logistique" data-i18n="quiz.step7.form.secteur.options.logistique">Logistique</option>
          <option value="agriculture" data-i18n="quiz.step7.form.secteur.options.agriculture">Agriculture</option>
          <option value="sante" data-i18n="quiz.step7.form.secteur.options.sante">Santé</option>
          <option value="collectivite" data-i18n="quiz.step7.form.secteur.options.collectivite">Collectivité</option>
          <option value="autre" data-i18n="quiz.step7.form.secteur.options.autre">Autre</option>
        </select>
      </div>

      <button class="submit-btn part" id="submitBtn" data-i18n="quiz.step7.submit">
        Recevoir mes recommandations →
      </button>
      <p class="legal-note" data-i18n="quiz.step7.legal">Pas de spam. Désinscription en 1 clic. Données protégées (RGPD).</p>
      <div class="step-nav" style="margin-top:8px;">
        <button class="btn-back" data-i18n="quiz.buttons.back">← Retour</button>
      </div>
    </div>

    <!-- ── ÉTAPE 8 : CONFIRMATION ── -->
    <div class="step" id="step8-confirm">
      <div style="text-align:center; padding: 20px 0 10px;">
        <div style="font-size:3rem; margin-bottom:12px;">✅</div>
        <div class="step-question" style="margin-bottom:8px; font-size:1.1rem;" data-i18n="quiz.confirm.title">Merci pour votre confiance !</div>
        <p style="font-size:.88rem; color:var(--quiz-gray-600); line-height:1.6; margin-bottom:20px;" data-i18n="quiz.confirm.message">
          Vous recevrez un mail dès aujourd'hui avec vos recommandations personnalisées pour votre besoin.
        </p>
        <p style="font-size:.86rem; color:var(--quiz-dark); font-weight:600; margin-bottom:14px;" data-i18n="quiz.confirm.ctaPrompt">
          Vous souhaitez avoir plus d'informations ?<br>Écrivez-nous
        </p>
        <div style="display:flex; flex-direction:column; gap:10px;">
          <a href="#"
             id="quizBrowseBtn"
             data-i18n="quiz.confirm.browseBtn"
             style="display:inline-flex; align-items:center; justify-content:center; gap:8px;
                    width:100%; padding:12px; border-radius:10px; font-size:.9rem; font-weight:700;
                    text-decoration:none; cursor:pointer; font-family:var(--quiz-font-b);
                    background:#1A3A5C; color:#fff; border:none; transition:opacity .15s;"
             onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
            🔍 Parcourir le site
          </a>
          <a href="https://exosquelette.fr/nous-contacter/"
             class="quiz-confirm-btn-mail"
             data-i18n="quiz.confirm.contactBtn"
             style="display:inline-flex; align-items:center; justify-content:center; gap:8px;
                    width:100%; padding:12px; border-radius:10px; font-size:.9rem; font-weight:700;
                    text-decoration:none; cursor:pointer; font-family:var(--quiz-font-b);
                    background:var(--quiz-white); color:#1A3A5C; border:2px solid #1A3A5C;
                    transition:all .15s;"
             onmouseover="this.style.background='#EFF6FF'" onmouseout="this.style.background='var(--quiz-white)'">
            ✉️ Nous contacter
          </a>
        </div>
      </div>
    </div>

  </div><!-- /popup-body -->
</div><!-- /popup -->
</div><!-- /quizOverlay -->

<script>
window.I18N = window.I18N || {};
window.I18N.strings = {
  quiz: {
    buttons: { back: "Back", next: "Continue" },
    progress: { stepLabel: "Step {n} of {total}", coordonneesLabel: "Your details", confirmLabel: "Done" },
    header: {
      titlePart: "Find your ideal exoskeleton",
      titlePro: "Equip your team with the right exoskeleton"
    },
    step1: {
      question: "First, who is this for?",
      profilPart: { label: "For myself", sub: "Personal use" },
      profilPro:  { label: "For my company", sub: "Teams & professional use" }
    },
    step2: {
      question: "What will you use it for?",
      hint: "Select all that apply",
      options: {
        industrie: { label: "Work & industry", sub: "Lifting, overhead and repetitive tasks" },
        sport:     { label: "Sport & fitness", sub: "Training, performance and recovery" },
        senior:    { label: "Mobility & health", sub: "Everyday support and assistance" }
      }
    },
    step3med: {
      question: "What is your main goal?",
      hint: "Select all that apply",
      options: {
        mobilite:     { label: "Mobility", sub: "Move around more easily" },
        reeducation:  { label: "Rehabilitation", sub: "Recover after injury or surgery" },
        compensation: { label: "Strength support", sub: "Offset reduced strength" },
        autonomie:    { label: "Independence", sub: "Stay independent for longer" },
        autre:        { label: "Something else" }
      }
    },
    step3work: {
      question: "What is the main goal at work?",
      hint: "Select all that apply",
      autrePlaceholder: "Tell us more...",
      options: {
        prevention: { label: "Injury prevention", sub: "Reduce strain and fatigue" },
        handicap:   { label: "Disability support", sub: "Accommodate specific needs" },
        autre:      { label: "Something else", sub: "Describe your goal" }
      }
    },
    step4: {
      question: "Which area do you want to support?",
      hint: "Select all that apply",
      autrePlaceholder: "Which area?",
      options: {
        dos:    { label: "Back", sub: "Lower back & lumbar" },
        bras:   { label: "Arms & shoulders", sub: "Overhead & lifting work" },
        jambes: { label: "Legs", sub: "Squatting & standing" },
        entier: { label: "Full body", sub: "Several areas at once" },
        autre:  { label: "Other", sub: "Something specific" }
      }
    },
    step5: {
      question: "Which type of exoskeleton?",
      hint: "Pick the closest one",
      options: {
        passif:  { label: "Passive", sub: "Spring-based, no battery" },
        actif:   { label: "Active", sub: "Motorised assistance" },
        indecis: { label: "Not sure yet", sub: "Help me decide" }
      }
    },
    step6: {
      question: "What budget do you have in mind?",
      hint: "Pick a range",
      options: {
        low:     { label: "Entry level", sub: "Under EUR 1,500" },
        mid:     { label: "Mid-range", sub: "EUR 1,500 - 5,000" },
        high:    { label: "High-end", sub: "EUR 5,000 - 10,000" },
        premium: { label: "Premium", sub: "Over EUR 10,000" }
      }
    },
    step7: {
      previewPart: { title: "Your personalised shortlist", text: "Add your details and we will send the exoskeletons that best match your answers." },
      previewPro:  { title: "Your tailored equipment plan", text: "Add your details and our team will prepare recommendations for your workforce." },
      form: {
        namePrenom: { label: "Full name", placeholder: "First and last name" },
        email:      { label: "Email", placeholder: "you@example.com" },
        tel:        { label: "Phone", optional: "(optional)", placeholder: "Your phone number" },
        entreprise: { label: "Company", placeholder: "Company name" },
        codePostal: { label: "Postal code", placeholder: "Postal code" },
        secteur: {
          label: "Industry",
          placeholder: "Select your industry",
          options: {
            industrie:    "Industry & manufacturing",
            btp:          "Construction",
            logistique:   "Logistics & warehousing",
            sante:        "Healthcare",
            agriculture:  "Agriculture",
            collectivite: "Public sector",
            autre:        "Other"
          }
        }
      },
      legal: "By submitting, you agree to be contacted about exoskeleton recommendations. We respect your privacy and never share your data.",
      submit: "Get my recommendations"
    },
    errors: {
      requiredFields: "Please fill in the required fields.",
      invalidEmail: "Please enter a valid email address."
    },
    confirm: {
      title: "Thank you! Your profile is ready.",
      message: "Based on your answers, we have shortlisted the exoskeletons that fit you best. Our team can help you make the final choice.",
      ctaPrompt: "What would you like to do next?",
      browseBtn: "See matching exoskeletons",
      contactBtn: "Talk to an expert"
    }
  }
};

</script>
<script>

/**
 * i18n-core.js
 *
 * Lightweight internationalisation runtime for multi-site WordPress deployments.
 *
 * How it works:
 *   1. A per-site language file (e.g. lang-fr.js) sets window.I18N.strings
 *      before this script runs, or this script sets the default empty object.
 *   2. T(key) resolves a dot-notation key like quiz.step1.question
 *      against I18N.strings and returns the matching string.
 *      Falls back to the key itself if not found, and warns in the console.
 *   3. Tf(key, vars) — same as T() but performs placeholder substitution
 *      using the vars object, e.g. Tf with vars { n: 3, total: 7 }.
 *   4. On DOMContentLoaded the runtime auto-translates the DOM:
 *        data-i18n="some.key" -> element textContent (or innerHTML when
 *                                the string contains a newline, which is
 *                                converted to a line break after escaping)
 *        data-i18n-placeholder="some.key" -> element placeholder attribute
 *
 * Load order: load the language file FIRST (sets window.I18N.strings), then
 * load this file SECOND (registers T / Tf and runs auto-translate on the DOM).
 * In WPCode: paste the language snippet above this one in the Site-Wide Header.
 */
(function (window, document) {
  'use strict';

  window.I18N = window.I18N || {};
  window.I18N.strings = window.I18N.strings || {};

  function _resolve(obj, key) {
    var parts = key.split('.');
    var cursor = obj;
    for (var i = 0; i < parts.length; i++) {
      if (cursor === null || cursor === undefined || typeof cursor !== 'object') {
        return undefined;
      }
      cursor = cursor[parts[i]];
    }
    return cursor;
  }

  window.T = function T(key) {
    var value = _resolve(window.I18N.strings, key);
    if (value === undefined || value === null) {
      console.warn('[i18n] Missing key:', key);
      return key;
    }
    return String(value);
  };

  window.Tf = function Tf(key, vars) {
    var str = window.T(key);
    if (!vars || typeof vars !== 'object') {
      return str;
    }
    return str.replace(/\{([^}]+)\}/g, function (match, placeholder) {
      return Object.prototype.hasOwnProperty.call(vars, placeholder)
        ? String(vars[placeholder])
        : match;
    });
  };

  function _translateEl(el) {
    if (!el || el.nodeType !== 1) return;
    if (el.hasAttribute('data-i18n')) {
      var str = window.T(el.getAttribute('data-i18n'));
      if (str.indexOf('\n') !== -1) {
        el.innerHTML = str
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/\n/g, '<br>');
      } else {
        el.textContent = str;
      }
    }
    if (el.hasAttribute('data-i18n-placeholder')) {
      el.setAttribute(
        'placeholder',
        window.T(el.getAttribute('data-i18n-placeholder'))
      );
    }
  }

  function _translateDOM(root) {
    var scope = root && root.querySelectorAll ? root : document;
    if (scope !== document && scope.nodeType === 1) {
      _translateEl(scope);
    }
    var textNodes = scope.querySelectorAll('[data-i18n]');
    for (var i = 0; i < textNodes.length; i++) {
      _translateEl(textNodes[i]);
    }
    var placeholderNodes = scope.querySelectorAll('[data-i18n-placeholder]');
    for (var j = 0; j < placeholderNodes.length; j++) {
      _translateEl(placeholderNodes[j]);
    }
  }

  // Public API: callers (e.g. the quiz popup script) can invoke this right
  // after they inject DOM containing data-i18n keys â€” no race with the
  // MutationObserver.
  window.I18N.translateDOM = _translateDOM;

  function _observe() {
    if (!window.MutationObserver || !document.body) return;
    var observer = new MutationObserver(function (mutations) {
      for (var m = 0; m < mutations.length; m++) {
        var added = mutations[m].addedNodes;
        for (var n = 0; n < added.length; n++) {
          var node = added[n];
          if (node.nodeType !== 1) continue;
          // Translate the node itself if it has the attr, plus any descendants.
          _translateDOM(node);
        }
      }
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  function _boot() {
    _translateDOM(document);
    _observe();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', _boot);
  } else {
    _boot();
  }

}(window, document));

</script>
<script>

(function () {
  'use strict';

  // ══════════════════════════════════════
  // 1. CONFIGURATION — UPDATE THESE VALUES
  // ══════════════════════════════════════
  var CONFIG = {
    delayMs: 60000,
    scrollPct: 0.5,
    webhookUrl: 'https://YOUR-WEBHOOK-URL-HERE',
    comparatifUrl: '/',
    comparatifProUrl: '/',
    contactUrl: '/contact/',

    activePages: ['/'],
    productPagePattern: '/',

    blockedPages: ['/cart','/checkout','/my-account','/wp-admin','/contact','/privacy-policy','/terms']
  };

  // ══════════════════════════════════════
  // 1.5 I18N FALLBACK (works without lang-fr.js + i18n-core.js)
  // ══════════════════════════════════════
  // If the global T / Tf helpers from i18n-core.js are loaded, defer to them
  // (translated text wins). Otherwise return the baked-in French defaults so
  // the quiz still runs standalone.
  var _QUIZ_FR_FALLBACK = {
    'quiz.header.titlePart':          "Quel exosquelette vous convient ?",
    'quiz.header.titlePro':           "Trouvez votre solution pro",
    'quiz.progress.stepLabel':        "Étape {n} sur {total}",
    'quiz.progress.coordonneesLabel': "Vos coordonnées",
    'quiz.progress.confirmLabel':     "Confirmation",
    'quiz.errors.requiredFields':     "Veuillez remplir votre nom/prénom et email.",
    'quiz.errors.invalidEmail':       "Veuillez entrer un email valide."
  };
  function T(key) {
    if (typeof window.T === 'function') {
      try { return window.T(key); } catch (e) { /* fall through */ }
    }
    return Object.prototype.hasOwnProperty.call(_QUIZ_FR_FALLBACK, key)
      ? _QUIZ_FR_FALLBACK[key]
      : key;
  }
  function Tf(key, vars) {
    if (typeof window.Tf === 'function') {
      try { return window.Tf(key, vars); } catch (e) { /* fall through */ }
    }
    var s = Object.prototype.hasOwnProperty.call(_QUIZ_FR_FALLBACK, key)
      ? _QUIZ_FR_FALLBACK[key]
      : key;
    if (!vars || typeof vars !== 'object') return s;
    return s.replace(/\{([^}]+)\}/g, function (m, k) {
      return Object.prototype.hasOwnProperty.call(vars, k) ? String(vars[k]) : m;
    });
  }

  // ══════════════════════════════════════
  // 2. PAGE TARGETING
  // ══════════════════════════════════════
  function isAllowedPage() {
    var path = window.location.pathname.replace(/\/$/, '/');
    for (var i = 0; i < CONFIG.blockedPages.length; i++) {
      if (path.indexOf(CONFIG.blockedPages[i]) === 0) return false;
    }
    for (var j = 0; j < CONFIG.activePages.length; j++) {
      if (path === CONFIG.activePages[j]) return true;
    }
    if (CONFIG.productPagePattern && path.indexOf(CONFIG.productPagePattern) === 0) {
      return true;
    }
    return false;
  }

  if (!isAllowedPage()) return;

  // ══════════════════════════════════════
  // 3. STATE
  // ══════════════════════════════════════
  var profil = 'part';
  var currentStep = '1';
  var selections = {
    profil: '',
    usage: [],
    contexte_travail: [],
    contexte_travail_autre: '',
    contexte_medical: [],
    contexte_medical_autre: '',
    corps: [],
    corps_autre: '',
    typeExo: [],
    budget: []
  };

  // ══════════════════════════════════════
  // 4. TRIGGER LOGIC
  // ══════════════════════════════════════
  function shouldShow() {
    if (localStorage.getItem('quiz_done')) return false;
    if (sessionStorage.getItem('quiz_seen')) return false;
    return true;
  }

  function openPopup() {
    if (!shouldShow()) return;
    sessionStorage.setItem('quiz_seen', '1');
    var overlay = document.getElementById('quizOverlay');
    if (overlay) {
      overlay.classList.add('visible');
      document.body.style.overflow = 'hidden';
    }
  }

  function closePopup() {
    var overlay = document.getElementById('quizOverlay');
    if (overlay) {
      overlay.classList.remove('visible');
      document.body.style.overflow = '';
    }
  }

  var timerHandle = setTimeout(openPopup, CONFIG.delayMs);

  var scrollTriggered = false;
  window.addEventListener('scroll', function () {
    if (scrollTriggered) return;
    var docHeight = document.body.scrollHeight - window.innerHeight;
    if (docHeight <= 0) return;
    var scrolled = window.scrollY / docHeight;
    if (scrolled >= CONFIG.scrollPct) {
      scrollTriggered = true;
      clearTimeout(timerHandle);
      openPopup();
    }
  });

  // ══════════════════════════════════════
  // 5. CONDITIONAL STEP 3 LOGIC
  // ══════════════════════════════════════
  function needsWorkContext() {
    var industrieBtn = document.querySelector('#usageGrid [data-key="industrie"]');
    return industrieBtn && (industrieBtn.classList.contains('selected') || industrieBtn.classList.contains('selected-pro'));
  }


  // ══════════════════════════════════════
  // 6. DYNAMIC STEP SEQUENCE & NAVIGATION
  // ══════════════════════════════════════

  // Step IDs: '1','2','3work','3med','4','5','6','7','confirm'
  // Maps step ID → HTML element ID
  var stepElementMap = {
    '1': 'step1',
    '2': 'step2',
    '3work': 'step3work',
    '3med': 'step3med',
    '4': 'step4',
    '5': 'step5',
    '6': 'step6',
    '7': 'step7',
    'confirm': 'step8-confirm'
  };

  function getStepSequence() {
    var seq = ['1', '2'];
    if (needsWorkContext()) seq.push('3work');
    seq.push('4', '5', '6', '7', 'confirm');
    return seq;
  }

  function getDisplayInfo(stepId) {
    var seq = getStepSequence();
    // Visible question steps (everything except 'confirm')
    var questionSteps = [];
    for (var i = 0; i < seq.length; i++) {
      if (seq[i] !== 'confirm') questionSteps.push(seq[i]);
    }
    var totalSteps = questionSteps.length;

    if (stepId === '7') {
      return { label: T('quiz.progress.coordonneesLabel'), pct: '100%' };
    }
    if (stepId === 'confirm') {
      return { label: T('quiz.progress.confirmLabel'), pct: '100%' };
    }

    var displayNum = 0;
    for (var j = 0; j < questionSteps.length; j++) {
      if (questionSteps[j] === stepId) {
        displayNum = j + 1;
        break;
      }
    }
    if (displayNum === 0) {
      return { label: '', pct: '100%' };
    }

    var pct = Math.round((displayNum / totalSteps) * 100) + '%';
    return { label: Tf('quiz.progress.stepLabel', { n: displayNum, total: totalSteps }), pct: pct };
  }

  function goStep(stepId) {
    var allSteps = document.querySelectorAll('#quizOverlay .step');
    for (var i = 0; i < allSteps.length; i++) {
      allSteps[i].classList.remove('active');
    }
    currentStep = stepId;

    var elId = stepElementMap[stepId];
    if (elId) {
      document.getElementById(elId).classList.add('active');
    }

    var info = getDisplayInfo(stepId);
    document.getElementById('stepLabel').textContent = info.label;
    document.getElementById('stepPct').textContent = info.pct;
    document.getElementById('progressFill').style.width = info.pct;
    document.getElementById('progressWrap').style.display = stepId === 'confirm' ? 'none' : 'block';

    updateTheme();

    var popupEl = document.querySelector('#quizOverlay .popup');
    if (popupEl) popupEl.scrollTop = 0;
  }

  function goNext() {
    var seq = getStepSequence();
    for (var i = 0; i < seq.length; i++) {
      if (seq[i] === currentStep && i + 1 < seq.length) {
        goStep(seq[i + 1]);
        return;
      }
    }
  }

  function goBack() {
    var seq = getStepSequence();
    for (var i = 0; i < seq.length; i++) {
      if (seq[i] === currentStep && i > 0) {
        goStep(seq[i - 1]);
        return;
      }
    }
  }

  function updateTheme() {
    var header = document.getElementById('popupHeader');
    var fill = document.getElementById('progressFill');
    var nextBtns = document.querySelectorAll('#quizOverlay .btn-next');

    if (profil === 'pro') {
      header.classList.add('pro');
      fill.classList.add('pro');
      document.getElementById('headerTitle').textContent = T('quiz.header.titlePro');

      var orangeSelected = document.querySelectorAll('#quizOverlay .option-btn.selected');
      for (var i = 0; i < orangeSelected.length; i++) {
        orangeSelected[i].classList.remove('selected');
        orangeSelected[i].classList.add('selected-pro');
      }

      document.getElementById('emailMsgPart').style.display = 'none';
      document.getElementById('emailMsgPro').style.display = 'block';
      document.getElementById('submitBtn').className = 'submit-btn pro';
      var entGrp = document.getElementById('entrepriseGroup');
      if (entGrp) entGrp.style.display = 'block';
      var cpGrp = document.getElementById('codePostalGroup');
      if (cpGrp) cpGrp.style.display = 'block';
      var secGrp = document.getElementById('secteurGroup');
      if (secGrp) secGrp.style.display = 'block';

      for (var j = 0; j < nextBtns.length; j++) {
        nextBtns[j].classList.add('pro-style');
      }
      var inputs = document.querySelectorAll('#quizOverlay .form-group input, #quizOverlay .form-group select, #quizOverlay .autre-input');
      for (var k = 0; k < inputs.length; k++) {
        inputs[k].classList.add('pro-focus');
      }
    } else {
      header.classList.remove('pro');
      fill.classList.remove('pro');
      document.getElementById('headerTitle').textContent = T('quiz.header.titlePart');

      document.getElementById('emailMsgPart').style.display = 'flex';
      document.getElementById('emailMsgPro').style.display = 'none';
      document.getElementById('submitBtn').className = 'submit-btn part';
      var entGrp2 = document.getElementById('entrepriseGroup');
      if (entGrp2) entGrp2.style.display = 'none';
      var cpGrp2 = document.getElementById('codePostalGroup');
      if (cpGrp2) cpGrp2.style.display = 'none';
      var secGrp2 = document.getElementById('secteurGroup');
      if (secGrp2) secGrp2.style.display = 'none';

      for (var m = 0; m < nextBtns.length; m++) {
        nextBtns[m].classList.remove('pro-style');
      }
      var inputs2 = document.querySelectorAll('#quizOverlay .form-group input, #quizOverlay .form-group select, #quizOverlay .autre-input');
      for (var n2 = 0; n2 < inputs2.length; n2++) {
        inputs2[n2].classList.remove('pro-focus');
      }
    }
  }

  // ══════════════════════════════════════
  // 7. PROFILE SELECTION (Step 1)
  // ══════════════════════════════════════
  function selectProfil(p, btn) {
    profil = p;
    selections.profil = p === 'pro' ? 'professionnel' : 'particulier';

    var profilBtns = document.querySelectorAll('#quizOverlay .profil-btn');
    for (var i = 0; i < profilBtns.length; i++) {
      profilBtns[i].classList.remove('selected');
    }
    btn.classList.add('selected');
    document.getElementById('next1').disabled = false;
    updateTheme();

    // Automatically advance to step 2 after a short delay
    setTimeout(function() {
      goStep('2');
    }, 300);
  }

  // ══════════════════════════════════════
  // 8. MULTI-SELECT (Steps 2, 3, 4, 5, 6)
  // ══════════════════════════════════════
  // nextBtnId maps step IDs to their next button element IDs
  var nextBtnMap = {
    '2': 'next2',
    '3work': 'next3work',
    '3med': 'next3med',
    '4': 'next4',
    '5': 'next5',
    '6': 'next6'
  };

  function multiPick(btn, stepId) {
    var isSelected = btn.classList.contains('selected') || btn.classList.contains('selected-pro');
    if (isSelected) {
      btn.classList.remove('selected', 'selected-pro');
    } else {
      btn.classList.add(profil === 'pro' ? 'selected-pro' : 'selected');
    }

    // Toggle "Autre" input visibility
    if (btn.classList.contains('option-autre')) {
      var isNowSelected = btn.classList.contains('selected') || btn.classList.contains('selected-pro');
      var wrapMap = { '3work': 'autreWrap3work', '4': 'autreWrap4' };
      var wrap = wrapMap[stepId] ? document.getElementById(wrapMap[stepId]) : null;
      if (wrap) {
        wrap.style.display = isNowSelected ? 'block' : 'none';
        if (!isNowSelected) {
          var inp = wrap.querySelector('input');
          if (inp) inp.value = '';
        }
      }
    }

    var grid = btn.closest('.options-grid');
    var selectedCount = grid.querySelectorAll('.selected, .selected-pro').length;
    var nextBtnId = nextBtnMap[stepId];
    var nextBtn = nextBtnId ? document.getElementById(nextBtnId) : null;
    if (nextBtn) nextBtn.disabled = selectedCount === 0;
  }

  // ══════════════════════════════════════
  // 9. DATA COLLECTION & SUBMISSION
  // ══════════════════════════════════════

  function collectFromGrid(gridId) {
    var keys = [];
    var sel = document.querySelectorAll('#' + gridId + ' .selected, #' + gridId + ' .selected-pro');
    for (var i = 0; i < sel.length; i++) {
      var k = sel[i].getAttribute('data-key');
      if (k) keys.push(k);
    }
    return keys;
  }

  function collectSelections() {
    selections.usage = collectFromGrid('usageGrid');
    selections.contexte_travail = collectFromGrid('contexteWorkGrid');
    selections.contexte_medical = collectFromGrid('contexteMedGrid');
    selections.corps = collectFromGrid('corpsGrid');
    selections.typeExo = collectFromGrid('typeExoGrid');
    selections.budget = collectFromGrid('budgetGrid');

    var autreWork = document.getElementById('autreInput3work');
    selections.contexte_travail_autre = autreWork ? autreWork.value.trim() : '';

    var autreMed = document.getElementById('autreInput3med');
    selections.contexte_medical_autre = autreMed ? autreMed.value.trim() : '';

    var autreCorps = document.getElementById('autreInput4');
    selections.corps_autre = autreCorps ? autreCorps.value.trim() : '';
  }

  function submitQuiz() {
    var nomPrenom = document.getElementById('inputPrenom').value.trim();
    var email = document.getElementById('inputEmail').value.trim();
    var tel = document.getElementById('inputTel').value.trim();
    var entreprise = document.getElementById('inputEntreprise').value.trim();
    var codePostal = document.getElementById('inputCodePostal').value.trim();
    var secteur = document.getElementById('inputSecteur').value;

    if (!nomPrenom || !email) {
      alert(T('quiz.errors.requiredFields'));
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      alert(T('quiz.errors.invalidEmail'));
      return;
    }
    if (profil === 'pro') {
      if (!entreprise || !codePostal || !secteur) {
        alert("Veuillez renseigner le nom de votre entreprise, votre code postal et votre secteur d'activité.");
        return;
      }
    }

    collectSelections();

    var payload = {
      nom_prenom: nomPrenom,
      email: email,
      tel: tel || null,
      entreprise: entreprise || null,
      code_postal: codePostal || null,
      secteur_activite: secteur || null,
      profil: selections.profil,
      usage: selections.usage,
      contexte_travail: selections.contexte_travail,
      contexte_travail_autre: selections.contexte_travail_autre || null,
      contexte_medical: selections.contexte_medical,
      contexte_medical_autre: selections.contexte_medical_autre || null,
      corps: selections.corps,
      corps_autre: selections.corps_autre || null,
      type_exo: selections.typeExo,
      budget: selections.budget,
      source: 'popup-quiz-v3',
      page: window.location.pathname,
      date: new Date().toISOString()
    };

    if (CONFIG.webhookUrl && CONFIG.webhookUrl !== 'https://YOUR-WEBHOOK-URL-HERE') {
      fetch(CONFIG.webhookUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      }).then(function (res) {
        console.log('[Quiz v3] Data sent, status:', res.status);
      }).catch(function (err) {
        console.error('[Quiz v3] Webhook error:', err);
      });
    } else {
      console.warn('[Quiz v3] No webhook URL configured. Payload:', payload);
    }

    localStorage.setItem('quiz_done', '1');
    goStep('confirm');
  }

  // ══════════════════════════════════════
  // 10. EVENT LISTENERS
  // ══════════════════════════════════════
  document.addEventListener('DOMContentLoaded', function () {

    var closeBtn = document.getElementById('quizClose');
    if (closeBtn) closeBtn.addEventListener('click', closePopup);

    var overlay = document.getElementById('quizOverlay');
    if (overlay) {
      overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closePopup();
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closePopup();
    });

    // Profile buttons
    var partBtns = document.querySelectorAll('#quizOverlay .profil-btn.p-part');
    for (var i = 0; i < partBtns.length; i++) {
      partBtns[i].addEventListener('click', function () { selectProfil('part', this); });
    }
    var proBtns = document.querySelectorAll('#quizOverlay .profil-btn.p-pro');
    for (var j = 0; j < proBtns.length; j++) {
      proBtns[j].addEventListener('click', function () { selectProfil('pro', this); });
    }

    // Next buttons — all use goNext() for dynamic sequence
    document.getElementById('next1').addEventListener('click', function () { goStep('2'); });
    document.getElementById('next2').addEventListener('click', function () { goNext(); });
    document.getElementById('next3work').addEventListener('click', function () { goNext(); });
    document.getElementById('next3med').addEventListener('click', function () { goNext(); });
    document.getElementById('next4').addEventListener('click', function () { goNext(); });
    document.getElementById('next5').addEventListener('click', function () { goNext(); });
    document.getElementById('next6').addEventListener('click', function () { goNext(); });

    // Back buttons — all use goBack() for dynamic sequence
    var backBtns = document.querySelectorAll('#quizOverlay .btn-back');
    for (var b = 0; b < backBtns.length; b++) {
      (function (btn) {
        btn.addEventListener('click', function () {
          goBack();
        });
      })(backBtns[b]);
    }

    // Multi-select: Usage (step 2)
    var usageBtns = document.querySelectorAll('#usageGrid .option-btn');
    for (var u = 0; u < usageBtns.length; u++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '2'); });
      })(usageBtns[u]);
    }

    // Multi-select: Contexte Travail (step 3work)
    var ctxWorkBtns = document.querySelectorAll('#contexteWorkGrid .option-btn');
    for (var cw = 0; cw < ctxWorkBtns.length; cw++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '3work'); });
      })(ctxWorkBtns[cw]);
    }

    // Multi-select: Contexte Médical (step 3med)
    var ctxMedBtns = document.querySelectorAll('#contexteMedGrid .option-btn');
    for (var cm = 0; cm < ctxMedBtns.length; cm++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '3med'); });
      })(ctxMedBtns[cm]);
    }

    // Multi-select: Corps (step 4)
    var corpsBtns = document.querySelectorAll('#corpsGrid .option-btn');
    for (var c = 0; c < corpsBtns.length; c++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '4'); });
      })(corpsBtns[c]);
    }

    // Multi-select: Type exo (step 5)
    var typeBtns = document.querySelectorAll('#typeExoGrid .option-btn');
    for (var te = 0; te < typeBtns.length; te++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '5'); });
      })(typeBtns[te]);
    }

    // Multi-select: Budget (step 6)
    var budgetBtns = document.querySelectorAll('#budgetGrid .option-btn');
    for (var d = 0; d < budgetBtns.length; d++) {
      (function (btn) {
        btn.addEventListener('click', function () { multiPick(btn, '6'); });
      })(budgetBtns[d]);
    }

    // Submit
    var submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
      submitBtn.addEventListener('click', function (e) {
        e.preventDefault();
        submitQuiz();
      });
    }

    // "Parcourir le site" closes the popup
    var browseBtn = document.getElementById('quizBrowseBtn');
    if (browseBtn) {
      browseBtn.addEventListener('click', function (e) {
        e.preventDefault();
        closePopup();
      });
    }

    updateTheme();
  });

})();

</script>
