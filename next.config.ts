import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  reactStrictMode: true,
  // Keep framework-generated agent docs out of the application repository.
  agentRules: false,
  // Arena's proxied live preview is served on a sandbox subdomain in development.
  allowedDevOrigins: ["*.e2b.app"],
  experimental: {
    optimizePackageImports: ["three", "@react-three/fiber", "@react-three/drei"],
    agentUpgrade: false,
  },
};

export default nextConfig;
