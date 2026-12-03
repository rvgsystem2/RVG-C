// Full revolutions repeat a whole set of projects, so the last position is
// always the final logical item and Previous/Next never end mid-catalog.
export function ribbonLayout(count) {
  if (!Number.isInteger(count) || count < 1 || count > 18) throw new RangeError('Expected 1–18 work items.');
  const total = Math.ceil(12 / count) * count;
  const radius = Math.min(560, total * 252 / (2 * Math.PI));
  return { total, radius, tileWidth: 2 * Math.PI * radius / total, step: 360 / total, travel: total - 1 };
}
