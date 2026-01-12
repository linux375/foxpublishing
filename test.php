<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Advanced Gmail AI Button</title>

  <!-- ✅ GSAP Core -->
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <!-- ✅ MorphSVG Plugin (trial build for local/demo use) -->
  <script src="https://assets.codepen.io/16327/MorphSVGPlugin3.min.js"></script>

  <style>
    :root {
      --size: 120px;
      --glow: rgba(255, 255, 255, 0.45);
    }

    body {
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle at center, #0b0b0e 0%, #020203 100%);
      overflow: hidden;
    }

    .ai-button {
      position: relative;
      width: var(--size);
      height: var(--size);
      cursor: pointer;
      border-radius: 50%;
      backdrop-filter: blur(12px);
      transition: transform 0.6s cubic-bezier(0.19, 1, 0.22, 1);
      box-shadow:
        0 0 25px rgba(255, 255, 255, 0.08),
        0 0 50px rgba(255, 255, 255, 0.05);
      overflow: hidden;
    }

    /* Shimmering gradient layer */
    .gradient-layer {
      position: absolute;
      inset: 0;
      border-radius: inherit;
      background: conic-gradient(
        from 0deg,
        #6d4aff,
        #00e7ff,
        #ffc26f,
        #ff7b72,
        #6d4aff
      );
      animation: rotateGradient 8s linear infinite;
      opacity: 0.8;
      transition: opacity 0.4s ease;
    }

    /* Highlight ring */
    .ring {
      position: absolute;
      inset: -4px;
      border-radius: inherit;
      border: 2px solid rgba(255, 255, 255, 0.15);
      box-shadow: 0 0 30px var(--glow);
      opacity: 0.4;
      transition: opacity 0.4s ease;
    }

    /* SVG Morph layer */
    svg {
      width: var(--size);
      height: var(--size);
      position: relative;
      z-index: 2;
      pointer-events: none;
      filter: drop-shadow(0 0 6px rgba(255, 255, 255, 0.2));
    }

    /* Hover effects */
    .ai-button:hover {
      transform: scale(1.1);
    }
    .ai-button:hover .gradient-layer {
      opacity: 1;
      animation-duration: 5s;
    }
    .ai-button:hover .ring {
      opacity: 0.8;
    }

    /* Label inside the button */
    .label {
      position: absolute;
      bottom: -40px;
      width: 100%;
      text-align: center;
      color: #cfcfcf;
      font-family: 'Inter', sans-serif;
      font-size: 0.9rem;
      letter-spacing: 0.5px;
      opacity: 0.7;
    }

    @keyframes rotateGradient {
      0% {
        transform: rotate(0deg);
      }
      100% {
        transform: rotate(360deg);
      }
    }
  </style>
</head>

<body>
  <div class="ai-button">
    <div class="gradient-layer"></div>
    <div class="ring"></div>
    <svg viewBox="0 0 100 100">
      <path id="morph-path"
        d="M50,5 C78,5 95,22 95,50 C95,78 78,95 50,95 C22,95 5,78 5,50 C5,22 22,5 50,5Z"
        fill="rgba(255,255,255,0.08)" />
    </svg>
    <div class="label">Ask Gemini</div>
  </div>

  <script>
    gsap.registerPlugin(MorphSVGPlugin);

    const path = document.querySelector("#morph-path");
    const button = document.querySelector(".ai-button");

    // 🔹 Define shapes (circle → hexagon → star → organic blob)
    const shapes = [
      "M50,5 C78,5 95,22 95,50 C95,78 78,95 50,95 C22,95 5,78 5,50 C5,22 22,5 50,5Z", // circle
      "M50 5 L93 25 L93 75 L50 95 L7 75 L7 25 Z", // hexagon
      "M50 5 L61 35 L95 35 L68 57 L79 91 L50 70 L21 91 L32 57 L5 35 L39 35 Z", // star
      "M50 5 Q70 15 90 40 T50 95 T10 60 Q15 25 50 5Z" // organic blob
    ];

    let morphTween = null;
    let current = 0;

    // 🪄 Hover enter: morph and shimmer intensify
    button.addEventListener("mouseenter", () => {
      morphTween = gsap.to(path, {
        keyframes: shapes.map(s => ({ morphSVG: s, duration: 2 })),
        repeat: -1,
        yoyo: true,
        ease: "power1.inOut"
      });
    });

    // 🌙 Hover leave: smoothly return to circle
    button.addEventListener("mouseleave", () => {
      morphTween?.kill();
      gsap.to(path, {
        duration: 1.2,
        ease: "power2.inOut",
        morphSVG: shapes[0]
      });
    });
  </script>
</body>
</html>
