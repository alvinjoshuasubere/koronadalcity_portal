# Koronadal Digital Gateway — security and UI/UX readiness

This is a repository-level improvement and verification checklist, not a DICT VAPT report, certificate, or complete WCAG conformance assessment. Obtain the actual DICT scope/checklist and test the deployed site with the authorized assessor.

## Implemented and checked in source

| Area | Evidence | Status |
| --- | --- | --- |
| Homepage Mayor's Corner design | gateway-layout.css: pink and blue, responsive portrait, high contrast call to action | Implemented; visual browser review pending |
| Mayor's Corner | portal-theme.css / mayor-corner.php: complementary rose and blue, semantic main and skip link, headings, focus styles | Implemented; full browser accessibility audit pending |
| Tab controls | mayor-corner.js: click, arrow keys, Home, End, hash selection, single selected tab and visible panel | Simulated DOM test passed; screen-reader and actual browser test pending |
| No-JavaScript content | Mayor biography, leadership and agenda remain available when enhancement is not initialized | Source verified; browser test pending |
| Contrast | Sample text/background ratios: navy on blush 8.00:1; rose on blush 5.25:1; body text on blush 7.66:1; white on blue 8.86:1 | Calculated for selected colors only; gradient, hover and full-page contrast audit pending |
| JavaScript syntax | New or extracted home, tab, weather, emergency and media files | Node syntax checks passed |
| Inline scripts | Static scripts extracted; inline image error handlers replaced with shared media handler | Source checked, deployed CSP compatibility pending |
| HTTP security headers | .htaccess: CSP, no-sniff, frame denial, referrer/permissions policies, HTTPS-only HSTS | Configured; verify response headers and Apache module settings |
| Development and internal files | .htaccess: directory indexing disabled; dotfile, source/Blender and internal JSON access rules | Configured; verify HTTP 403/404 and normal public GeoJSON access |
| Chat API input | POST and JSON only, origin checks, 16 KB body cap, 500-character message limit, server-side API key | Source implemented; endpoint testing pending |
| Chat API rate limiting | Exclusive file lock for sliding 60-second per-IP limit, fail closed on storage errors | Source implemented; concurrent request testing pending |
| Portrait URLs | city-officials.php: local image paths scoped to static/officials, externally hosted official images scoped to known sources | Source implemented; image regression testing pending |

## Deployment and authorization checklist

- Use a supported Apache 2.4 / PHP version. Enable rewrite and headers modules; permit the relevant .htaccess directives. Run the Apache configuration test before restarting.
- Configure real HTTPS and validate certificates. The HSTS header is enabled only when Apache sees HTTPS; if TLS terminates at a reverse proxy, configure HTTPS recognition and HSTS on that trusted proxy or virtual host. Do not enable HSTS on a local HTTP-only server.
- Keep production PHP display_errors off and error logging on. Keep the deployment directory read-only to the web process, except explicitly approved private cache paths.
- If the chat endpoint is enabled, configure OPENAI_API_KEY server-side; set KORONADAL_PORTAL_ORIGIN to the actual public origin (scheme, domain, and port if non-default, without a path) if using a reverse proxy. Keep the key private. Apply upstream global quotas, API budget limits, and log rotation; the local IP throttle is not a substitute for abuse protection.
- Treat the assistant as optional and verify that the local quick answers still work when the API is unavailable. Do not submit confidential or personal data to an external AI service.
- The current CSP allows existing HTTPS image and connection sources, pinned MapLibre/OSM CDN scripts, inline styles needed by the map UI, and blob workers. Use browser network/CSP logs to narrow image/connect sources further and plan self-hosting or verified integrity hashes for external dependencies after compatibility testing. Do not add unsafe-inline to script-src as a workaround.
- Inventory and vulnerability-scan third-party dependencies, including CDN packages and the hosting software. Perform dependency integrity and license reviews.
- Restrict repository administration and deployment access, require MFA, back up source/configuration, and review public data/content for privacy compliance.
- Test the official deployment only with authorization and within the approved VAPT scope. Linked external service portals have separate scopes and require their own approval and assessment.

## Manual acceptance tests on staging or localhost

1. Run PHP lint for each PHP file with the deployed PHP version; run Apache configuration test. From the project folder on XAMPP, use the installed PHP executable (for example `C:\xampp\php\php.exe -l mayor-corner.php`).
2. Verify public pages: home, Mayor's Corner, leadership, emergency contacts and virtual tour. Check clean URLs and old redirects. Inspect normal and error responses for expected security headers.
3. Confirm that private JSON files, .git/.env, Blender source and development scripts are inaccessible over HTTP. Confirm the public barangay GeoJSON and exported tour assets remain accessible.
4. Verify the weather forecast, barangay map and its local fallback, tour controls, chat quick answers, search, service status, emergency telephone links, footer links, images and first-entry intro. Exercise both success and failure paths; inspect console errors and CSP violations.
5. Test chat endpoint using safe validation cases (non-POST, wrong content type, invalid JSON, overlong input, cross-origin request). Verify expected 405/415/400/413/403 responses and test concurrent throttling only on authorized staging with API costs controlled.
6. Run keyboard and screen-reader checks, automated WCAG scans, then manual checks from 320 px through desktop, 200% zoom and reduced-motion mode. Check contrast on gradients, focus order, labels, touch targets, mobile fixed navigation overlap, and content without JavaScript.
7. Obtain formal UI/UX reviewer sign-off and the actual DICT VAPT findings. Remediate and retest all findings before recording a pass. Attach evidence, tester, tested build, host, dates and scope.

## References

- OWASP HTTP Headers Cheat Sheet: https://cheatsheetseries.owasp.org/cheatsheets/HTTP_Headers_Cheat_Sheet.html
- W3C WCAG 2.2: https://www.w3.org/TR/WCAG22/
- W3C ARIA Authoring Practices tabs: https://www.w3.org/WAI/ARIA/apg/patterns/tabs/
