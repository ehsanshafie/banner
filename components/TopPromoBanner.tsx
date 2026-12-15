"use client";

import { useCallback, useEffect, useMemo, useState, type CSSProperties } from "react";
import { BannerAtmosphere, type AtmosphereMode, type EffectIntensity } from "@/components/BannerAtmosphere";
import { PromoScene } from "@/components/PromoScene";
import { promoProducts, type PromoProduct, type Season } from "@/lib/promo-products";
import { getPromoLoopDuration, getPromoTimelineState, type PromoTimelineState } from "@/lib/promo-timeline";

type BannerSize = "compact" | "balanced" | "showcase";
type ProductLimit = "2" | "3" | "4";
type MotionSpeed = "slow" | "normal" | "fast";
type GradientPreset = "seasonal" | "ember" | "electric" | "ocean" | "midnight" | "custom";

type GradientConfig = {
  start: string;
  middle: string;
  end: string;
  angle: number;
  focus: number;
};

type SettingChoice = {
  value: string;
  label: string;
};

type SettingGroupProps = {
  title: string;
  value: string;
  choices: SettingChoice[];
  onChange: (value: string) => void;
};

const priceFormatter = new Intl.NumberFormat("fa-IR");

const SIZE_CHOICES: SettingChoice[] = [
  { value: "compact", label: "جمع‌وجور" },
  { value: "balanced", label: "متعادل" },
  { value: "showcase", label: "نمایشی" },
];

const PRODUCT_CHOICES: SettingChoice[] = [
  { value: "2", label: "۲ محصول" },
  { value: "3", label: "۳ محصول" },
  { value: "4", label: "۴ محصول" },
];

const SPEED_CHOICES: SettingChoice[] = [
  { value: "slow", label: "آرام" },
  { value: "normal", label: "نرمال" },
  { value: "fast", label: "سریع" },
];

const GRADIENT_CHOICES: SettingChoice[] = [
  { value: "seasonal", label: "خودکار" },
  { value: "ember", label: "کهربایی" },
  { value: "electric", label: "الکتریک" },
  { value: "ocean", label: "اقیانوسی" },
  { value: "midnight", label: "نیمه‌شب" },
  { value: "custom", label: "سفارشی" },
];

const SCATTER_CHOICES: SettingChoice[] = [
  { value: "prism", label: "پریسم" },
  { value: "spark", label: "جرقه" },
  { value: "ribbons", label: "روبان" },
  { value: "orbit", label: "مدار" },
  { value: "confetti", label: "کاغذی" },
];

const EFFECT_CHOICES: SettingChoice[] = [
  { value: "soft", label: "نرم" },
  { value: "vivid", label: "پررنگ" },
];

const SPEED_MULTIPLIER: Record<MotionSpeed, number> = {
  slow: 0.74,
  normal: 1,
  fast: 1.32,
};

const OPENING_GRADIENT: GradientConfig = {
  start: "#160f0b",
  middle: "#5e2a17",
  end: "#0b1118",
  angle: 78,
  focus: 82,
};

const SEASON_GRADIENTS: Record<Season, GradientConfig> = {
  spring: { start: "#09251e", middle: "#1a5e43", end: "#102a24", angle: 76, focus: 83 },
  summer: { start: "#32170c", middle: "#a94c16", end: "#2a160d", angle: 76, focus: 83 },
  autumn: { start: "#2e120b", middle: "#8b3317", end: "#25100c", angle: 76, focus: 83 },
  winter: { start: "#061827", middle: "#0b4c71", end: "#07121d", angle: 76, focus: 83 },
};

const GRADIENT_PRESET_VALUES: Record<Exclude<GradientPreset, "seasonal" | "custom">, GradientConfig> = {
  ember: { start: "#190907", middle: "#c44717", end: "#4a140a", angle: 68, focus: 81 },
  electric: { start: "#090523", middle: "#3a1daf", end: "#007fbd", angle: 116, focus: 76 },
  ocean: { start: "#031c2d", middle: "#006f86", end: "#1eb3a6", angle: 78, focus: 84 },
  midnight: { start: "#04050b", middle: "#14203d", end: "#280c3b", angle: 118, focus: 80 },
};

function formatPrice(price: number) {
  return priceFormatter.format(price);
}

function sameTimelineState(current: PromoTimelineState, next: PromoTimelineState) {
  return current.mode === next.mode && current.index === next.index;
}

function SettingGroup({ title, value, choices, onChange }: SettingGroupProps) {
  return (
    <div className="studio-setting">
      <span className="studio-setting__title">{title}</span>
      <div className="studio-setting__choices" role="group" aria-label={title}>
        {choices.map((choice) => (
          <button
            className={choice.value === value ? "is-selected" : undefined}
            type="button"
            key={choice.value}
            aria-pressed={choice.value === value}
            onClick={() => onChange(choice.value)}
          >
            {choice.label}
          </button>
        ))}
      </div>
    </div>
  );
}

type GradientLabProps = {
  value: GradientConfig;
  onColorChange: (key: "start" | "middle" | "end", value: string) => void;
  onNumberChange: (key: "angle" | "focus", value: number) => void;
};

function GradientLab({ value, onColorChange, onNumberChange }: GradientLabProps) {
  const colors: Array<{ key: "start" | "middle" | "end"; label: string }> = [
    { key: "start", label: "شروع" },
    { key: "middle", label: "میانه" },
    { key: "end", label: "پایان" },
  ];

  return (
    <div className="gradient-lab">
      <div className="gradient-lab__header">
        <span>GRADIENT LAB</span>
        <strong>ویرایش کامل رنگ و زاویه</strong>
      </div>
      <div className="gradient-lab__controls">
        <div className="gradient-colors">
          {colors.map((color) => (
            <label className="gradient-color" key={color.key}>
              <span>{color.label}</span>
              <input
                type="color"
                value={value[color.key]}
                aria-label={`رنگ ${color.label} گرادینت`}
                onChange={(event) => onColorChange(color.key, event.target.value)}
              />
              <output>{value[color.key]}</output>
            </label>
          ))}
        </div>
        <label className="gradient-range">
          <span>زاویه <output>{value.angle}°</output></span>
          <input
            type="range"
            min="0"
            max="360"
            value={value.angle}
            onChange={(event) => onNumberChange("angle", Number(event.target.value))}
          />
        </label>
        <label className="gradient-range">
          <span>کانون نور <output>{value.focus}%</output></span>
          <input
            type="range"
            min="0"
            max="100"
            value={value.focus}
            onChange={(event) => onNumberChange("focus", Number(event.target.value))}
          />
        </label>
      </div>
    </div>
  );
}

export type TopPromoBannerProps = {
  /** Replace the demo catalogue with product data from the host storefront/CMS. */
  products?: PromoProduct[];
  /** Keep the visual studio in the demo, disable it in a production storefront. */
  showControls?: boolean;
};

export function TopPromoBanner({ products: productItems = promoProducts, showControls = true }: TopPromoBannerProps) {
  const availableProducts = productItems.length ? productItems : promoProducts;
  const [reducedMotion, setReducedMotion] = useState(false);
  const [isMounted, setIsMounted] = useState(false);
  const [timelineStartedAt, setTimelineStartedAt] = useState(0);
  const [timeline, setTimeline] = useState<PromoTimelineState>({ mode: "intro", index: 0, elapsed: 0 });
  const [bannerSize, setBannerSize] = useState<BannerSize>("balanced");
  const [productLimit, setProductLimit] = useState<ProductLimit>("4");
  const [motionSpeed, setMotionSpeed] = useState<MotionSpeed>("normal");
  const [gradientPreset, setGradientPreset] = useState<GradientPreset>("seasonal");
  const [gradientConfig, setGradientConfig] = useState<GradientConfig>(GRADIENT_PRESET_VALUES.ember);
  const [scatterMode, setScatterMode] = useState<AtmosphereMode>("prism");
  const [effectIntensity, setEffectIntensity] = useState<EffectIntensity>("vivid");

  const productChoices = useMemo(() => PRODUCT_CHOICES.filter((choice) => Number(choice.value) <= availableProducts.length), [availableProducts.length]);
  const activeProducts = useMemo(() => availableProducts.slice(0, Math.min(Number(productLimit), availableProducts.length)), [availableProducts, productLimit]);
  const animationSpeed = SPEED_MULTIPLIER[motionSpeed];

  const restartTimeline = useCallback(() => {
    setTimelineStartedAt(Date.now());
    setTimeline({ mode: "intro", index: 0, elapsed: 0 });
  }, []);

  useEffect(() => {
    const mediaQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
    const updatePreference = () => setReducedMotion(mediaQuery.matches);

    updatePreference();
    mediaQuery.addEventListener("change", updatePreference);
    return () => mediaQuery.removeEventListener("change", updatePreference);
  }, []);

  useEffect(() => {
    const frame = window.requestAnimationFrame(() => {
      setTimelineStartedAt(Date.now());
      setIsMounted(true);
    });
    return () => window.cancelAnimationFrame(frame);
  }, []);

  useEffect(() => {
    if (!timelineStartedAt) return;

    if (reducedMotion) {
      const frame = window.requestAnimationFrame(() => {
        setTimeline({ mode: "product", index: 0, elapsed: 0 });
      });
      return () => window.cancelAnimationFrame(frame);
    }

    const updateTimeline = () => {
      const next = getPromoTimelineState(timelineStartedAt, activeProducts.length, animationSpeed);
      setTimeline((current) => (sameTimelineState(current, next) ? current : next));
    };

    const interval = window.setInterval(updateTimeline, 100);
    return () => window.clearInterval(interval);
  }, [activeProducts.length, animationSpeed, reducedMotion, timelineStartedAt]);

  const isOpening = timeline.mode === "intro";
  const product = activeProducts[timeline.index] ?? activeProducts[0];
  const loopSeconds = Math.round(getPromoLoopDuration(activeProducts.length, animationSpeed) / 1000);
  const resolvedGradient = gradientPreset === "seasonal" ? (isOpening ? OPENING_GRADIENT : SEASON_GRADIENTS[product.season]) : gradientConfig;
  const colorVariables = useMemo(
    () =>
      ({
        "--promo-primary": isOpening ? "#ffd59d" : product.colors.primary,
        "--promo-secondary": isOpening ? "#ff7e47" : product.colors.secondary,
        "--promo-surface": isOpening ? "#2f241d" : product.colors.surface,
        "--promo-glow": isOpening ? "rgba(255, 112, 56, 0.52)" : product.colors.glow,
        "--gradient-start": resolvedGradient.start,
        "--gradient-middle": resolvedGradient.middle,
        "--gradient-end": resolvedGradient.end,
        "--gradient-angle": `${resolvedGradient.angle}deg`,
        "--gradient-focus": `${resolvedGradient.focus}%`,
      }) as CSSProperties,
    [isOpening, product, resolvedGradient],
  );

  const destination = isOpening ? "#featured-products" : product.href;
  const ariaLabel = isOpening ? "مشاهده محصولات ویژه" : `مشاهده ${product.title}`;
  const openingTitle = "انتخاب‌های تازه، با عمق واقعی";

  const updateGradientColor = (key: "start" | "middle" | "end", value: string) => {
    setGradientPreset("custom");
    setGradientConfig((current) => ({ ...current, [key]: value }));
  };

  const updateGradientNumber = (key: "angle" | "focus", value: number) => {
    setGradientPreset("custom");
    setGradientConfig((current) => ({ ...current, [key]: value }));
  };

  const selectGradientPreset = (value: string) => {
    const preset = value as GradientPreset;
    setGradientPreset(preset);
    if (preset !== "seasonal" && preset !== "custom") {
      setGradientConfig(GRADIENT_PRESET_VALUES[preset]);
    }
  };

  const resetStudio = () => {
    setBannerSize("balanced");
    setProductLimit("4");
    setMotionSpeed("normal");
    setGradientPreset("seasonal");
    setGradientConfig(GRADIENT_PRESET_VALUES.ember);
    setScatterMode("prism");
    setEffectIntensity("vivid");
    restartTimeline();
  };

  return (
    <>
      <section
        className={`promo-banner promo-banner--size-${bannerSize} promo-banner--effects-${effectIntensity}`}
        style={colorVariables}
        aria-label="بنر تبلیغاتی سه‌بعدی محصولات ویژه"
      >
        <a className="promo-link" href={destination} aria-label={ariaLabel}>
          <div className="promo-background" aria-hidden="true" />
          <BannerAtmosphere mode={scatterMode} intensity={effectIntensity} />
          <div className="promo-stage" aria-hidden="true">
            {isMounted ? (
              <PromoScene
                products={activeProducts}
                timelineStartedAt={timelineStartedAt}
                activeIndex={timeline.index}
                mode={timeline.mode}
                animationSpeed={animationSpeed}
                effectIntensity={effectIntensity}
                reducedMotion={reducedMotion}
              />
            ) : (
              <div className="scene-loading" />
            )}
          </div>

          <div className="promo-copy" aria-live="polite">
            {isOpening ? (
              <div className="promo-opening" key={`opening-${activeProducts.length}`}>
                <strong>{openingTitle}</strong>
                <span>{priceFormatter.format(activeProducts.length)} محصول وارد می‌شوند؛ سپس هر کدام جدا نمایش داده می‌شود.</span>
              </div>
            ) : (
              <div className="promo-product-copy" key={product.id}>
                <div className="product-row">
                  <span className="product-title">
                    <strong>{product.title}</strong>
                    <small>{product.category}</small>
                  </span>
                  <span className="price-block">
                    <span className="price-topline">
                      <del>{formatPrice(product.price)}</del>
                      <b>{product.discount}٪</b>
                    </span>
                    <span className="sale-price">
                      {formatPrice(product.salePrice)}
                      <small>تومان</small>
                    </span>
                  </span>
                </div>
              </div>
            )}
          </div>

          <span className="promo-cta" aria-hidden="true">
            <span>{isOpening ? "مشاهده مجموعه" : "مشاهده محصول"}</span>
            <svg viewBox="0 0 20 20" fill="none">
              <path d="M4 10h11M11 5l5 5-5 5" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
          </span>
        </a>
      </section>

      {showControls ? (
        <aside className="promo-studio-controls" aria-label="تنظیمات کامل پیش‌نمایش بنر">
        <div className="studio-controls__intro">
          <span className="studio-controls__eyebrow">WIDGET STUDIO</span>
          <strong>تنظیمات زنده‌ی ویجت</strong>
          <small>هر تغییر بلافاصله در صحنه اعمال می‌شود؛ تعداد محصول و سرعت، لوپ را تمیز از ابتدا اجرا می‌کنند.</small>
        </div>

        <div className="studio-controls__grid">
          <SettingGroup title="ارتفاع بنر" value={bannerSize} choices={SIZE_CHOICES} onChange={(value) => setBannerSize(value as BannerSize)} />
          <SettingGroup
            title="تعداد محصول"
            value={String(activeProducts.length)}
            choices={productChoices}
            onChange={(value) => {
              setProductLimit(value as ProductLimit);
              restartTimeline();
            }}
          />
          <SettingGroup
            title="سرعت موشن"
            value={motionSpeed}
            choices={SPEED_CHOICES}
            onChange={(value) => {
              setMotionSpeed(value as MotionSpeed);
              restartTimeline();
            }}
          />
          <SettingGroup title="پالت گرادینت" value={gradientPreset} choices={GRADIENT_CHOICES} onChange={selectGradientPreset} />
          <SettingGroup title="پراکندگی سراسر بنر" value={scatterMode} choices={SCATTER_CHOICES} onChange={(value) => setScatterMode(value as AtmosphereMode)} />
          <SettingGroup title="شدت افکت" value={effectIntensity} choices={EFFECT_CHOICES} onChange={(value) => setEffectIntensity(value as EffectIntensity)} />
        </div>

        <GradientLab value={gradientConfig} onColorChange={updateGradientColor} onNumberChange={updateGradientNumber} />

        <div className="studio-controls__footer">
          <span>{activeProducts.length} محصول · چرخه {loopSeconds} ثانیه‌ای · عکس‌های JPG / WebP / PNG همگی قابل استفاده‌اند.</span>
          <button type="button" onClick={resetStudio}>
            بازنشانی
          </button>
        </div>
        </aside>
      ) : null}
    </>
  );
}
