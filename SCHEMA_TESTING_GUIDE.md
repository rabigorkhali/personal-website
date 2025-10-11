# Schema Markup Testing Guide

## Quick Testing Instructions

### 1. Google Rich Results Test

**URL:** https://search.google.com/test/rich-results

**Steps:**
1. Visit the URL above
2. Enter your website URL: `https://www.rabigorkhali.com.np`
3. Click "Test URL"
4. Review the results for:
   - ✅ Person/ProfilePage
   - ✅ BreadcrumbList
   - ✅ Organization
   - ✅ LocalBusiness
   - ✅ WebSite/WebPage

**Expected Results:**
- All schemas should show as "Valid"
- Rich results preview should display person information
- No errors or warnings

### 2. Schema.org Validator

**URL:** https://validator.schema.org/

**Steps:**
1. Visit the URL above
2. Select "Fetch URL" tab
3. Enter: `https://www.rabigorkhali.com.np`
4. Click "Run Test"
5. Review all detected schemas

**What to Check:**
- All JSON-LD blocks are parsed correctly
- No syntax errors
- All required properties are present
- Proper nesting and relationships

### 3. View Schema Markup Locally

**Using Browser Developer Tools:**

1. Open your website in browser
2. Press F12 to open Developer Tools
3. Go to "Console" tab
4. Run this JavaScript:

```javascript
// Extract all JSON-LD schema data
Array.from(document.querySelectorAll('script[type="application/ld+json"]'))
  .map((script, index) => {
    console.log(`\n--- Schema Block ${index + 1} ---`);
    const schema = JSON.parse(script.textContent);
    console.log('Type:', schema['@type']);
    console.log('Data:', schema);
    return schema;
  });
```

This will show all schema blocks in a readable format.

### 4. Test Specific Schema Types

#### Test ProfilePage Schema
```javascript
// In browser console
const profileSchema = Array.from(document.querySelectorAll('script[type="application/ld+json"]'))
  .map(s => JSON.parse(s.textContent))
  .find(s => s['@type'] === 'ProfilePage');

console.log('ProfilePage Schema:', profileSchema);
console.log('Valid Person Data:', profileSchema.mainEntity);
```

#### Test BreadcrumbList Schema
```javascript
// In browser console
const breadcrumb = Array.from(document.querySelectorAll('script[type="application/ld+json"]'))
  .map(s => JSON.parse(s.textContent))
  .find(s => s['@type'] === 'BreadcrumbList');

console.log('Breadcrumb Schema:', breadcrumb);
console.log('Items Count:', breadcrumb.itemListElement.length);
```

### 5. Google Search Console

**URL:** https://search.google.com/search-console

**Steps:**
1. Add your property if not already added
2. Wait 24-48 hours for indexing
3. Go to "Enhancements" section
4. Check for:
   - Rich results status
   - Schema errors/warnings
   - Coverage reports

**What to Monitor:**
- Valid pages with rich results
- Errors (should be 0)
- Warnings (resolve if any)
- Click-through rates

### 6. Open Graph Testing

**Facebook Debugger:** https://developers.facebook.com/tools/debug/

**Steps:**
1. Visit the URL above
2. Enter: `https://www.rabigorkhali.com.np`
3. Click "Debug"
4. Check preview and metadata

**Expected:**
- Title should display correctly
- Description should be visible
- Image should load properly
- URL should be canonical

### 7. Twitter Card Validator

**URL:** https://cards-dev.twitter.com/validator

**Steps:**
1. Visit the URL above
2. Enter: `https://www.rabigorkhali.com.np`
3. Click "Preview card"

**Expected:**
- Summary card with large image
- Title, description visible
- Image preview working

### 8. Structured Data Markup Helper

**URL:** https://www.google.com/webmasters/markup-helper/

Use this to:
- Learn about schema markup
- Generate new schema types
- Understand property requirements

## Common Issues and Solutions

### Issue 1: Schema Not Detected

**Problem:** Rich Results Test doesn't detect schema

**Solutions:**
1. Check JSON syntax - use JSONLint.com
2. Verify script type is `application/ld+json`
3. Check for PHP syntax errors in Blade file
4. Clear browser cache
5. Verify page is accessible to Google

### Issue 2: Missing Required Properties

**Problem:** Validator shows missing required fields

**Solutions:**
1. Check Schema.org documentation for requirements
2. Add missing properties in SeoHelper.php
3. Update config/seo.php with complete data
4. Verify all @php variables are set

### Issue 3: Duplicate Schemas

**Problem:** Same schema type appears multiple times

**Solutions:**
1. Use @id to link duplicate entities
2. Remove redundant schema blocks
3. Use @push('styles') for page-specific schemas

### Issue 4: Invalid Date Format

**Problem:** Date properties show errors

**Solutions:**
- Use ISO 8601 format: `YYYY-MM-DD`
- Include timezone: `YYYY-MM-DDTHH:MM:SS+00:00`
- Use `content` attribute for machine-readable dates

### Issue 5: Broken Image URLs

**Problem:** Images don't load in rich results

**Solutions:**
1. Use absolute URLs (include domain)
2. Verify image file exists
3. Check image permissions
4. Use HTTPS URLs
5. Test image URL in browser

## Validation Checklist

Use this checklist after implementing schema:

### JSON-LD Validation
- [ ] All schemas are valid JSON
- [ ] No syntax errors
- [ ] All scripts have type="application/ld+json"
- [ ] Proper closing tags

### Required Properties
- [ ] @context is "https://schema.org"
- [ ] @type is valid Schema.org type
- [ ] All required properties present
- [ ] URLs are absolute and valid

### Person Schema
- [ ] name property exists
- [ ] jobTitle property exists
- [ ] url property is valid
- [ ] image URL is accessible
- [ ] email is properly formatted
- [ ] telephone includes country code
- [ ] address has all required fields

### Organization Schema
- [ ] name property exists
- [ ] url property is valid
- [ ] logo URL is accessible
- [ ] contactPoint is complete
- [ ] address is properly structured

### BreadcrumbList Schema
- [ ] itemListElement is array
- [ ] Each item has position
- [ ] Each item has name
- [ ] URLs are valid

### Image Schema
- [ ] All images have alt text
- [ ] Image URLs are absolute
- [ ] Images include width/height
- [ ] Images are optimized

### Microdata (HTML)
- [ ] itemscope and itemtype on parent elements
- [ ] itemprop attributes on child elements
- [ ] Proper nesting
- [ ] No conflicting properties

### Accessibility
- [ ] aria-label on interactive elements
- [ ] Proper heading hierarchy
- [ ] Alt text on images
- [ ] Semantic HTML elements

## Performance Testing

### Page Speed
Test with: https://pagespeed.web.dev/

**Target Scores:**
- Performance: 90+
- Accessibility: 100
- Best Practices: 100
- SEO: 100

### Mobile Friendliness
Test with: https://search.google.com/test/mobile-friendly

**Requirements:**
- Responsive design ✅
- Readable text ✅
- Touch-friendly elements ✅
- Proper viewport meta tag ✅

## Monitoring Schedule

### Daily
- Check for schema errors in Search Console
- Monitor organic traffic

### Weekly
- Review rich results performance
- Check click-through rates
- Review new schema warnings

### Monthly
- Full schema audit
- Update outdated information
- Add new projects/content
- Review competitor schemas

## Tools Quick Reference

| Tool | Purpose | URL |
|------|---------|-----|
| Rich Results Test | Test schema markup | https://search.google.com/test/rich-results |
| Schema Validator | Validate JSON-LD | https://validator.schema.org/ |
| Search Console | Monitor performance | https://search.google.com/search-console |
| PageSpeed Insights | Performance testing | https://pagespeed.web.dev/ |
| Mobile-Friendly Test | Mobile compatibility | https://search.google.com/test/mobile-friendly |
| Facebook Debugger | Open Graph testing | https://developers.facebook.com/tools/debug/ |
| Twitter Card Validator | Twitter cards | https://cards-dev.twitter.com/validator |
| JSON Validator | JSON syntax | https://jsonlint.com/ |

## Code Snippets for Testing

### Test All Schemas
```javascript
// Run in browser console
console.log('=== All Schema Markup ===');
const schemas = Array.from(document.querySelectorAll('script[type="application/ld+json"]'))
  .map((script, index) => {
    try {
      const schema = JSON.parse(script.textContent);
      console.log(`\n${index + 1}. ${schema['@type'] || 'Unknown'}`);
      return { valid: true, type: schema['@type'], data: schema };
    } catch (e) {
      console.error(`❌ Error in schema ${index + 1}:`, e.message);
      return { valid: false, error: e.message };
    }
  });

console.log(`\n📊 Summary: ${schemas.filter(s => s.valid).length}/${schemas.length} valid schemas`);
```

### Test Microdata
```javascript
// Run in browser console
console.log('=== Microdata Elements ===');
const microdata = Array.from(document.querySelectorAll('[itemscope]'))
  .map(el => ({
    type: el.getAttribute('itemtype'),
    id: el.id,
    properties: Array.from(el.querySelectorAll('[itemprop]'))
      .map(prop => prop.getAttribute('itemprop'))
  }));

console.log('Microdata Count:', microdata.length);
console.table(microdata);
```

### Check Image Alt Text
```javascript
// Run in browser console
console.log('=== Images Without Alt Text ===');
const missingAlt = Array.from(document.querySelectorAll('img:not([alt]), img[alt=""]'));
console.log(`Found ${missingAlt.length} images without alt text`);
missingAlt.forEach(img => console.log('Missing alt:', img.src));
```

## Expected Results Summary

After implementing all schema markup, you should see:

### Google Search Results
1. **Knowledge Panel** on the right side
2. **Rich snippets** with:
   - Profile image
   - Job title
   - Location
   - Contact information
3. **Breadcrumb navigation** above title
4. **Star ratings** (if applicable)

### Social Media Sharing
1. **Facebook**: Large image card with title and description
2. **Twitter**: Summary card with image
3. **LinkedIn**: Rich preview with proper metadata

### Search Console
1. **0 errors** in Rich Results report
2. **Valid** status for all schema types
3. **Impressions** increase over time
4. **Click-through rate** improvement

## Support and Resources

### Documentation
- Schema.org: https://schema.org/docs/schemas.html
- Google Search Central: https://developers.google.com/search/docs/appearance/structured-data/intro-structured-data

### Community
- Stack Overflow: Tag `schema.org`
- Google Search Central Community
- Reddit: r/SEO, r/bigseo

### Professional Help
If you need assistance:
1. Contact a technical SEO specialist
2. Hire a structured data consultant
3. Use Google's Search Console Help

## Conclusion

Regular testing and monitoring ensure your schema markup stays valid and effective. Use this guide as a reference for ongoing maintenance and optimization.

**Next Steps:**
1. Run initial tests with all tools listed
2. Fix any errors found
3. Set up monitoring in Search Console
4. Schedule regular audits
5. Track improvements in search performance

