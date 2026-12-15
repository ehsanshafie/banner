"use client";

import Image from "next/image";
import dynamic from "next/dynamic";
import { useCallback, useEffect, useState, type CSSProperties } from "react";
import { promoProducts } from "@/lib/promo-products";

const PromoScene = dynamic(
  () => import("./PromoScene").then((module) => module.PromoScene),
  {
    ssr: false,
    loading: () => <div className="scene-loading" aria-hidden="true" />,
  },
);

const CYCLE_DURATION = 5400;
const EXIT_DURATION = 820;
const priceFormatter = new Intl.NumberFormat("fa-IR");

function formatPrice(price: number) {
  return priceFormatter.format(price);
}

export function TopPromoBanner() {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [previousIndex, setPreviousIndex] = useState<number | null>(null);
  const [transitionStartedAt, setTransitionStartedAt] = useState(() => Date.now());
  const [reducedMotion, setReducedMotion] = useState(false);

  const current = promoProducts[currentIndex];
  const outgoing = previousIndex === null ? undefined : promoProducts[previousIndex];

  const showProduct = useCallback(
    (nextIndex: number) => {
      if (nextIndex === currentIndex) return;

      setPreviousIndex(currentIndex);
      setCurrentIndex(nextIndex);
      setTransitionStartedAt(Date.now());
    },
    [currentIndex],
  );

  useEffect(() => {
    const mediaQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
    const updatePreference = () => setReducedMotion(mediaQuery.matches);

    updatePreference();
    mediaQuery.addEventListener("change", updatePreference);
    return () => mediaQuery.removeEventListener("change", updatePreference);
  }, []);

  useEffect(() => {
    if (previousIndex === null) return;

    const timeout = window.setTimeout(() => setPreviousIndex(null), EXIT_DURATION);
    return () => window.clearTimeout(timeout);
  }, [previousIndex, transitionStartedAt]);

  useEffect(() => {
    if (reducedMotion) return;

    const interval = window.setInterval(() => {
      showProduct((currentIndex + 1) % promoProducts.length);
    }, CYCLE_DURATION);

    return () => window.clearInterval(interval);
  }, [currentIndex, reducedMotion, showProduct]);

  const colorVariables = {
    "--promo-primary": current.colors.primary,
    "--promo-secondary": current.colors.secondary,
    "--promo-glow": current.colors.glow,
  } as CSSProperties;

  return (
    <section className="promo-banner" style={colorVariables} aria-label="پیشنهاد ویژه سه‌بعدی">
      <a className="promo-link" href={current.href} aria-label={`مشاهده ${current.title}`}>
        <div className="promo-background" aria-hidden="true" />
        <div className="promo-stage" aria-hidden="true">
          <PromoScene
            current={current}
            outgoing={outgoing}
            transitionStartedAt={transitionStartedAt}
            reducedMotion={reducedMotion}
          />
        </div>

        <div className="promo-content" aria-live="polite">
          <div className="promo-eyebrow">
            <span className="pulse-dot" />
            <span>پیشنهاد سه‌بعدی امروز</span>
            <span className="eyebrow-divider" />
            <span className="offer-timer">فقط تا پایان امروز</span>
          </div>

          <div className="promo-details" key={current.id}>
            <span className="product-thumb">
              <Image src={current.image} alt={`تصویر ${current.title}`} width={44} height={44} sizes="44px" priority />
            </span>
            <span className="product-copy">
              <strong>{current.title}</strong>
              <small>{current.category}</small>
            </span>
            <span className="price-block">
              <span className="price-topline">
                <del>{formatPrice(current.price)}</del>
                <b>{current.discount}٪</b>
              </span>
              <span className="sale-price">
                {formatPrice(current.salePrice)}
                <small>تومان</small>
              </span>
            </span>
          </div>
        </div>

        <span className="promo-cta" aria-hidden="true">
          <span>مشاهده</span>
          <svg viewBox="0 0 20 20" fill="none">
            <path d="M4 10h11M11 5l5 5-5 5" stroke="currentColor" strokeWidth="1.7" strokeLinecap="round" strokeLinejoin="round" />
          </svg>
        </span>
      </a>

      <div className="promo-pagination" role="tablist" aria-label="انتخاب پیشنهاد">
        {promoProducts.map((product, index) => (
          <button
            className={index === currentIndex ? "is-active" : undefined}
            key={product.id}
            type="button"
            role="tab"
            aria-selected={index === currentIndex}
            aria-label={`نمایش ${product.title}`}
            onClick={() => showProduct(index)}
          />
        ))}
      </div>
    </section>
  );
}
