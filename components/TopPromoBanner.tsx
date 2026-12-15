"use client";

import { useCallback, useEffect, useMemo, useState, type CSSProperties } from "react";
import { PromoScene } from "@/components/PromoScene";
import { promoProducts } from "@/lib/promo-products";
import { getPromoLoopDuration, getPromoTimelineState, type PromoTimelineState } from "@/lib/promo-timeline";

type BannerSize = "compact" | "balanced" | "showcase";
type ProductLimit = "2" | "3" | "4";
type MotionSpeed = "slow" | "normal" | "fast";
type BackgroundMode = "seasonal" | "studio" | "midnight";
type EffectIntensity = "soft" | "vivid";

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

const BACKGROUND_CHOICES: SettingChoice[] = [
  { value: "seasonal", label: "فصلی" },
  { value: "studio", label: "استودیویی" },
  { value: "midnight", label: "شب" },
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

export function TopPromoBanner() {
  const [reducedMotion, setReducedMotion] = useState(false);
  const [isMounted, setIsMounted] = useState(false);
  const [timelineStartedAt, setTimelineStartedAt] = useState(0);
  const [timeline, setTimeline] = useState<PromoTimelineState>({ mode: "intro", index: 0, elapsed: 0 });
  const [bannerSize, setBannerSize] = useState<BannerSize>("balanced");
  const [productLimit, setProductLimit] = useState<ProductLimit>("4");
  const [motionSpeed, setMotionSpeed] = useState<MotionSpeed>("normal");
  const [backgroundMode, setBackgroundMode] = useState<BackgroundMode>("seasonal");
  const [effectIntensity, setEffectIntensity] = useState<EffectIntensity>("vivid");

  const activeProducts = useMemo(() => promoProducts.slice(0, Number(productLimit)), [productLimit]);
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
  const colorVariables = useMemo(
    () =>
      ({
        "--promo-primary": isOpening ? "#efe5d5" : product.colors.primary,
        "--promo-secondary": isOpening ? "#d69d72" : product.colors.secondary,
        "--promo-surface": isOpening ? "#2f241d" : product.colors.surface,
        "--promo-glow": isOpening ? "rgba(236, 173, 107, 0.4)" : product.colors.glow,
      }) as CSSProperties,
    [isOpening, product],
  );

  const destination = isOpening ? "#seasonal-edit" : product.href;
  const ariaLabel = isOpening ? "مشاهده مجموعه چهار فصل" : `مشاهده ${product.title}`;
  const stageLabel = isOpening ? `ورود گروهی ${activeProducts.length} محصول` : `${product.seasonLabel} · ${product.title}`;
  const openingTitle = activeProducts.length === 4 ? "چهار فصل، چهار انتخاب تازه" : `${priceFormatter.format(activeProducts.length)} محصول، یک ورود سینمایی`;

  return (
    <>
      <section
        className={`promo-banner promo-banner--${isOpening ? "opening" : product.season} promo-banner--size-${bannerSize} promo-banner--background-${backgroundMode} promo-banner--effects-${effectIntensity}`}
        style={colorVariables}
        aria-label="پیشنهادهای فصلی سه‌بعدی"
      >
        <a className="promo-link" href={destination} aria-label={ariaLabel}>
          <div className="promo-background" aria-hidden="true" />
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
                <span className="season-kicker">SEASONAL EDITION · 0{activeProducts.length}</span>
                <strong>{openingTitle}</strong>
                <span>تصویرها را در حرکت ببین؛ بعد هر محصول را جدا کشف کن.</span>
              </div>
            ) : (
              <div className="promo-product-copy" key={product.id}>
                <div className="season-meta">
                  <span className="season-marker" />
                  <span>{product.seasonLabel}</span>
                  <i />
                  <span>{product.seasonDetail}</span>
                </div>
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
            <span>{isOpening ? "شروع سفر" : "مشاهده محصول"}</span>
            <svg viewBox="0 0 20 20" fill="none">
              <path d="M4 10h11M11 5l5 5-5 5" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" />
            </svg>
          </span>
        </a>

        <div className="season-rail" aria-hidden="true">
          {activeProducts.map((seasonProduct, index) => (
            <span className={timeline.mode === "product" && index === timeline.index ? "is-active" : undefined} key={seasonProduct.id}>
              {seasonProduct.seasonLabel}
            </span>
          ))}
        </div>
        <span className="promo-stage-status" aria-hidden="true">
          {stageLabel}
        </span>
      </section>

      <aside className="promo-studio-controls" aria-label="تنظیمات کامل پیش‌نمایش بنر">
        <div className="studio-controls__intro">
          <span className="studio-controls__eyebrow">BANNER STUDIO</span>
          <strong>تنظیمات زنده‌ی بنر</strong>
          <small>هر تغییر، لوپ سه‌بعدی را از ابتدا و با تنظیم جدید اجرا می‌کند.</small>
        </div>

        <div className="studio-controls__grid">
          <SettingGroup
            title="ارتفاع بنر"
            value={bannerSize}
            choices={SIZE_CHOICES}
            onChange={(value) => setBannerSize(value as BannerSize)}
          />
          <SettingGroup
            title="تعداد محصول"
            value={productLimit}
            choices={PRODUCT_CHOICES}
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
          <SettingGroup
            title="پس‌زمینه"
            value={backgroundMode}
            choices={BACKGROUND_CHOICES}
            onChange={(value) => setBackgroundMode(value as BackgroundMode)}
          />
          <SettingGroup
            title="شدت افکت"
            value={effectIntensity}
            choices={EFFECT_CHOICES}
            onChange={(value) => setEffectIntensity(value as EffectIntensity)}
          />
        </div>

        <div className="studio-controls__footer">
          <span>{activeProducts.length} محصول · چرخه {loopSeconds} ثانیه‌ای · {stageLabel}</span>
          <button
            type="button"
            onClick={() => {
              setBannerSize("balanced");
              setProductLimit("4");
              setMotionSpeed("normal");
              setBackgroundMode("seasonal");
              setEffectIntensity("vivid");
              restartTimeline();
            }}
          >
            بازنشانی
          </button>
        </div>
      </aside>
    </>
  );
}
