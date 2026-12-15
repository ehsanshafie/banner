/** A compact multi-product opener followed by one premium product moment per item. */
export const INTRO_DURATION_MS = 3400;
export const PRODUCT_DURATION_MS = 4100;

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

export function getPromoLoopDuration(productCount: number, animationSpeed = 1) {
  const safeCount = Math.max(1, productCount);
  return (INTRO_DURATION_MS + safeCount * PRODUCT_DURATION_MS) / Math.max(0.1, animationSpeed);
}

export function getPromoTimelineState(
  startedAt: number,
  productCount: number,
  animationSpeed = 1,
  now = Date.now(),
): PromoTimelineState {
  if (!startedAt) {
    return { mode: "intro", index: 0, elapsed: 0 };
  }

  const safeCount = Math.max(1, productCount);
  const virtualElapsed = (now - startedAt) * Math.max(0.1, animationSpeed);
  const loopDuration = INTRO_DURATION_MS + safeCount * PRODUCT_DURATION_MS;
  const loopElapsed = ((virtualElapsed % loopDuration) + loopDuration) % loopDuration;

  if (loopElapsed < INTRO_DURATION_MS) {
    return { mode: "intro", index: 0, elapsed: loopElapsed };
  }

  const productElapsed = loopElapsed - INTRO_DURATION_MS;
  const index = Math.min(safeCount - 1, Math.floor(productElapsed / PRODUCT_DURATION_MS));

  return {
    mode: "product",
    index,
    elapsed: productElapsed - index * PRODUCT_DURATION_MS,
  };
}
