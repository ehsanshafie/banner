import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  reactStrictMode: true,
  // Keep framework-generated agent docs out of the application repository.
  agentRules: false,
  experimental: {
    optimizePackageImports: ["three", "@react-three/fiber", "@react-three/drei"],
    agentUpgrade: false,
  },
};

export default nextConfig;
