"use client";

import { RoundedBox, useTexture } from "@react-three/drei";
import { Canvas, useFrame } from "@react-three/fiber";
import { Suspense, useMemo, useRef } from "react";
import * as THREE from "three";
import { promoProducts, type PromoProduct, type Season } from "@/lib/promo-products";
import { getPromoTimelineState, PRODUCT_DURATION_MS } from "@/lib/promo-timeline";

type PromoSceneProps = {
  products: PromoProduct[];
  timelineStartedAt: number;
  activeIndex: number;
  mode: "intro" | "product";
  animationSpeed: number;
  effectIntensity: "soft" | "vivid";
  reducedMotion: boolean;
};

type ProductCardProps = {
  product: PromoProduct;
  texture: THREE.Texture;
  index: number;
  totalProducts: number;
  timelineStartedAt: number;
  animationSpeed: number;
  reducedMotion: boolean;
};

type SeasonalScatterProps = {
  season: Season;
  primary: string;
  secondary: string;
  effectIntensity: "soft" | "vivid";
  reducedMotion: boolean;
};

function clamp01(value: number) {
  return Math.min(1, Math.max(0, value));
}

function lerp(from: number, to: number, amount: number) {
  return from + (to - from) * amount;
}

function easeOutQuart(value: number) {
  return 1 - Math.pow(1 - value, 4);
}

function easeInQuart(value: number) {
  return value * value * value * value;
}

function ProductCard({
  product,
  texture,
  index,
  totalProducts,
  timelineStartedAt,
  animationSpeed,
  reducedMotion,
}: ProductCardProps) {
  const group = useRef<THREE.Group>(null);
  const frontLight = useRef<THREE.Mesh>(null);

  useFrame(({ clock }) => {
    if (!group.current) return;

    if (reducedMotion) {
      group.current.visible = index === 0;
      group.current.position.set(0, 0, 0);
      group.current.rotation.set(0.02, -0.14, 0);
      group.current.scale.setScalar(1);
      return;
    }

    const timeline = getPromoTimelineState(timelineStartedAt, totalProducts, animationSpeed, Date.now());
    const clockTime = clock.getElapsedTime();

    if (timeline.mode === "intro") {
      const time = timeline.elapsed / 1000;
      const centeredIndex = index - (totalProducts - 1) / 2;
      // Keep the opening composition readable even with all four products visible.
      // A smaller card scale plus a wider horizontal arc prevents product photos
      // from stacking on top of one another in a narrow banner.
      const spread = Math.max(0.98, Math.min(1.14, 4.46 / totalProducts));
      const entryDelay = index * Math.min(0.16, 0.72 / totalProducts);
      const entry = easeOutQuart(clamp01((time - entryDelay) / 0.86));
      const departure = easeInQuart(clamp01((time - 2.38) / 0.95));
      const direction = centeredIndex === 0 ? (index % 2 === 0 ? 1 : -1) : Math.sign(centeredIndex);
      const offsetX = centeredIndex * spread;
      const offsetY = Math.sin(index * 1.7 + totalProducts) * 0.16;
      const offsetZ = 0.18 + (index % 2) * 0.16;
      const scatterX = direction * (3.15 + Math.abs(centeredIndex) * 0.68);
      const scatterY = index % 2 === 0 ? 1.48 : -1.55;
      const scatterZ = -1.3 - (index % 3) * 0.3;
      const startX = index % 2 === 0 ? 4.7 : -4.7;
      const startY = index % 2 === 0 ? 1.6 : -1.55;
      const microFloat = Math.sin(clockTime * 1.9 + index * 1.4) * 0.028 * (1 - departure);

      group.current.visible = time > entryDelay * 0.6 && departure < 0.99;
      group.current.position.set(
        lerp(startX, offsetX, entry) + scatterX * departure,
        lerp(startY, offsetY, entry) + scatterY * departure + microFloat,
        lerp(-2.4, offsetZ, entry) + scatterZ * departure,
      );
      group.current.rotation.set(
        lerp(index % 2 === 0 ? 0.9 : -0.8, -centeredIndex * 0.075, entry) + departure * (index % 2 ? -0.6 : 0.6),
        lerp(index % 2 === 0 ? 1.5 : -1.5, centeredIndex * 0.2, entry) + departure * direction * 1.1,
        lerp(index % 2 === 0 ? 1.05 : -1.05, centeredIndex * 0.18, entry) + departure * direction * 1.2,
      );
      group.current.scale.setScalar(lerp(0.12, 0.48, entry) * lerp(1, 0.14, departure));
      return;
    }

    if (timeline.index !== index) {
      group.current.visible = false;
      return;
    }

    const time = timeline.elapsed / 1000;
    const enter = easeOutQuart(clamp01(time / 0.82));
    const leave = easeInQuart(clamp01((time - (PRODUCT_DURATION_MS / 1000 - 0.78)) / 0.78));
    const direction = index % 2 === 0 ? 1 : -1;
    const float = Math.sin(clockTime * 1.55 + index) * 0.055 * (1 - leave);
    const tilt = Math.sin(clockTime * 0.58 + index * 1.7) * 0.045;

    group.current.visible = leave < 0.99;
    group.current.position.set(
      lerp(direction * 5.1, 0, enter) + lerp(0, -direction * 4.8, leave),
      lerp(direction * 0.42, 0, enter) + float + leave * 0.16,
      lerp(-1.8, 0.08, enter) - leave * 1.1,
    );
    group.current.rotation.set(
      lerp(direction * 0.34, 0.03, enter) + leave * 0.24,
      lerp(direction * 1.14, -direction * 0.2, enter) + tilt + leave * direction * 1.22,
      lerp(direction * 0.48, -direction * 0.035, enter) + leave * direction * 0.32,
    );
    group.current.scale.setScalar(lerp(0.64, 1.08, enter) * lerp(1, 0.3, leave));

    if (frontLight.current) {
      frontLight.current.rotation.z = clockTime * 0.17;
    }
  });

  return (
    <group ref={group}>
      <RoundedBox args={[1.82, 1.82, 0.16]} radius={0.19} smoothness={6} castShadow>
        <meshPhysicalMaterial
          color={product.colors.surface}
          metalness={0.38}
          roughness={0.22}
          clearcoat={0.82}
          clearcoatRoughness={0.16}
        />
      </RoundedBox>
      <RoundedBox args={[1.7, 1.7, 0.055]} radius={0.14} smoothness={6} position={[0, 0, 0.106]}>
        <meshPhysicalMaterial color="#ffffff" metalness={0.1} roughness={0.16} transmission={0.08} transparent opacity={0.94} />
      </RoundedBox>
      <mesh position={[0, 0, 0.141]} renderOrder={2}>
        <planeGeometry args={[1.6, 1.6]} />
        <meshBasicMaterial map={texture} toneMapped={false} />
      </mesh>
      <mesh ref={frontLight} position={[0.08, 0.24, 0.148]} rotation={[0, 0, -0.34]} renderOrder={3}>
        <planeGeometry args={[0.86, 0.025]} />
        <meshBasicMaterial color="#ffffff" transparent opacity={0.34} depthWrite={false} />
      </mesh>
      <mesh position={[0, 0, 0.16]} renderOrder={4}>
        <ringGeometry args={[0.79, 0.814, 4, 1, Math.PI / 4]} />
        <meshBasicMaterial color={product.colors.primary} transparent opacity={0.68} side={THREE.DoubleSide} />
      </mesh>
    </group>
  );
}

function ProductDeck({
  products,
  timelineStartedAt,
  animationSpeed,
  reducedMotion,
}: Omit<PromoSceneProps, "activeIndex" | "mode" | "effectIntensity">) {
  const textures = useTexture(products.map((product) => product.image)) as THREE.Texture[];

  return (
    <group>
      {products.map((product, index) => (
        <ProductCard
          key={product.id}
          product={product}
          texture={textures[index]}
          index={index}
          totalProducts={products.length}
          timelineStartedAt={timelineStartedAt}
          animationSpeed={animationSpeed}
          reducedMotion={reducedMotion}
        />
      ))}
    </group>
  );
}

function seasonalSeeds() {
  let value = 283;
  const next = () => {
    value = (value * 1664525 + 1013904223) % 4294967296;
    return value / 4294967296;
  };

  return Array.from({ length: 30 }, () => ({
    x: (next() - 0.5) * 7.2,
    y: (next() - 0.5) * 3.45,
    z: -0.85 - next() * 1.9,
    size: 0.026 + next() * 0.05,
    speed: 0.38 + next() * 0.75,
    phase: next() * Math.PI * 2,
  }));
}

function SeasonalScatter({ season, primary, secondary, effectIntensity, reducedMotion }: SeasonalScatterProps) {
  const field = useRef<THREE.Group>(null);
  const seeds = useMemo(() => seasonalSeeds(), []);
  const visibleSeeds = effectIntensity === "soft" ? seeds.slice(0, 16) : seeds;

  useFrame(({ clock }) => {
    if (!field.current || reducedMotion) return;

    const time = clock.getElapsedTime();
    field.current.children.forEach((node, index) => {
      const seed = seeds[index];
      if (!seed) return;

      if (season === "spring") {
        const rain = index % 3 === 0;
        const fall = ((time * seed.speed + seed.phase) % 4.7) - 2.35;
        node.position.set(seed.x, rain ? fall : seed.y + Math.sin(time * seed.speed + seed.phase) * 0.2, seed.z);
        node.rotation.set(rain ? 0.2 : 0, rain ? 0 : time * seed.speed * 0.7, rain ? -0.34 : Math.sin(time + seed.phase) * 0.5);
      } else if (season === "summer") {
        node.position.set(seed.x, seed.y + Math.sin(time * seed.speed + seed.phase) * 0.22, seed.z);
        node.rotation.set(time * 0.2, time * seed.speed * 0.36, 0);
      } else if (season === "autumn") {
        const fall = ((time * seed.speed * 0.48 + seed.phase) % 4.2) - 2.1;
        node.position.set(seed.x + Math.sin(time + seed.phase) * 0.32, fall, seed.z);
        node.rotation.set(time * 1.25 + seed.phase, time * 0.58, Math.sin(time + seed.phase) * 0.8);
      } else {
        const fall = ((time * seed.speed * 0.34 + seed.phase) % 4.6) - 2.3;
        node.position.set(seed.x + Math.sin(time * 0.7 + seed.phase) * 0.18, fall, seed.z);
        node.rotation.set(time * 0.15, time * 0.2, 0);
      }
    });
  });

  return (
    <group ref={field}>
      {visibleSeeds.map((seed, index) => {
        const isRain = season === "spring" && index % 3 === 0;
        const isPetal = season === "spring" && !isRain;
        const isLeaf = season === "autumn";
        const color = index % 2 === 0 ? primary : secondary;

        return (
          <mesh key={`${season}-${index}`} position={[seed.x, seed.y, seed.z]} scale={isLeaf ? [1.22, 0.65, 1] : undefined}>
            {isRain ? <boxGeometry args={[0.014, 0.19, 0.014]} /> : null}
            {isPetal || isLeaf ? <circleGeometry args={[seed.size, 12]} /> : null}
            {season === "summer" || season === "winter" ? <sphereGeometry args={[seed.size, 12, 12]} /> : null}
            <meshBasicMaterial
              color={color}
              transparent
              opacity={season === "winter" ? 0.9 : 0.82}
              depthWrite={false}
              side={THREE.DoubleSide}
            />
          </mesh>
        );
      })}
    </group>
  );
}

function GroundHalo({ primary, secondary }: Pick<PromoProduct["colors"], "primary" | "secondary">) {
  return (
    <group position={[0, -1.41, -0.45]} rotation={[-Math.PI / 2, 0, 0]}>
      <mesh>
        <circleGeometry args={[1.12, 64]} />
        <meshBasicMaterial color={primary} transparent opacity={0.1} side={THREE.DoubleSide} />
      </mesh>
      <mesh position={[0, 0, 0.008]}>
        <ringGeometry args={[1.14, 1.17, 64]} />
        <meshBasicMaterial color={secondary} transparent opacity={0.5} side={THREE.DoubleSide} />
      </mesh>
      <mesh position={[0, 0, -0.01]}>
        <ringGeometry args={[1.35, 1.365, 64]} />
        <meshBasicMaterial color={primary} transparent opacity={0.22} side={THREE.DoubleSide} />
      </mesh>
    </group>
  );
}

function SceneContent({
  products = promoProducts,
  timelineStartedAt = 0,
  activeIndex = 0,
  mode = "intro",
  animationSpeed = 1,
  effectIntensity = "vivid",
  reducedMotion = false,
}: PromoSceneProps) {
  const activeProduct = products[activeIndex] ?? products[0] ?? promoProducts[0];
  if (!activeProduct) return null;

  const isOpening = mode === "intro";
  const primary = isOpening ? "#e8e8e8" : activeProduct.colors.primary;
  const secondary = isOpening ? "#d6b78e" : activeProduct.colors.secondary;

  return (
    <>
      <ambientLight intensity={1.28} />
      <directionalLight position={[3.8, 4.5, 4.8]} intensity={2.65} color="#ffffff" castShadow shadow-mapSize={[512, 512]} />
      <pointLight position={[-2.7, 1.9, 2]} intensity={20} distance={7} color={primary} />
      <pointLight position={[2.2, -1.1, 1.8]} intensity={13} distance={5.7} color={secondary} />
      <SeasonalScatter
        season={activeProduct.season}
        primary={primary}
        secondary={secondary}
        effectIntensity={effectIntensity}
        reducedMotion={reducedMotion}
      />
      <GroundHalo primary={primary} secondary={secondary} />
      <Suspense fallback={null}>
        <ProductDeck
          products={products}
          timelineStartedAt={timelineStartedAt}
          animationSpeed={animationSpeed}
          reducedMotion={reducedMotion}
        />
      </Suspense>
    </>
  );
}

export function PromoScene(props: PromoSceneProps) {
  return (
    <Canvas
      aria-hidden="true"
      shadows="percentage"
      dpr={[1, 1.7]}
      camera={{ position: [0, 0.03, 7.8], fov: 28, near: 0.1, far: 30 }}
      gl={{ alpha: true, antialias: true, powerPreference: "high-performance", stencil: false }}
      onCreated={({ gl }) => {
        gl.setClearColor(0x000000, 0);
        gl.toneMapping = THREE.ACESFilmicToneMapping;
        gl.toneMappingExposure = 1.18;
      }}
    >
      <SceneContent {...props} />
    </Canvas>
  );
}
