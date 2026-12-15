import type { CSSProperties } from "react";

export type AtmosphereMode = "prism" | "spark" | "ribbons" | "orbit" | "confetti";
export type EffectIntensity = "soft" | "vivid";

type BannerAtmosphereProps = {
  mode: AtmosphereMode;
  intensity: EffectIntensity;
};

type AtmosphereSeed = {
  x: number;
  y: number;
  size: number;
  delay: number;
  duration: number;
  rotation: number;
};

const ATMOSPHERE_SEEDS: AtmosphereSeed[] = [
  { x: 3, y: 18, size: 7, delay: -1.2, duration: 7.8, rotation: 18 },
  { x: 8, y: 72, size: 11, delay: -4.1, duration: 9.5, rotation: 74 },
  { x: 13, y: 39, size: 5, delay: -2.8, duration: 6.9, rotation: 132 },
  { x: 18, y: 86, size: 9, delay: -5.4, duration: 10.2, rotation: 232 },
  { x: 23, y: 12, size: 6, delay: -1.8, duration: 8.6, rotation: 42 },
  { x: 28, y: 57, size: 13, delay: -6.3, duration: 10.8, rotation: 198 },
  { x: 34, y: 28, size: 7, delay: -3.4, duration: 7.5, rotation: 283 },
  { x: 39, y: 78, size: 5, delay: -2.4, duration: 9.1, rotation: 312 },
  { x: 44, y: 8, size: 10, delay: -6.8, duration: 11.4, rotation: 72 },
  { x: 49, y: 47, size: 8, delay: -0.8, duration: 8.2, rotation: 254 },
  { x: 55, y: 92, size: 12, delay: -5.2, duration: 10.6, rotation: 111 },
  { x: 60, y: 21, size: 5, delay: -3.1, duration: 7.2, rotation: 340 },
  { x: 66, y: 65, size: 9, delay: -4.6, duration: 9.6, rotation: 165 },
  { x: 71, y: 35, size: 6, delay: -2.1, duration: 8.1, rotation: 44 },
  { x: 76, y: 84, size: 12, delay: -6.1, duration: 11.1, rotation: 281 },
  { x: 80, y: 14, size: 7, delay: -4.4, duration: 8.7, rotation: 206 },
  { x: 84, y: 53, size: 11, delay: -1.5, duration: 9.8, rotation: 96 },
  { x: 88, y: 28, size: 5, delay: -3.8, duration: 7.7, rotation: 329 },
  { x: 91, y: 74, size: 8, delay: -5.8, duration: 10.4, rotation: 147 },
  { x: 94, y: 42, size: 13, delay: -2.6, duration: 11.2, rotation: 18 },
  { x: 97, y: 9, size: 6, delay: -4.9, duration: 8.4, rotation: 263 },
  { x: 6, y: 94, size: 8, delay: -2.9, duration: 10.1, rotation: 306 },
  { x: 37, y: 96, size: 6, delay: -5.1, duration: 8.3, rotation: 71 },
  { x: 68, y: 5, size: 10, delay: -1.1, duration: 9.4, rotation: 189 },
];

export function BannerAtmosphere({ mode, intensity }: BannerAtmosphereProps) {
  const seeds = intensity === "soft" ? ATMOSPHERE_SEEDS.slice(0, 14) : ATMOSPHERE_SEEDS;

  return (
    <div className={`banner-atmosphere banner-atmosphere--${mode} banner-atmosphere--${intensity}`} aria-hidden="true">
      {seeds.map((seed, index) => {
        const style = {
          "--particle-x": `${seed.x}%`,
          "--particle-y": `${seed.y}%`,
          "--particle-size": `${seed.size}px`,
          "--particle-delay": `${seed.delay}s`,
          "--particle-duration": `${seed.duration}s`,
          "--particle-rotation": `${seed.rotation}deg`,
        } as CSSProperties;

        return <span key={index} style={style} />;
      })}
    </div>
  );
}
