"use client";

import { useEffect, useMemo, useState, type CSSProperties } from "react";
import { PromoScene } from "@/components/PromoScene";
import { promoProducts } from "@/lib/promo-products";
import { getPromoTimelineState, PROMO_LOOP_DURATION_MS, type PromoTimelineState } from "@/lib/promo-timeline";

const priceFormatter = new Intl.NumberFormat("fa-IR");

function formatPrice(price: number) {
  return priceFormatter.format(price);
}

function sameTimelineState(current: PromoTimelineState, next: PromoTimelineState) {
  return current.mode === next.mode && current.index === next.index;
}

export function TopPromoBanner() {
  const [reducedMotion, setReducedMotion] = useState(false);
  const [isMounted, setIsMounted] = useState(false);
  const [timelineStartedAt, setTimelineStartedAt] = useState(0);
  const [timeline, setTimeline] = useState<PromoTimelineState>({ mode: "intro", index: 0, elapsed: 0 });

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
      const next = getPromoTimelineState(timelineStartedAt);
      setTimeline((current) => (sameTimelineState(current, next) ? current : next));
    };

    const interval = window.setInterval(updateTimeline, 120);
    return () => window.clearInterval(interval);
  }, [reducedMotion, timelineStartedAt]);

  const isOpening = timeline.mode === "intro";
  const product = promoProducts[timeline.index] ?? promoProducts[0];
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

  return (
    <section
      className={`promo-banner promo-banner--${isOpening ? "opening" : product.season}`}
      style={colorVariables}
      aria-label="پیشنهادهای فصلی سه‌بعدی"
    >
      <a className="promo-link" href={destination} aria-label={ariaLabel}>
        <div className="promo-background" aria-hidden="true" />
        <div className="promo-stage" aria-hidden="true">
          {isMounted ? (
            <PromoScene
              products={promoProducts}
              timelineStartedAt={timelineStartedAt}
              activeIndex={timeline.index}
              mode={timeline.mode}
              reducedMotion={reducedMotion}
            />
          ) : (
            <div className="scene-loading" />
          )}
        </div>

        <div className="promo-copy" aria-live="polite">
          {isOpening ? (
            <div className="promo-opening" key="opening">
              <span className="season-kicker">SEASONAL EDITION · 04</span>
              <strong>چهار فصل، چهار انتخاب تازه</strong>
              <span>ابتدا همه را ببین؛ بعد هر محصول را جدا کشف کن.</span>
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
        {promoProducts.map((seasonProduct, index) => (
          <span className={timeline.mode === "product" && index === timeline.index ? "is-active" : undefined} key={seasonProduct.id}>
            {seasonProduct.seasonLabel}
          </span>
        ))}
      </div>
      <span className="sr-only">چرخه‌ی نمایشی هر {Math.round(PROMO_LOOP_DURATION_MS / 1000)} ثانیه تکرار می‌شود.</span>
    </section>
  );
}
