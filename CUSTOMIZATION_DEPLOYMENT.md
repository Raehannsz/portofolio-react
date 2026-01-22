# 🎯 Customization & Deployment Guide

## 🎨 Customization Guide

### 1. Update Personal Information

**Update Hero Section**: `src/sections/Hero.tsx`
```tsx
// Change greeting and tagline
<h1>
  Hi, I'm <span>Developer</span>  {/* ← Change "Developer" */}
</h1>

<p>
  Seorang mahasiswa dengan passion di Web Development...
  {/* ← Update description */}
</p>
```

**Update Contact Info**: `src/sections/Contact.tsx`
```tsx
<div className="text-center">
  <h3 className="font-semibold text-gray-900 dark:text-white mb-1">Email</h3>
  <p className="text-gray-600 dark:text-gray-400">your.email@example.com</p>
  {/* ← Update to real email */}
</div>
```

**Update Footer**: `src/sections/Footer.tsx`
```tsx
<h3 className="text-2xl font-bold mb-4">Portfolio</h3>
{/* ← Change brand name */}

<a href="#" className="hover:text-white transition">
  GitHub  {/* ← Add real GitHub URL */}
</a>
```

### 2. Customize Colors & Theme

**Edit Tailwind Config**: `tailwind.config.js`

```javascript
theme: {
  extend: {
    colors: {
      primary: {
        50: '#f0f9ff',
        100: '#e0f2fe',
        500: '#0ea5e9',  // ← Change primary color
        600: '#0284c7',
        700: '#0369a1',
      }
    }
  }
}
```

**Update CSS Variables**: `src/index.css`

```css
:root {
  --color-primary: #0284c7;        /* ← Change primary */
  --color-primary-dark: #0369a1;   /* ← Change primary dark */
  --color-gray-900: #111827;
  --color-gray-50: #f9fafb;
}
```

### 3. Update Skills Data

**File**: `src/constants/skillsData.ts`

```typescript
export const skillsData: Skill[] = [
  {
    category: 'Frontend',
    items: [
      'React',      // ← Add/remove as needed
      'TypeScript',
      'Tailwind CSS',
      'Your Skill Here'  // ← Add new
    ]
  },
  {
    category: 'Backend',
    items: [
      'Node.js',
      'Express',
      'MongoDB',
      // Add more...
    ]
  },
  // Add more categories...
]
```

### 4. Update Initial Experience Data

**File**: `src/data/experienceData.ts`

```typescript
export const initialExperience: Experience[] = [
  {
    id: '1',
    title: 'Frontend Developer',
    company: 'PT Startup Indonesia',  // ← Your company
    description: 'Membangun website portofolio interaktif',
    techStack: ['React', 'TypeScript', 'Tailwind'],
    year: '2024'
  },
  // Add more experiences...
]
```

### 5. Update Initial Projects Data

**File**: `src/data/projectData.ts`

```typescript
export const initialProjects: Project[] = [
  {
    id: '1',
    title: 'Your Project Title',
    description: 'Project description here',
    techStack: ['Tech 1', 'Tech 2', 'Tech 3'],
    year: '2024',
    featured: true,
    githubUrl: 'https://github.com/yourusername/project',
    liveUrl: 'https://project-live-url.com'
  },
  // Add more projects...
]
```

### 6. Customize Animations

**File**: `src/animations/motionVariants.ts`

```typescript
// Adjust timing
export const fadeUp = {
  initial: { opacity: 0, y: 40 },    // ← Change distance
  whileInView: { opacity: 1, y: 0 },
  transition: { duration: 0.6 }       // ← Change speed
}

// Add new animation
export const customAnimation = {
  initial: { opacity: 0, scale: 0.8 },
  whileInView: { opacity: 1, scale: 1 },
  transition: { duration: 0.5 }
}
```

### 7. Change Typography

**Update Font**: `src/index.css`

```css
body {
  font-family: 'Your Font Name', -apple-system, BlinkMacSystemFont, ...;
  {/* ← Change font family */}
}
```

### 8. Add Google Analytics

**Update `index.html`**:

```html
<!-- Add before </head> -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_ID');  // ← Replace with your GA ID
</script>
```

### 9. Add Custom Favicon

**Place `favicon.ico` in `public/` folder**

**Update `index.html`**:

```html
<link rel="icon" type="image/x-icon" href="/favicon.ico" />
```

### 10. Add Meta Tags

**Update `index.html`**:

```html
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Portfolio website of [Your Name] - Web Developer" />
  <meta name="keywords" content="web developer, react, typescript, portfolio" />
  <meta name="author" content="Your Name" />
  <title>My Portfolio - Web Developer</title>
</head>
```

---

## 🚀 Deployment Guide

### Option 1: Deploy to Netlify (Recommended)

#### Step 1: Push to GitHub

```bash
cd portfolio-ts

# Initialize git (jika belum)
git init
git add .
git commit -m "Initial commit - Portfolio website"

# Push to GitHub
git remote add origin https://github.com/yourusername/portfolio.git
git branch -M main
git push -u origin main
```

#### Step 2: Connect to Netlify

1. Buka [Netlify](https://netlify.com)
2. Klik "New site from Git"
3. Connect GitHub repository
4. Configure build settings:
   - **Build command**: `npm run build`
   - **Publish directory**: `dist`
5. Klik "Deploy"

#### Step 3: Custom Domain

1. Di Netlify dashboard, buka Site Settings
2. Cari "Domain management"
3. Klik "Add custom domain"
4. Point domain ke Netlify nameservers

### Option 2: Deploy to Vercel

#### Step 1: Install Vercel CLI

```bash
npm install -g vercel
```

#### Step 2: Deploy

```bash
cd portfolio-ts
vercel
```

Follow the prompts dan selesai!

### Option 3: Deploy to GitHub Pages

#### Step 1: Update `vite.config.ts` (atau buat)

```typescript
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  base: '/portfolio-name/'  // ← Change to your repo name
})
```

#### Step 2: Add deploy script to `package.json`

```json
{
  "scripts": {
    "dev": "vite",
    "build": "tsc && vite build",
    "deploy": "npm run build && gh-pages -d dist"
  }
}
```

#### Step 3: Install gh-pages

```bash
npm install --save-dev gh-pages
```

#### Step 4: Deploy

```bash
npm run deploy
```

### Option 4: Deploy to Traditional Hosting (cpanel)

#### Step 1: Build locally

```bash
npm run build
```

#### Step 2: Upload `dist/` folder

- Gunakan FTP client (FileZilla, WinSCP)
- Upload semua file dari `dist/` ke `public_html/`

#### Step 3: Configure `.htaccess`

Buat `.htaccess` di root (untuk SPA routing):

```apache
<IfModule mod_rewrite.c>
  RewriteEngine On
  RewriteCond %{DOCUMENT_ROOT}%{REQUEST_FILENAME} -f [OR]
  RewriteCond %{DOCUMENT_ROOT}%{REQUEST_FILENAME} -d
  RewriteRule ^ - [L]
  RewriteRule ^ /index.html [L]
</IfModule>
```

---

## 📋 Pre-Deployment Checklist

```
FUNCTIONALITY
☑️ Semua links berfungsi dengan baik
☑️ CRUD operations (add, edit, delete) working
☑️ Forms validation berfungsi
☑️ localStorage persistence working
☑️ Animations smooth di semua browser

PERFORMANCE
☑️ Build size acceptable (<500KB gzip)
☑️ Lighthouse score > 90
☑️ Images optimized
☑️ No console errors

RESPONSIVE
☑️ Mobile (320px+) ✓
☑️ Tablet (768px+) ✓
☑️ Desktop (1024px+) ✓

SEO
☑️ Meta tags set
☑️ Favicon added
☑️ sitemap.xml created (optional)
☑️ robots.txt created (optional)

CONTENT
☑️ All personal info updated
☑️ No placeholder text
☑️ All social links working
☑️ Contact email correct

SECURITY
☑️ No sensitive data exposed
☑️ HTTPS enabled
☑️ No vulnerable dependencies (npm audit)
```

---

## 🔧 Maintenance & Updates

### Regular Updates

```bash
# Check for updates
npm outdated

# Update all packages
npm update

# Update specific package
npm update package-name

# Update major versions
npm install react@latest
```

### Monitor for vulnerabilities

```bash
# Check for security issues
npm audit

# Fix issues automatically
npm audit fix

# Fix with major version upgrades
npm audit fix --force
```

---

## 📊 Performance Optimization Tips

### 1. Code Splitting

```typescript
// Use React.lazy for route-based splitting
const Experience = React.lazy(() => import('./sections/Experience'))

<Suspense fallback={<Loading />}>
  <Experience />
</Suspense>
```

### 2. Image Optimization

```typescript
// Use modern formats
<img src="image.webp" alt="description" loading="lazy" />
```

### 3. CSS Purging

Tailwind sudah configured untuk production purging ✓

### 4. Bundle Analysis

```bash
npm install -D vite-plugin-visualizer

# Check bundle size
npm run build
```

---

## 🌐 Environment Variables

Create `.env` file untuk sensitive data:

```env
VITE_API_URL=https://api.example.com
VITE_GA_ID=G-XXXXX
```

Access di code:

```typescript
const apiUrl = import.meta.env.VITE_API_URL
```

---

## 🐛 Troubleshooting

### Issue: White screen saat deploy

**Solution**: Check build output (`dist/` folder exists dan ada `index.html`)

### Issue: Styling tidak loaded

**Solution**: 
- Clear browser cache
- Check if CSS file dalam `dist/`
- Verify base path di Vite config

### Issue: Images tidak tampil

**Solution**:
- Image path harus relative: `/images/name.jpg`
- Pastikan images di `public/` folder

### Issue: CORS error

**Solution**:
- Use proxy untuk API calls
- Set proper CORS headers di backend
- Gunakan server-side rendering jika perlu

---

## 📞 Useful Resources

- [Netlify Docs](https://docs.netlify.com)
- [Vercel Docs](https://vercel.com/docs)
- [Vite Deployment Guide](https://vitejs.dev/guide/static-deploy.html)
- [Web Vitals](https://web.dev/vitals)
- [SEO Checklist](https://web.dev/lighthouse-seo)

---

## 🎉 Congratulations!

Portfolio website Anda siap diluncurkan ke dunia! 🚀

Semoga sukses dalam journey web development Anda!

---

**Tips Terakhir**:
- Update konten portfolio setiap 2-3 bulan
- Showcase project terbaru
- Keep skills section updated
- Monitor analytics & optimize based on user behavior
