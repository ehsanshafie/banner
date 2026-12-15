import { promoProducts } from "@/lib/promo-products";

/** A compact four-product opener followed by one premium product moment per item. */
export const INTRO_DURATION_MS = 3400;
export const PRODUCT_DURATION_MS = 4100;
export const PROMO_LOOP_DURATION_MS = INTRO_DURATION_MS + promoProducts.length * PRODUCT_DURATION_MS;

export type PromoTimelineState =
  | {
      mode: "intro";
      index: 0;
      elapsed: number;
    }
  | {
      mode: "product";
      index: number;
      elapsed: number;
    };

export function getPromoTimelineState(startedAt: number, now = Date.now()): PromoTimelineState {
  if (!startedAt) {
    return { mode: "intro", index: 0, elapsed: 0 };
  }

  const loopElapsed = ((now - startedAt) % PROMO_LOOP_DURATION_MS + PROMO_LOOP_DURATION_MS) % PROMO_LOOP_DURATION_MS;

  if (loopElapsed < INTRO_DURATION_MS) {
    return { mode: "intro", index: 0, elapsed: loopElapsed };
  }

  const productElapsed = loopElapsed - INTRO_DURATION_MS;
  const index = Math.min(promoProducts.length - 1, Math.floor(productElapsed / PRODUCT_DURATION_MS));

  return {
    mode: "product",
    index,
    elapsed: productElapsed - index * PRODUCT_DURATION_MS,
  };
}
