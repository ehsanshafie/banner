"use client";

import { RoundedBox } from "@react-three/drei";
import { Canvas, useFrame } from "@react-three/fiber";
import { useMemo, useRef } from "react";
import * as THREE from "three";
import type { PromoProduct } from "@/lib/promo-products";

type PromoSceneProps = {
  current: PromoProduct;
  outgoing?: PromoProduct;
  transitionStartedAt: number;
  reducedMotion: boolean;
};

type AnimatedProductProps = {
  product: PromoProduct;
  phase: "entering" | "leaving";
  transitionStartedAt: number;
  reducedMotion: boolean;
};

const ENTRY_DURATION = 0.9;
const EXIT_DURATION = 0.74;

function clamp01(value: number) {
  return Math.min(1, Math.max(0, value));
}

function easeOutBack(value: number) {
  const c1 = 1.70158;
  const c3 = c1 + 1;
  return 1 + c3 * Math.pow(value - 1, 3) + c1 * Math.pow(value - 1, 2);
}

function easeInCubic(value: number) {
  return value * value * value;
}

function ScatterField({
  primary,
  secondary,
  reducedMotion,
}: Pick<PromoProduct["colors"], "primary" | "secondary"> & {
  reducedMotion: boolean;
}) {
  const points = useRef<THREE.Points>(null);
  const positions = useMemo(() => {
    const values = new Float32Array(170 * 3);
    let seed = 1031;
    const random = () => {
      seed = (seed * 1664525 + 1013904223) % 4294967296;
      return seed / 4294967296;
    };

    for (let index = 0; index < values.length; index += 3) {
      values[index] = (random() - 0.5) * 6.9;
      values[index + 1] = (random() - 0.48) * 3.25;
      values[index + 2] = -1.8 + random() * 1.6;
    }

    return values;
  }, []);

  useFrame(({ clock }) => {
    if (!points.current || reducedMotion) return;

    const time = clock.getElapsedTime();
    points.current.rotation.z = time * 0.025;
    points.current.position.y = Math.sin(time * 0.75) * 0.035;
  });

  return (
    <>
      <points ref={points}>
        <bufferGeometry>
          <bufferAttribute attach="attributes-position" args={[positions, 3]} />
        </bufferGeometry>
        <pointsMaterial
          color={primary}
          size={0.035}
          sizeAttenuation
          transparent
          opacity={0.65}
          depthWrite={false}
        />
      </points>
      <group rotation={[0.08, 0.12, 0]}>
        <mesh position={[-2.48, 0.82, -0.8]} rotation={[0.4, 0.3, 0.1]}>
          <octahedronGeometry args={[0.08, 0]} />
          <meshBasicMaterial color={secondary} transparent opacity={0.75} />
        </mesh>
        <mesh position={[2.1, -0.66, -0.7]} rotation={[0.2, 0.6, 0.2]}>
          <octahedronGeometry args={[0.06, 0]} />
          <meshBasicMaterial color={primary} transparent opacity={0.7} />
        </mesh>
        <mesh position={[2.72, 0.47, -1.1]} rotation={[0.2, 0.4, 0.9]}>
          <tetrahedronGeometry args={[0.055, 0]} />
          <meshBasicMaterial color={secondary} transparent opacity={0.62} />
        </mesh>
      </group>
    </>
  );
}

function ProductPlinth({ colors }: Pick<PromoProduct, "colors">) {
  return (
    <group position={[0, -1.27, -0.32]} rotation={[-Math.PI / 2, 0, 0]}>
      <mesh>
        <ringGeometry args={[0.77, 1.1, 56]} />
        <meshBasicMaterial color={colors.primary} transparent opacity={0.18} side={THREE.DoubleSide} />
      </mesh>
      <mesh position={[0, 0, 0.012]}>
        <ringGeometry args={[1.22, 1.245, 56]} />
        <meshBasicMaterial color={colors.secondary} transparent opacity={0.4} side={THREE.DoubleSide} />
      </mesh>
      <mesh position={[0, 0, -0.012]}>
        <circleGeometry args={[0.73, 48]} />
        <meshBasicMaterial color={colors.primary} transparent opacity={0.055} side={THREE.DoubleSide} />
      </mesh>
    </group>
  );
}

function HeadphonesModel({ colors }: Pick<PromoProduct, "colors">) {
  return (
    <group rotation={[0.08, -0.47, -0.08]}>
      <mesh position={[0, 0.16, 0]}>
        <torusGeometry args={[0.91, 0.13, 18, 56, Math.PI]} />
        <meshStandardMaterial color={colors.primary} metalness={0.45} roughness={0.22} />
      </mesh>
      <mesh position={[0, 0.18, -0.045]}>
        <torusGeometry args={[0.91, 0.041, 14, 48, Math.PI]} />
        <meshStandardMaterial color="#f6ffe5" emissive={colors.primary} emissiveIntensity={0.28} metalness={0.2} roughness={0.3} />
      </mesh>
      <RoundedBox args={[0.46, 0.17, 0.15]} radius={0.06} smoothness={4} position={[-0.66, -0.39, 0]} rotation={[0, 0, -0.43]}>
        <meshStandardMaterial color={colors.primary} metalness={0.35} roughness={0.28} />
      </RoundedBox>
      <RoundedBox args={[0.46, 0.17, 0.15]} radius={0.06} smoothness={4} position={[0.66, -0.39, 0]} rotation={[0, 0, 0.43]}>
        <meshStandardMaterial color={colors.primary} metalness={0.35} roughness={0.28} />
      </RoundedBox>
      <group position={[-0.89, -0.74, 0.03]} rotation={[Math.PI / 2, 0, -0.08]}>
        <mesh>
          <cylinderGeometry args={[0.35, 0.29, 0.26, 32]} />
          <meshStandardMaterial color="#141713" metalness={0.64} roughness={0.18} />
        </mesh>
        <mesh position={[0, 0, 0.135]}>
          <cylinderGeometry args={[0.23, 0.2, 0.016, 32]} />
          <meshStandardMaterial color="#050704" roughness={0.86} />
        </mesh>
      </group>
      <group position={[0.89, -0.74, 0.03]} rotation={[Math.PI / 2, 0, 0.08]}>
        <mesh>
          <cylinderGeometry args={[0.35, 0.29, 0.26, 32]} />
          <meshStandardMaterial color="#141713" metalness={0.64} roughness={0.18} />
        </mesh>
        <mesh position={[0, 0, 0.135]}>
          <cylinderGeometry args={[0.23, 0.2, 0.016, 32]} />
          <meshStandardMaterial color="#050704" roughness={0.86} />
        </mesh>
      </group>
      <mesh position={[0.98, -0.73, 0.2]}>
        <sphereGeometry args={[0.045, 18, 18]} />
        <meshBasicMaterial color={colors.secondary} />
      </mesh>
    </group>
  );
}

function SneakerModel({ colors }: Pick<PromoProduct, "colors">) {
  return (
    <group position={[0, -0.1, 0]} rotation={[0.16, -0.52, -0.11]}>
      <RoundedBox args={[2.05, 0.28, 0.82]} radius={0.14} smoothness={5} position={[0.03, -0.67, 0]}>
        <meshStandardMaterial color="#fff8e4" metalness={0.04} roughness={0.34} />
      </RoundedBox>
      <RoundedBox args={[1.64, 0.54, 0.72]} radius={0.19} smoothness={5} position={[-0.12, -0.33, 0]} rotation={[0, 0, -0.06]}>
        <meshStandardMaterial color={colors.primary} metalness={0.16} roughness={0.27} />
      </RoundedBox>
      <mesh position={[0.79, -0.37, 0]} scale={[0.76, 0.46, 0.79]}>
        <sphereGeometry args={[0.72, 32, 24]} />
        <meshStandardMaterial color={colors.primary} metalness={0.12} roughness={0.25} />
      </mesh>
      <RoundedBox args={[0.58, 0.62, 0.75]} radius={0.18} smoothness={5} position={[-0.79, -0.25, 0]} rotation={[0, 0, 0.1]}>
        <meshStandardMaterial color={colors.secondary} metalness={0.12} roughness={0.3} />
      </RoundedBox>
      <mesh position={[-0.06, -0.05, 0.39]} rotation={[0.12, 0, -0.08]}>
        <planeGeometry args={[1.01, 0.25, 1, 1]} />
        <meshStandardMaterial color="#fff8e7" metalness={0.04} roughness={0.38} />
      </mesh>
      {[-0.36, -0.1, 0.16, 0.42].map((x) => (
        <mesh key={x} position={[x, -0.06, 0.42]} rotation={[0.12, 0, -0.08]}>
          <boxGeometry args={[0.16, 0.036, 0.035]} />
          <meshStandardMaterial color="#fff9eb" roughness={0.36} />
        </mesh>
      ))}
      <mesh position={[-0.08, -0.72, 0.42]}>
        <boxGeometry args={[1.35, 0.06, 0.05]} />
        <meshBasicMaterial color={colors.secondary} transparent opacity={0.76} />
      </mesh>
    </group>
  );
}

function WatchModel({ colors }: Pick<PromoProduct, "colors">) {
  return (
    <group rotation={[0.06, -0.5, 0.08]}>
      <RoundedBox args={[0.52, 2.08, 0.17]} radius={0.2} smoothness={5} position={[0, 0, -0.08]}>
        <meshStandardMaterial color={colors.primary} metalness={0.48} roughness={0.25} />
      </RoundedBox>
      <RoundedBox args={[0.7, 0.7, 0.3]} radius={0.23} smoothness={6} position={[0, 0, 0.06]}>
        <meshStandardMaterial color="#d8dcff" metalness={0.7} roughness={0.18} />
      </RoundedBox>
      <mesh position={[0, 0, 0.225]} rotation={[0, 0, 0]}>
        <cylinderGeometry args={[0.29, 0.29, 0.05, 48]} />
        <meshStandardMaterial color="#141735" metalness={0.45} roughness={0.17} emissive="#172769" emissiveIntensity={0.35} />
      </mesh>
      <mesh position={[0, 0, 0.255]}>
        <torusGeometry args={[0.29, 0.019, 12, 48]} />
        <meshBasicMaterial color={colors.secondary} />
      </mesh>
      <mesh position={[0.055, 0.06, 0.274]} rotation={[0, 0, -0.72]}>
        <boxGeometry args={[0.018, 0.18, 0.018]} />
        <meshBasicMaterial color="#d8ffff" />
      </mesh>
      <mesh position={[-0.055, -0.04, 0.275]} rotation={[0, 0, 1.04]}>
        <boxGeometry args={[0.016, 0.13, 0.018]} />
        <meshBasicMaterial color="#a4ffed" />
      </mesh>
      <mesh position={[0.39, 0, 0.06]} rotation={[0, Math.PI / 2, 0]}>
        <cylinderGeometry args={[0.07, 0.07, 0.09, 18]} />
        <meshStandardMaterial color={colors.secondary} metalness={0.75} roughness={0.2} />
      </mesh>
      <mesh position={[0, 0.97, 0.02]}>
        <boxGeometry args={[0.23, 0.08, 0.22]} />
        <meshStandardMaterial color={colors.secondary} metalness={0.55} roughness={0.21} />
      </mesh>
      <mesh position={[0, -0.97, 0.02]}>
        <boxGeometry args={[0.23, 0.08, 0.22]} />
        <meshStandardMaterial color={colors.secondary} metalness={0.55} roughness={0.21} />
      </mesh>
    </group>
  );
}

function ProductModel({ product }: Pick<AnimatedProductProps, "product">) {
  switch (product.model) {
    case "sneaker":
      return <SneakerModel colors={product.colors} />;
    case "watch":
      return <WatchModel colors={product.colors} />;
    default:
      return <HeadphonesModel colors={product.colors} />;
  }
}

function AnimatedProduct({
  product,
  phase,
  transitionStartedAt,
  reducedMotion,
}: AnimatedProductProps) {
  const group = useRef<THREE.Group>(null);

  useFrame(({ clock }) => {
    if (!group.current) return;

    const elapsed = Math.max(0, (performance.now() - transitionStartedAt) / 1000);
    const float = reducedMotion ? 0 : Math.sin(clock.getElapsedTime() * 1.85 + (phase === "entering" ? 0 : 1.7)) * 0.045;

    if (reducedMotion) {
      group.current.position.set(0, float, 0);
      group.current.rotation.set(0, 0, 0);
      group.current.scale.setScalar(1);
      return;
    }

    if (phase === "leaving") {
      const progress = easeInCubic(clamp01(elapsed / EXIT_DURATION));
      group.current.position.set(THREE.MathUtils.lerp(0, -4.8, progress), float + progress * 0.22, -progress * 0.72);
      group.current.rotation.set(progress * 0.23, progress * 1.4, -progress * 0.16);
      group.current.scale.setScalar(THREE.MathUtils.lerp(1, 0.58, progress));
      return;
    }

    const progress = easeOutBack(clamp01(elapsed / ENTRY_DURATION));
    const idle = clamp01((elapsed - ENTRY_DURATION) / 1.2);
    group.current.position.set(THREE.MathUtils.lerp(4.9, 0, progress), float, THREE.MathUtils.lerp(-1, 0, progress));
    group.current.rotation.set(idle * 0.03, THREE.MathUtils.lerp(1.35, 0, progress) + Math.sin(clock.getElapsedTime() * 0.65) * 0.035, -idle * 0.025);
    group.current.scale.setScalar(THREE.MathUtils.lerp(0.56, 1, progress));
  });

  return (
    <group ref={group}>
      <ProductModel product={product} />
    </group>
  );
}

function SceneContent({ current, outgoing, transitionStartedAt, reducedMotion }: PromoSceneProps) {
  return (
    <>
      <ambientLight intensity={1.35} />
      <directionalLight position={[2.8, 3.4, 4.5]} intensity={2.4} color="#ffffff" />
      <pointLight position={[-2.6, 0.9, 2.2]} intensity={16} distance={6.5} color={current.colors.primary} />
      <pointLight position={[2.3, -1.1, 1.6]} intensity={10} distance={5.3} color={current.colors.secondary} />
      <ScatterField primary={current.colors.primary} secondary={current.colors.secondary} reducedMotion={reducedMotion} />
      <ProductPlinth colors={current.colors} />
      {outgoing ? (
        <AnimatedProduct
          product={outgoing}
          phase="leaving"
          transitionStartedAt={transitionStartedAt}
          reducedMotion={reducedMotion}
        />
      ) : null}
      <AnimatedProduct
        product={current}
        phase="entering"
        transitionStartedAt={transitionStartedAt}
        reducedMotion={reducedMotion}
      />
    </>
  );
}

export function PromoScene(props: PromoSceneProps) {
  return (
    <Canvas
      aria-hidden="true"
      dpr={[1, 1.55]}
      camera={{ position: [0, 0.03, 7.7], fov: 28, near: 0.1, far: 30 }}
      gl={{ alpha: true, antialias: true, powerPreference: "high-performance", stencil: false }}
      onCreated={({ gl }) => {
        gl.setClearColor(0x000000, 0);
        gl.toneMapping = THREE.ACESFilmicToneMapping;
        gl.toneMappingExposure = 1.12;
      }}
    >
      <SceneContent {...props} />
    </Canvas>
  );
}
