# ویجت بنر سه‌بعدی فروشگاهی

این مخزن یک **ویجت مستقل Next.js / React** برای بنر بالای فروشگاه است؛ صفحه‌ی دمو فقط خود بنر و کنترل‌پنل آن را نمایش می‌دهد. ویجت یک Canvas واقعی WebGL دارد: عکس معمولی محصول روی یک کارت ضخیم و شیشه‌ای سه‌بعدی قرار می‌گیرد، با نور، عمق، سایه و پرسپکتیو حرکت می‌کند، سپس اطلاعات DOM محصول در سمت دیگر بنر نمایش داده می‌شود.

> این پروژه یک کامپوننت جادویی برای همه‌ی پروژه‌ها نیست. پیش از انتقال، بخش «پیش‌نیازها و سازگاری» را بخوانید. طراحی و راهنما عمداً به‌شکلی نوشته شده‌اند که یک توسعه‌دهنده یا AI coding agent بتواند ویجت را در پروژه‌ی میزبان بازسازی یا منتقل کند.

---

## خروجی و رفتار ویجت

- **سمت راست:** عکس محصول در کارت WebGL سه‌بعدی.
- **سمت چپ:** عنوان، زیرعنوان، قیمت اصلی، تخفیف و قیمت نهایی با انیمیشن ورود متن.
- **شروع چرخه:** همه‌ی محصولات انتخاب‌شده با فاصله‌ی واضح وارد صحنه می‌شوند؛ چهار محصول روی هم قرار نمی‌گیرند.
- **ادامه‌ی چرخه:** کارت‌ها پخش و خارج می‌شوند، سپس محصولات تک‌به‌تک ظاهر می‌شوند.
- **پراکندگی تمام‌عرض:** لایه‌ی CSS جدا از Canvas، سراسر بنر را با چند مدل قابل انتخاب پر می‌کند: پریسم، جرقه، روبان، مدار و کاغذی.
- **گرادینت کامل:** سه رنگ، زاویه و نقطه‌ی کانونی نور قابل تنظیم‌اند.
- **عکس بدون آلفا:** JPG، WebP و PNG معمولی پشتیبانی می‌شوند. عکس به‌عنوان یک پوستر روی کارت سه‌بعدی استفاده می‌شود؛ به PNG لایه‌باز یا پس‌زمینه‌ی شفاف نیاز نیست.

---

## پیش‌نیازها و سازگاری

این نسخه برای شرایط زیر ساخته شده است:

1. **Next.js App Router** یا یک React app که Client Component و CSS سراسری دارد.
2. مرورگری با WebGL؛ در صورت `prefers-reduced-motion`، ویجت محصول اول را بدون لوپ نمایش می‌دهد.
3. تصاویر باید از `public/` یا CDN دارای CORS درست سرو شوند. برای CDN خارجی، پاسخ تصویر باید هدر `Access-Control-Allow-Origin` مناسب داشته باشد، چون تصویر به WebGL texture تبدیل می‌شود.
4. بهترین خروجی با تصویر محصول تقریباً مربع (`1:1`) و حداقل `720×720` است. تصویر شفاف لازم نیست؛ WebP/JPEG معمولی توصیه می‌شود.
5. ویجت RTL است، اما جایگاه‌ها **فیزیکی** تعریف شده‌اند: محصول در راست و متن در چپ می‌ماند؛ بنابراین در موبایل به‌هم‌ریختگی RTL ایجاد نمی‌شود.

### وابستگی‌ها

```bash
npm install three @react-three/fiber @react-three/drei
```

پروژه‌ی دمو همچنین Next.js، TypeScript و ESLint دارد. برای ساخت:

```bash
npm install
npm run dev -- --hostname 0.0.0.0
npm run lint
npm run typecheck
npm run build
```

---

## نقشه‌ی معماری

```text
app/page.tsx
└─ TopPromoBanner                      UI و state سمت کلاینت
   ├─ BannerAtmosphere                 پراکندگی CSS تمام‌عرض
   ├─ PromoScene (R3F / Three.js)      کارت‌های عکس، نور و ذرات WebGL
   └─ Studio Controls                  فقط برای دمو و تنظیم زنده

lib/promo-products.ts                 کاتالوگ یا adapter داده‌ی CMS
lib/promo-timeline.ts                 ماشین زمان‌بندی لوپ
app/globals.css                       layout فیزیکی RTL + گرادینت + افکت‌ها
```

### مسئولیت هر فایل

| فایل | مسئولیت |
| --- | --- |
| `components/TopPromoBanner.tsx` | state تنظیمات، زمان‌بندی DOM، داده‌ی فعال، گرادینت و API ویجت |
| `components/PromoScene.tsx` | صحنه‌ی R3F، کارت سه‌بعدی با texture عکس، ورود گروهی، خروج و نمایش تکی |
| `components/BannerAtmosphere.tsx` | دانه‌های پراکندگی تمام‌عرض برای حالت‌های CSS |
| `lib/promo-products.ts` | داده‌ی محصول و رنگ‌های هر محصول |
| `lib/promo-timeline.ts` | مدت intro، مدت هر محصول و محاسبه‌ی مرحله‌ی فعلی بر اساس زمان |
| `app/globals.css` | تفکیک راست/چپ، responsive، رنگ، گرادینت، کنترل‌پنل و keyframeها |

---

## API ویجت

```tsx
import { TopPromoBanner } from "@/components/TopPromoBanner";
import type { PromoProduct } from "@/lib/promo-products";

const products: PromoProduct[] = [/* data from CMS or API */];

export default function StoreLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <TopPromoBanner products={products} showControls={false} />
      {children}
    </>
  );
}
```

### Props

| prop | type | default | کاربرد |
| --- | --- | --- | --- |
| `products` | `PromoProduct[]` | `promoProducts` | کاتالوگ محصول از CMS یا API میزبان |
| `showControls` | `boolean` | `true` | کنترل‌پنل دمو را فعال می‌کند؛ در فروشگاه واقعی معمولاً `false` باشد |

### مدل داده‌ی محصول

```ts
import type { PromoProduct } from "@/lib/promo-products";

const item: PromoProduct = {
  id: "sku-123",
  title: "نام محصول",
  category: "یک توضیح کوتاه و بدون ایموجی",
  image: "/products/sku-123.webp", // JPG / WebP / PNG معمولی
  href: "/products/sku-123",
  price: 12490000,       // تومان
  salePrice: 8990000,    // تومان
  discount: 28,
  // فقط برای نوع ذرات داخلی است؛ در UI برچسب فصل نمایش داده نمی‌شود.
  season: "summer",
  colors: {
    primary: "#ffbe69",
    secondary: "#ff7f75",
    surface: "#f9bd82",
    glow: "rgba(255, 153, 77, 0.56)",
  },
};
```

`season` فقط پروفایل داخلی ذرات WebGL را تعیین می‌کند (`spring | summer | autumn | winter`) و هیچ تیتر «بهار / پاییز / …» به کاربر نشان داده نمی‌شود.

---

## انتقال گام‌به‌گام به فروشگاه واقعی

1. پوشه‌های `components/` و `lib/` مرتبط را منتقل کنید.
2. CSS فایل `app/globals.css` را وارد CSS سراسری پروژه کنید یا selectorها را به CSS Module خودتان منتقل کنید.
3. اطمینان دهید والد ویجت Client Component است؛ `TopPromoBanner` خودش `"use client"` دارد.
4. `promoProducts` را با داده‌ی CMS، REST، GraphQL یا Server Component والد جایگزین کنید و آن را از طریق prop `products` ارسال کنید.
5. `href` را از هش دمو به route واقعی فروشگاه تغییر دهید.
6. در محیط production از `<TopPromoBanner showControls={false} />` استفاده کنید. کنترل‌پنل فقط برای preview و QA ساخته شده است.
7. با عکس‌های واقعی خودتان WebGL/CORS را تست کنید؛ اگر texture خارجی لود نشد، ابتدا فایل را در `public/` قرار دهید یا CORS CDN را اصلاح کنید.
8. با موبایل، Safari و `prefers-reduced-motion` تست نهایی بگیرید.

---

## کنترل‌پنل دمو

در پایین بنر کنترل‌پنل زنده وجود دارد و بدون تغییر کد موارد زیر را تنظیم می‌کند:

- ارتفاع بنر: جمع‌وجور، متعادل، نمایشی
- تعداد محصول: ۲، ۳ یا ۴
- سرعت لوپ: آرام، نرمال، سریع
- پالت گرادینت: خودکار، کهربایی، الکتریک، اقیانوسی، نیمه‌شب یا سفارشی
- پراکندگی تمام‌عرض: پریسم، جرقه، روبان، مدار یا کاغذی
- شدت افکت: نرم یا پررنگ
- رنگ شروع، میانه و پایان گرادینت
- زاویه‌ی گرادینت و نقطه‌ی کانونی نور

تغییر تعداد محصول یا سرعت، timeline را از ابتدا شروع می‌کند تا بین فازهای ورود و خروج پرش دیده نشود.

---

## قرارداد انیمیشن

این قرارداد را هنگام تغییر صحنه حفظ کنید:

1. `INTRO_DURATION_MS` در `lib/promo-timeline.ts` زمان ورود مجموعه است.
2. هر کارت در `PromoScene` با `centeredIndex` فاصله‌ی افقی می‌گیرد؛ برای چهار محصول scale کوچک‌تر و spread بزرگ‌تر است تا هم‌پوشانی رخ ندهد.
3. هنگام خروج کارت‌ها فقط transform می‌گیرند؛ اطلاعات قیمت در DOM به انیمیشن Canvas وابسته نیست.
4. `getPromoTimelineState` باید تنها منبع تصمیم‌گیری برای index محصول فعال باشد تا Canvas و متن هم‌زمان بمانند.
5. `BannerAtmosphere` نباید روی متن یا CTA قرار بگیرد؛ همیشه پشت محتوا و روی گرادینت است.

---

## پرامپت کامل برای AI coding agent

اگر می‌خواهید همین ویجت را در پروژه‌ای دیگر بازسازی کنید، این متن را همراه با داده و ساختار پروژه به AI بدهید:

```text
یک ویجت مستقل React/Next.js برای هدر فروشگاه بساز، نه یک صفحه‌ی کامل.

شرایط معماری:
- WebGL با three + @react-three/fiber + @react-three/drei استفاده شود.
- TopPromoBanner باید یک Client Component باشد و props زیر را بگیرد:
  products?: PromoProduct[]
  showControls?: boolean
- عکس محصول نباید transparent باشد. JPG/WebP/PNG عادی را روی یک کارت فیزیکی rounded با ضخامت، نور، سایه و پرسپکتیو WebGL نمایش بده. عکس را به‌عنوان texture روی کارت قرار بده؛ به برش PNG یا alpha نیاز نباشد.
- در راست بنر صحنه‌ی WebGL و در چپ متن RTL قرار گیرد. موقعیت راست/چپ باید با CSS physical left/right پیاده‌سازی شود، نه فقط logical inline-start/end، تا در RTL موبایل بهم نریزد.

سناریوی انیمیشن:
1) 2 تا 4 کارت محصول از جهات مختلف وارد شوند.
2) در intro، کارت‌ها با فاصله‌ی کافی روی یک arc افقی بچینند؛ در حالت 4 محصول نباید overlap قابل‌توجه داشته باشند.
3) کارت‌ها پراکنده و خارج شوند.
4) سپس هر محصول جداگانه وارد شود و نام، قیمت اصلی خط‌خورده، badge تخفیف و قیمت نهایی در DOM نمایش داده شود.
5) یک timeline مشترک برای Canvas و متن داشته باش. زمان intro و زمان هر محصول در یک helper خالص تعریف شوند.

بک‌گراند:
- یک گرادینت سه‌رنگ قابل تنظیم بساز: start, middle, end, angle, focal point.
- یک لایه‌ی پراکندگی CSS تمام‌عرض پشت محتوا بساز که حالت‌های prism, spark, ribbons, orbit و confetti داشته باشد.
- رنگ‌ها باید sharp اما خوانا باشند. لایه‌ی پراکندگی نباید روی متن و CTA بیاید.

Responsive و دسترس‌پذیری:
- موبایل اولویت دارد؛ در کوچک‌ترین عرض‌ها متن چپ و عکس راست باقی بمانند و قیمت overflow نکند.
- `prefers-reduced-motion` باید لوپ را متوقف کند و یک محصول پایدار نمایش دهد.
- کل بنر لینک قابل کلیک باشد و کنترل‌ها button با aria-pressed باشند.

Demo controls:
- در حالت showControls=true یک پنل زیر بنر بساز.
- پنل باید banner size, product count, speed, gradient preset, scatter mode, effect intensity, سه رنگ گرادینت، angle و focal point را زنده تغییر دهد.
- در حالت production showControls=false، پنل اصلاً render نشود.

قبل از تحویل، lint، typecheck و production build را اجرا کن.
```
