**Design QA**

- Source visual truth: `C:\Users\USER\Downloads\Service Page.png`
- Implementation target: `/services`, implemented in `views/service.php` and `src/css/style.css`
- Implementation screenshot: unavailable; no user-approved browser capture surface is available in this session
- Viewport: intended desktop comparison at 1280px wide
- Source dimensions: 1280 x 4909 pixels at 1x density
- Implementation CSS size: reference-aligned desktop section heights totaling approximately 4909px with the shared header/footer
- State: default page state with FAQ closed
- Primary interactions tested: production build and PHP/link markup validation; browser interaction testing unavailable
- Console errors checked: unavailable without a browser-rendered session

**Full-view comparison evidence**

- The complete source image was opened and measured directly.
- A browser-rendered implementation screenshot is unavailable, so a valid side-by-side full-page comparison could not be produced.

**Focused region comparison evidence**

- Hero, introduction, offer grid, sector cards, charge rows, FAQ, and footer measurements were derived from the source.
- Focused rendered-region evidence remains unavailable without browser capture.

**Findings**

- [P2] Browser-rendered visual confirmation is missing.
  Location: complete Service page.
  Evidence: the 1280 x 4909 source is available, but there is no same-viewport implementation capture.
  Impact: final font metrics, long-page vertical rhythm, and image crops cannot be certified.
  Fix: capture `/services` at 1280px wide and compare it with the source image.

**Comparison history**

- Pass 1: rebuilt the Service page into the reference's complete section order and desktop proportions.
- Pass 2: added a locally generated blueprint hero matching the source art direction and reused matching architectural and tower assets.
- Pass 3: implemented working FAQ accordions and responsive layouts; build and PHP checks passed.
- Post-fix visual evidence: pending browser capture.

**Required fidelity surfaces**

- Fonts and typography: Arial/Helvetica sizes, weights, wrapping, and hierarchy are represented in CSS; rendered confirmation pending.
- Spacing and layout rhythm: hero, introduction, offer, sector, charge, FAQ, and footer proportions match the source structure.
- Colors and visual tokens: PSPL blue tokens and the supplied `Section_bg.png` are reused.
- Image quality and asset fidelity: all major imagery is local raster content; standard icons use Font Awesome.
- Copy and content: matches the supplied Service Page reference.

**Implementation Checklist**

- Capture the full rendered Service page at 1280px wide.
- Compare full-page and focused section crops with the source.
- Correct any remaining font, spacing, or image-crop drift.

final result: blocked
