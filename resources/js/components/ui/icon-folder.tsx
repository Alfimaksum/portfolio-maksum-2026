import * as React from 'react';

export interface FolderIconItem {
  label?: string;
  src?: string;
  background?: string;
  node?: React.ReactNode;
}

export interface IconFolderProps {
  title?: string;
  tags?: string[];
  icons?: FolderIconItem[];
  theme?: 'dark' | 'light';
  defaultOpen?: boolean;
  spread?: number;
  showPill?: boolean;
  className?: string;
}

const THEMES = {
  dark: {
    ink: '#ffffff',
    chipBg: 'rgba(36,36,36,.7)',
    chipBorder: '#282828',
    chipInk: '#9f9f9f',
    back: 'linear-gradient(180deg,rgba(255,255,255,.035),rgba(255,255,255,.008) 60%)',
    backEdge: 'rgba(255,255,255,.07)',
    front: 'linear-gradient(160deg,rgba(255,255,255,.09),rgba(255,255,255,.015) 55%),rgba(12,12,12,.78)',
    frontEdge: ['rgba(255,255,255,.38)', 'rgba(255,255,255,.1)', 'rgba(255,255,255,0)'],
    glow: 'rgba(59,130,246,.25)',
    pillBg: 'rgba(0,0,0,.55)',
    pillBorder: 'rgba(255,255,255,.08)',
    tileRing: 'rgba(255,255,255,.14)',
    tileShadow: 'rgba(0,0,0,.55)',
    focus: '#3b82f6',
  },
  light: {
    ink: '#0f172a', // Slate 900
    chipBg: 'rgba(255, 255, 255, 0.85)',
    chipBorder: '#e2e8f0', // Slate 200
    chipInk: '#475569', // Slate 600
    back: 'linear-gradient(180deg, rgba(239, 246, 255, 0.95), rgba(219, 234, 254, 0.65) 60%)',
    backEdge: 'rgba(37, 99, 235, 0.18)',
    front: 'linear-gradient(160deg, rgba(255, 255, 255, 0.94), rgba(240, 246, 255, 0.82) 55%), rgba(255, 255, 255, 0.88)',
    frontEdge: ['rgba(255, 255, 255, 1)', 'rgba(37, 99, 235, 0.22)', 'rgba(37, 99, 235, 0.05)'],
    glow: 'rgba(37, 99, 235, 0.20)', // Brand Blue Glow
    pillBg: 'rgba(255, 255, 255, 0.94)',
    pillBorder: 'rgba(203, 213, 225, 0.85)',
    tileRing: 'rgba(37, 99, 235, 0.15)',
    tileShadow: 'rgba(37, 99, 235, 0.16)',
    focus: '#2563eb', // Brand Blue 600
  },
};

// SVG Path Generator for Front & Back Panels
const pathL = (w: number, h: number, r: number, tabH: number, tabW: number, fillet: number) =>
  `M0 ${r}A${r} ${r} 0 0 1 ${r} 0L${tabW} 0C${tabW + fillet * 0.55} 0 ${tabW + fillet * 0.45} ${tabH} ${tabW + fillet} ${tabH}L${w - r} ${tabH}A${r} ${r} 0 0 1 ${w} ${tabH + r}L${w} ${h - r}A${r} ${r} 0 0 1 ${w - r} ${h}L${r} ${h}A${r} ${r} 0 0 1 0 ${h - r}Z`;

const pathR = (w: number, h: number, r: number, tabH: number, tabW: number, fillet: number) => {
  const z = w - tabW;
  return `M0 ${tabH + r}A${r} ${r} 0 0 1 ${r} ${tabH}L${z - fillet} ${tabH}C${z - fillet * 0.45} ${tabH} ${z - fillet * 0.55} 0 ${z} 0L${w - r} 0A${r} ${r} 0 0 1 ${w} ${r}L${w} ${h - r}A${r} ${r} 0 0 1 ${w - r} ${h}L${r} ${h}A${r} ${r} 0 0 1 0 ${h - r}Z`;
};

function useShape(
  ref: React.RefObject<HTMLDivElement | null>,
  fn: (w: number, h: number) => string
): string {
  const [d, setD] = React.useState('');
  React.useEffect(() => {
    const el = ref.current;
    if (!el) return;
    const update = () => setD(fn(el.offsetWidth, el.offsetHeight));
    update();
    const ro = new ResizeObserver(update);
    ro.observe(el);
    return () => ro.disconnect();
  }, [ref, fn]);
  return d;
}

function IconTile({
  icon,
  ring,
  shadow,
}: {
  icon: FolderIconItem;
  ring: string;
  shadow: string;
}) {
  return (
    <div
      className="grid h-full w-full place-items-center overflow-hidden rounded-[inherit]"
      style={{
        background: icon.src ? undefined : icon.background ?? '#2563eb',
        boxShadow: `0 18px 40px ${shadow}, 0 0 0 1px ${ring}`,
      }}
    >
      {icon.src ? (
        <img
          src={icon.src}
          alt={icon.label || ''}
          draggable={false}
          className="h-full w-full object-cover"
        />
      ) : (
        icon.node
      )}
    </div>
  );
}

export function IconFolder({
  title = 'Keahlian',
  tags = [],
  icons = [],
  theme = 'light',
  defaultOpen = false,
  spread = 64,
  showPill = true,
  className = '',
}: IconFolderProps) {
  const t = THEMES[theme] || THEMES.light;
  const uid = React.useId().replace(/:/g, '');
  const rootRef = React.useRef<HTMLDivElement>(null);
  const frontRef = React.useRef<HTMLDivElement>(null);
  const backRef = React.useRef<HTMLDivElement>(null);

  const [entered, setEntered] = React.useState(false);
  const [isOpen, setIsOpen] = React.useState(defaultOpen);
  const [isHovered, setIsHovered] = React.useState(false);
  const [activeIconIndex, setActiveIconIndex] = React.useState<number | null>(null);
  const [reducedMotion, setReducedMotion] = React.useState(false);

  React.useEffect(() => setIsOpen(defaultOpen), [defaultOpen]);

  React.useEffect(() => {
    setReducedMotion(window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  }, []);

  React.useEffect(() => {
    const el = rootRef.current;
    if (!el) return;
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) setEntered(true);
      },
      { threshold: 0.25 }
    );
    observer.observe(el);
    return () => observer.disconnect();
  }, []);

  const frontPath = useShape(
    frontRef,
    React.useCallback((w, h) => pathL(w, h, 24, 24, Math.round(w * 0.44), 46), [])
  );

  const backPath = useShape(
    backRef,
    React.useCallback((w, h) => pathR(w, h, 24, 24, Math.round(w * 0.42), 46), [])
  );

  const count = icons.length;
  const rotStep = count > 1 ? 24 / (count - 1) : 0;
  const isElevated = isOpen || isHovered;
  const springEase = 'cubic-bezier(.2,.8,.2,1)';

  const toggle = React.useCallback(() => {
    setIsOpen((prev) => !prev);
  }, []);

  return (
    <div
      ref={rootRef}
      role="button"
      tabIndex={0}
      aria-expanded={isOpen}
      aria-label={`${title}: ${tags.join(', ')}`}
      onClick={toggle}
      onKeyDown={(e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggle();
        }
      }}
      onPointerEnter={(e) => {
        if (e.pointerType === 'mouse') setIsHovered(true);
      }}
      onPointerLeave={() => {
        setIsHovered(false);
        setActiveIconIndex(null);
      }}
      className={`icon-folder-root relative isolate h-[315px] w-full max-w-[420px] cursor-pointer select-none outline-none [-webkit-tap-highlight-color:transparent] focus-visible:rounded-3xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 ${className}`}
      style={{
        color: t.ink,
        letterSpacing: '-0.02em',
        outlineColor: t.focus,
        zIndex: isElevated ? 10 : undefined,
        opacity: entered || reducedMotion ? 1 : 0,
        transform:
          entered || reducedMotion
            ? isElevated
              ? 'translateY(-6px) scale(1.02)'
              : 'none'
            : 'translateY(32px) scale(.94)',
        transition: reducedMotion ? 'none' : `transform .7s ${springEase}, opacity .5s ease`,
      }}
    >
      {/* Ambient Glow Aura */}
      <div
        className="pointer-events-none absolute left-[8%] right-[8%] top-8 -z-10 h-[210px] rounded-full opacity-80 blur-[24px]"
        style={{ background: `radial-gradient(closest-side, ${t.glow}, transparent)` }}
      />

      {/* Back Panel */}
      <div
        ref={backRef}
        className="absolute inset-x-0 bottom-0 top-[12px] shadow-lg shadow-blue-500/5"
        style={{
          background: t.back,
          clipPath: backPath ? `path('${backPath}')` : undefined,
        }}
      >
        <svg className="pointer-events-none absolute inset-0 h-full w-full overflow-visible" aria-hidden="true">
          <path d={backPath} fill="none" stroke={t.backEdge} strokeWidth="2" />
        </svg>
      </div>

      {/* Fanned Out Icons Layer */}
      <div className="pointer-events-none absolute inset-0" aria-hidden="true">
        {icons.map((item, idx) => {
          const centerOffset = idx - (count - 1) / 2;
          const currentSpread = isElevated ? spread * 1.15 : spread;
          const arcY = centerOffset * centerOffset * 8 - (isElevated ? 4 : 0);
          const rotDeg = centerOffset * rotStep * (isElevated ? 1.2 : 1);

          return (
            <div
              key={idx}
              className="absolute left-1/2 top-[40px] -ml-[48px] h-[96px] w-[96px] rounded-[24px] [backface-visibility:hidden]"
              style={{
                zIndex: activeIconIndex === idx ? 8 : undefined,
                opacity: entered || reducedMotion ? 1 : 0,
                transform:
                  entered || reducedMotion
                    ? `translate3d(${centerOffset * currentSpread}px, ${arcY}px, 0) rotate(${rotDeg}deg)`
                    : `translate3d(${centerOffset * spread * 0.5}px, 75px, 0)`,
                transition: reducedMotion
                  ? 'none'
                  : `transform ${isElevated ? 0.55 : 0.85}s ${springEase}, opacity .45s`,
                transitionDelay: reducedMotion ? '0s' : isElevated ? `${idx * 0.04}s` : `${0.3 + idx * 0.07}s`,
              }}
            >
              <div
                className="pointer-events-auto relative h-full w-full rounded-[inherit]"
                onPointerEnter={(e) => {
                  if (e.pointerType === 'mouse') setActiveIconIndex(idx);
                }}
                onPointerLeave={() => {
                  setActiveIconIndex((prev) => (prev === idx ? null : prev));
                }}
                style={{
                  transform:
                    activeIconIndex === idx
                      ? `translateY(-28px) rotate(${-rotDeg}deg) scale(1.12)`
                      : activeIconIndex !== null
                      ? 'scale(.95)'
                      : 'none',
                  filter:
                    activeIconIndex !== null && activeIconIndex !== idx
                      ? 'saturate(.7) brightness(.85)'
                      : 'none',
                  transition: reducedMotion ? 'none' : `transform .4s ${springEase}, filter .25s ease`,
                }}
              >
                <IconTile icon={item} ring={t.tileRing} shadow={t.tileShadow} />

                {item.label && (
                  <span
                    className="pointer-events-none absolute bottom-full left-1/2 mb-2.5 whitespace-nowrap rounded-full border px-2.5 py-1 text-xs font-semibold leading-4 backdrop-blur-[10px] shadow-md shadow-blue-500/10"
                    style={{
                      background: t.pillBg,
                      borderColor: t.pillBorder,
                      color: t.ink,
                      opacity: activeIconIndex === idx ? 1 : 0,
                      transform: `translateX(-50%) translateY(${activeIconIndex === idx ? 0 : 6}px)`,
                      transition: reducedMotion ? 'none' : `opacity .25s ease, transform .35s ${springEase}`,
                    }}
                  >
                    {item.label}
                  </span>
                )}
              </div>
            </div>
          );
        })}
      </div>

      {/* Front Glass Pocket Panel */}
      <div
        ref={frontRef}
        className="absolute inset-x-0 bottom-0 h-[208px] overflow-hidden backdrop-blur-2xl backdrop-saturate-150 shadow-xl shadow-blue-500/5"
        style={{
          background: t.front,
          clipPath: frontPath ? `path('${frontPath}')` : undefined,
          transform: isElevated ? 'translateY(6px)' : 'none',
          transition: reducedMotion ? 'none' : `transform .55s ${springEase}`,
        }}
      >
        {/* Specular Front Edge Highlight */}
        <svg className="pointer-events-none absolute inset-0 h-full w-full overflow-visible" aria-hidden="true">
          <defs>
            <linearGradient id={`edge-${uid}`} x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stopColor={t.frontEdge[0]} />
              <stop offset="0.35" stopColor={t.frontEdge[1]} />
              <stop offset="1" stopColor={t.frontEdge[2]} />
            </linearGradient>
          </defs>
          <path d={frontPath} fill="none" stroke={`url(#edge-${uid})`} strokeWidth="2" />
        </svg>

        {/* Title & Badges */}
        <h3 className="m-0 px-5 pt-7 text-xl font-bold tracking-tight text-slate-900 font-display">
          {title}
        </h3>

        <div className="mx-5 mt-2.5 flex flex-wrap gap-1.5 max-h-[108px] overflow-visible">
          {tags.map((tag) => {
            const isHighlighted =
              activeIconIndex !== null && icons[activeIconIndex]?.label === tag;
            return (
              <span
                key={tag}
                className="h-6 whitespace-nowrap rounded-full border px-2.5 py-0.5 text-xs font-mono font-medium leading-5 backdrop-blur-md transition-all duration-200"
                style={{
                  background: isHighlighted ? 'rgba(37, 99, 235, 0.12)' : t.chipBg,
                  borderColor: isHighlighted ? t.focus : t.chipBorder,
                  color: isHighlighted ? t.focus : t.chipInk,
                  transform: isHighlighted ? 'scale(1.05)' : 'none',
                }}
              >
                {tag}
              </span>
            );
          })}
        </div>

        {/* Bottom Right Mini-Icons Indicator Pill */}
        {showPill && (
          <span
            className="absolute bottom-3.5 right-3.5 flex h-[34px] items-center gap-1.5 rounded-full border px-2 shadow-sm"
            style={{ background: t.pillBg, borderColor: t.pillBorder }}
            aria-hidden="true"
          >
            {icons.slice(0, 5).map((item, idx) => (
              <span key={idx} className="block h-[20px] w-[20px] overflow-hidden rounded-[6px]">
                <span
                  className="grid h-full w-full place-items-center [&_svg]:h-[65%] [&_svg]:w-[65%]"
                  style={{ background: item.src ? undefined : item.background ?? '#2563eb' }}
                >
                  {item.src ? (
                    <img src={item.src} alt="" className="h-full w-full object-cover" />
                  ) : (
                    item.node
                  )}
                </span>
              </span>
            ))}
          </span>
        )}
      </div>
    </div>
  );
}

export default IconFolder;

