# بنر فروشگاهی سه‌بعدی

یک دموی Next.js + TypeScript برای نوار بسیار باریک بالای فروشگاه: محصولات واقعیِ WebGL داخل `<canvas>` وارد می‌شوند، می‌ایستند، شناور می‌مانند و در یک لوپ نرم با محصول بعدی جایگزین می‌شوند. صفحه عمداً کاملاً سفید است و هیچ المان دیگری به‌جز خود نوار ندارد.

## اجرا

```bash
npm install
npm run dev -- --hostname 0.0.0.0
```

برای بیلد تولید:

```bash
npm run lint
npm run typecheck
npm run build
npm run start
```

## تغییر سریع محصولات

تمام محتوای بنر در [`lib/promo-products.ts`](./lib/promo-products.ts) است. برای عوض‌کردن محصول، آیتم‌های آرایه‌ی `promoProducts` را از CMS/API خودتان تولید یا ویرایش کنید:

```ts
{
  id: "aero-run-02",
  title: "کتانی Aero Run 02",
  category: "قدم بعدی، سریع‌تر",
  image: "/products/sneaker.svg",
  href: "/products/aero-run-02",
  price: 12490000,
  salePrice: 8990000,
  discount: 28,
  model: "sneaker",
  colors: {
    primary: "#ffbf47",
    secondary: "#ff667a",
    glow: "rgba(255, 150, 71, 0.35)",
  },
}
```

- `image`: عکس کوچک محصول در بخش اطلاعات؛ می‌تواند آدرس فایل `public` یا URL مورد استفاده‌ی Next Image باشد.
- `price` و `salePrice`: عدد قیمت به **تومان**؛ خروجی با ارقام فارسی فرمت می‌شود.
- `href`: مقصد واقعی محصول در فروشگاه شما.
- `model`: مدل WebGL سه‌بعدی. دموی فعلی شامل `headphones`، `sneaker` و `watch` است.
- `colors`: هویت رنگی محصول، نور صحنه و افکت پراکندگی ذرات را عوض می‌کند.

محصولات فعلی از مش‌های Three.js ساخته شده‌اند (نه GIF، ویدئو یا تصویر دو‌بعدی). برای افزودن فرم کالای جدید، یک مدل سبک دیگر در `components/PromoScene.tsx` اضافه کنید و مقدار آن را به union نوع `ProductModel` در فایل داده اضافه کنید.

## قرار دادن در فروشگاه اصلی

کامپوننت قابل انتقال است:

```tsx
import { TopPromoBanner } from "@/components/TopPromoBanner";

export default function StoreLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <TopPromoBanner />
      {children}
    </>
  );
}
```

در این دمو، لینک‌ها به هش اشاره می‌کنند تا صفحه‌ی سفید باقی بماند. در پروژه‌ی فروشگاهی مقدار `href` را با URL واقعی محصول یا مسیر route خودتان جایگزین کنید.

## جزئیات فنی

- **WebGL واقعی:** `three` + `@react-three/fiber`، با هندسه، نور، متریال، پلتفرم و ذرات سه‌بعدی.
- **سبک و سریع:** Canvas فقط در کلاینت و با dynamic import لود می‌شود، هیچ مدل خارجی یا درخواست asset حجیمی وجود ندارد و DPR روی 1.55 سقف دارد.
- **موشن حرفه‌ای:** ورود با easing فنری، خروج سه‌بعدی، شناوری idle و حلقه‌ی ۵.۴ ثانیه‌ای. نقطه‌های پایین نوار برای انتخاب دستی محصول هستند.
- **Mobile-first:** در موبایل، ارتفاع نوار ۱۰۸px است؛ اطلاعات قیمت و تخفیف حفظ می‌شود و مدل از بخش چپ داخل قاب باریک دیده می‌شود.
- **دسترس‌پذیری:** با `prefers-reduced-motion` حلقه و موشن‌های CSS متوقف می‌شوند، کنترل‌های انتخابی برچسب ARIA دارند و کل بنر یک لینک قابل‌کلیک است.
