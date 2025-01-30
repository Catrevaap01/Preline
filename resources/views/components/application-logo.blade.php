<svg viewBox="0 0 250 160" width="100%" height="100">
  <!-- Definindo os gradientes para o modo escuro -->
  <defs>
    <!-- Gradiente para o texto "Pre" (modo escuro) -->
    <linearGradient id="gradientPre" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:#1e3d58; stop-opacity:1" />
      <stop offset="100%" style="stop-color:#4f7b99; stop-opacity:1" />
    </linearGradient>
    <!-- Gradiente para o texto "line" (modo escuro) -->
    <linearGradient id="gradientLine" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:#2d6a4f; stop-opacity:1" />
      <stop offset="100%" style="stop-color:#50a15f; stop-opacity:1" />
    </linearGradient>
    <!-- Gradiente para a linha curva (modo escuro) -->
    <linearGradient id="gradientLineCurve" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" style="stop-color:#f1a500; stop-opacity:1" />
      <stop offset="100%" style="stop-color:#f1c27d; stop-opacity:1" />
    </linearGradient>
    <!-- Gradiente para o ícone de lupa (círculo) no modo escuro -->
    <radialGradient id="gradientCircle" cx="50%" cy="50%" r="50%" fx="50%" fy="50%">
      <stop offset="0%" style="stop-color:#1e3d58; stop-opacity:1" />
      <stop offset="100%" style="stop-color:#4f7b99; stop-opacity:1" />
    </radialGradient>
  </defs>

  <!-- Texto "Pre" com gradiente (modo escuro) -->
  <text x="30" y="80" font-family="Arial, sans-serif" font-size="50" fill="url(#gradientPre)" font-weight="bold" letter-spacing="1">Pre</text>

  <!-- Texto "line" com gradiente (modo escuro) -->
  <text x="110" y="80" font-family="Arial, sans-serif" font-size="50" fill="url(#gradientLine)" font-weight="bold" letter-spacing="1">line</text>

  <!-- Linha curva abaixo do texto representando a comparação de preços com gradiente (modo escuro) -->
  <path d="M 17.68,97.68 Q 72.26,78.89 127.83,97.68 Q 182.4,116.46 237.99,97.68" stroke="url(#gradientLineCurve)" stroke-width="5" fill="transparent" stroke-linecap="round" stroke-linejoin="round"/>

  <!-- Ícone de lupa com gradiente (modo escuro) -->
  <circle cx="186.29" cy="67" r="18" stroke="url(#gradientCircle)" stroke-width="4" fill="transparent"/>

  <line x1="201.31" y1="78.02" x2="219.74" y2="95.82" stroke="url(#gradientCircle)" stroke-width="3.46" stroke-linecap="round"/>
</svg>

