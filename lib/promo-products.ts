export type ProductModel = "headphones" | "sneaker" | "watch";

export type PromoProduct = {
  /** A stable key used for React, analytics, and deep links. */
  id: string;
  /** Short copy that is visible in the banner. */
  title: string;
  /** Small category label shown above the product name. */
  category: string;
  /** Public product image used by the compact product thumbnail. */
  image: string;
  /** Destination in the host store. Replace this with the real product URL. */
  href: string;
  /** Original and sale prices, in toman. */
  price: number;
  salePrice: number;
  discount: number;
  /** Selects a lightweight, native WebGL product model. */
  model: ProductModel;
  /** Colours for the scene, so every offer has its own visual identity. */
  colors: {
    primary: string;
    secondary: string;
    glow: string;
  };
};

/**
 * Banner content is intentionally data-driven. In a storefront, replace this
 * array from your CMS/API; the component needs no markup changes.
 */
export const promoProducts: PromoProduct[] = [
  {
    id: "sonic-x8",
    title: "هدفون Sonic X8",
    category: "صدای فراگیر، بدون مرز",
    image: "/products/headphones.svg",
    href: "#sonic-x8",
    price: 19990000,
    salePrice: 16990000,
    discount: 15,
    model: "headphones",
    colors: {
      primary: "#c8ff38",
      secondary: "#6dffce",
      glow: "rgba(172, 255, 47, 0.34)",
    },
  },
  {
    id: "aero-run-02",
    title: "کتانی Aero Run 02",
    category: "قدم بعدی، سریع‌تر",
    image: "/products/sneaker.svg",
    href: "#aero-run-02",
    price: 12490000,
    salePrice: 8990000,
    discount: 28,
    model: "sneaker",
    colors: {
      primary: "#ffbf47",
      secondary: "#ff667a",
      glow: "rgba(255, 150, 71, 0.35)",
    },
  },
  {
    id: "orbit-s1",
    title: "ساعت هوشمند Orbit S1",
    category: "زمان، با ریتم شما",
    image: "/products/watch.svg",
    href: "#orbit-s1",
    price: 15990000,
    salePrice: 12750000,
    discount: 20,
    model: "watch",
    colors: {
      primary: "#9b8cff",
      secondary: "#56d8ff",
      glow: "rgba(123, 107, 255, 0.38)",
    },
  },
];
