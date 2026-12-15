export type Season = "spring" | "summer" | "autumn" | "winter";

export type PromoProduct = {
  /** A stable key for links, analytics, and the WebGL timeline. */
  id: string;
  /** Product copy shown only after the multi-product opening sequence. */
  title: string;
  category: string;
  /** A local or CDN product image. This image is the moving WebGL artwork. */
  image: string;
  /** Replace with the destination in the host storefront. */
  href: string;
  /** Prices are in toman. */
  price: number;
  salePrice: number;
  discount: number;
  /** Internal effect profile; no season label is shown in the widget UI. */
  season: Season;
  colors: {
    primary: string;
    secondary: string;
    surface: string;
    glow: string;
  };
};

/**
 * This is the only content source for the banner. Replace these entries with
 * CMS/API data in the host store. The `image` field is mapped onto a true 3D
 * card in WebGL, so a supplied product photo moves with depth and perspective.
 */
export const promoProducts: PromoProduct[] = [
  {
    id: "aurora-headphones",
    title: "هدفون Aurora Max",
    category: "صدای فراگیر با حذف نویز هوشمند",
    image: "/products/aurora-headphones.webp",
    href: "#aurora-headphones",
    price: 19990000,
    salePrice: 16990000,
    discount: 15,
    season: "spring",
    colors: {
      primary: "#c5efb4",
      secondary: "#f9a8c7",
      surface: "#d9efe3",
      glow: "rgba(151, 224, 179, 0.55)",
    },
  },
  {
    id: "velocity-runner",
    title: "کتانی Velocity Flow",
    category: "سبک، سریع و آماده‌ی مسیر",
    image: "/products/velocity-sneaker.webp",
    href: "#velocity-runner",
    price: 12490000,
    salePrice: 8990000,
    discount: 28,
    season: "summer",
    colors: {
      primary: "#ffbe69",
      secondary: "#ff7f75",
      surface: "#f9bd82",
      glow: "rgba(255, 153, 77, 0.56)",
    },
  },
  {
    id: "ember-instant",
    title: "دوربین Ember Instant",
    category: "هر قاب، یک خاطره‌ی ماندگار",
    image: "/products/ember-camera.webp",
    href: "#ember-instant",
    price: 14990000,
    salePrice: 11990000,
    discount: 20,
    season: "autumn",
    colors: {
      primary: "#e9985f",
      secondary: "#f1c56d",
      surface: "#7a3c2b",
      glow: "rgba(207, 97, 48, 0.58)",
    },
  },
  {
    id: "solstice-watch",
    title: "ساعت Solstice S1",
    category: "زمان هوشمند، همیشه همراه",
    image: "/products/solstice-watch.webp",
    href: "#solstice-watch",
    price: 15990000,
    salePrice: 12750000,
    discount: 20,
    season: "winter",
    colors: {
      primary: "#aee7f4",
      secondary: "#8ba8ff",
      surface: "#173754",
      glow: "rgba(104, 192, 245, 0.6)",
    },
  },
];
