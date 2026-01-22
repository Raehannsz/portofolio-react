# 🎓 Quick Reference Card

## 🚀 Getting Started (1 minute)

```bash
cd portfolio-ts
npm install
npm run dev
```

Open: http://localhost:5174

---

## 📁 File Locations Quick Guide

| What to do | Where to edit |
|-----------|--------------|
| Change name/greeting | `src/sections/Hero.tsx` |
| Update about text | `src/sections/About.tsx` |
| Add/remove skills | `src/constants/skillsData.ts` |
| Add initial experience | `src/data/experienceData.ts` |
| Add initial projects | `src/data/projectData.ts` |
| Change colors | `tailwind.config.js` |
| Update footer | `src/sections/Footer.tsx` |
| Add new section | Create in `src/sections/` |

---

## 🎯 Essential Commands

```bash
npm run dev        # Start dev server (port 5174)
npm run build      # Build for production
npm run preview    # Preview build locally
npm install        # Install dependencies
npm update         # Update all packages
npm audit          # Check security issues
npm audit fix      # Fix security issues
```

---

## 💡 CRUD Quick Guide

### Add Experience/Project
1. Go to section
2. Click "+ Tambah..." button
3. Fill form
4. Click "Simpan"
5. ✅ Auto-saved to localStorage

### Edit
- Hover on card
- Click ✏️ (edit button)
- Modify form
- Click "Simpan"
- ✅ Updated

### Delete
- Hover on card
- Click 🗑️ (delete button)
- Confirm deletion
- ✅ Removed

---

## 📱 Responsive Breakpoints

```
Mobile:     320px - 640px     (sm: prefix)
Tablet:     641px - 1024px    (md: prefix)
Desktop:    1025px+           (lg/xl: prefix)
```

---

## 🎨 Tailwind Classes Most Used

```
Text: text-{size}, font-{weight}, text-{color}
Spacing: p-{num}, m-{num}, gap-{num}
Sizing: w-{size}, h-{size}
Colors: bg-{color}, text-{color}
Flex: flex, gap, justify-{align}, items-{align}
Grid: grid, grid-cols-{num}
Hover: hover:{property}
Responsive: sm:, md:, lg:, xl:
Dark: dark:{property}
```

---

## 🎬 Animation Usage

```typescript
import { fadeUp, hoverScale, scaleUp } from '../animations/motionVariants'

<motion.div {...fadeUp}>Animated div</motion.div>
<motion.button {...hoverScale}>Hover button</motion.button>
```

---

## 🔧 Project Structure (What's Important)

```
src/
├── app/App.tsx              ← Main app
├── sections/                ← Page sections
│   ├── Hero.tsx
│   ├── About.tsx
│   ├── Skills.tsx
│   ├── Experience.tsx       ← CRUD here
│   ├── Projects.tsx         ← CRUD here
│   ├── Contact.tsx
│   └── Footer.tsx
├── components/              ← Reusable UI
├── context/PortfolioContext ← Global state
└── styles/index.css         ← Global styles
```

---

## 🎯 Common Customizations

### Change Primary Color
```javascript
// tailwind.config.js
colors: {
  primary: {
    500: '#0ea5e9',  // Change this
    600: '#0284c7',
    700: '#0369a1',
  }
}
```

### Change Font
```css
/* src/index.css */
body {
  font-family: 'Your Font', sans-serif;
}
```

### Add New Skill
```typescript
// src/constants/skillsData.ts
{
  category: 'Frontend',
  items: ['React', 'TypeScript', 'Your Skill']  // ← Add here
}
```

---

## 📊 Data Structures

### Experience
```typescript
{
  id: string
  title: string              // "Frontend Developer"
  company: string            // "PT Startup"
  description: string        // Job description
  techStack: string[]        // ["React", "TypeScript"]
  year: string               // "2024"
}
```

### Project
```typescript
{
  id: string
  title: string              // "My Project"
  description: string        // Description
  techStack: string[]        // Technologies used
  year: string               // "2024"
  featured?: boolean         // Show in featured section
  githubUrl?: string
  liveUrl?: string
}
```

---

## 🔗 Important Context

```typescript
import { useContext } from 'react'
import { PortfolioContext } from '../context/PortfolioContext'

const {
  // Experiences
  experiences,
  addExperience,
  updateExperience,
  deleteExperience,
  
  // Projects
  projects,
  addProject,
  updateProject,
  deleteProject
} = useContext(PortfolioContext)
```

---

## 🎣 Custom Hooks

```typescript
// Smooth scroll
const { scrollToSection } = useScrollToSection()
scrollToSection('projects')

// Active section detection
const activeSection = useActive()

// Form management
const { formData, errors, handleChange, handleSubmit } = useForm(initialState, onSubmit)
```

---

## ✅ Deployment Steps

### Netlify (Recommended)
1. Push to GitHub
2. Connect repo on Netlify
3. Build command: `npm run build`
4. Publish directory: `dist`
5. Done! ✅

### Vercel
```bash
npm install -g vercel
vercel
```

### GitHub Pages
```bash
npm run deploy
```

---

## 🐛 Debugging Tips

```javascript
// Check state
console.log(experiences, projects)

// Check localStorage
console.log(localStorage.getItem('portfolio_experiences'))

// Clear everything
localStorage.clear()
location.reload()

// Check browser console
// DevTools → Console tab
```

---

## 🚨 Common Issues & Fixes

| Issue | Fix |
|-------|-----|
| Nothing displays | Check browser console for errors |
| Data not saving | Check localStorage is enabled |
| Styles not loaded | Clear browser cache (Ctrl+Shift+R) |
| Animations jerky | Update Framer Motion |
| Mobile menu broken | Check Tailwind mobile breakpoint |

---

## 📚 Documentation Files

- `README.md` - Start here
- `DOCUMENTATION.md` - Full details
- `CRUD_GUIDE.md` - CRUD operations
- `CUSTOMIZATION_DEPLOYMENT.md` - Deploy guide
- `RESTRUCTURE_SUMMARY.md` - What's new

---

## 🌐 External Resources

| Resource | URL |
|----------|-----|
| React Docs | https://react.dev |
| TypeScript | https://www.typescriptlang.org |
| Tailwind CSS | https://tailwindcss.com |
| Framer Motion | https://www.framer.com/motion |
| Vite | https://vitejs.dev |

---

## 💾 Data Persistence

### Auto-saved to browser:
```
localStorage.portfolio_experiences
localStorage.portfolio_projects
```

### Manual backup:
```javascript
const data = localStorage.getItem('portfolio_experiences')
console.save(data)  // Copy and save somewhere safe
```

---

## 🎬 Section Navigation

| Section | ID | Scroll to |
|---------|----|---------| 
| Home | home | scrollToSection('home') |
| About | about | scrollToSection('about') |
| Skills | skills | scrollToSection('skills') |
| Experience | experience | scrollToSection('experience') |
| Projects | projects | scrollToSection('projects') |
| Contact | contact | scrollToSection('contact') |

---

## 📱 Mobile Testing

```bash
# Local device testing
npm run dev
# Access: http://YOUR_IP:5174

# Browser DevTools
F12 → Toggle device toolbar (Ctrl+Shift+M)
```

---

## 🚀 Performance Tips

1. Minimize large images
2. Use WebP format
3. Lazy load images
4. Monitor bundle size: `npm run build`
5. Check Lighthouse: DevTools → Lighthouse tab

---

## 🎓 Learning Path

### Beginner
1. [ ] Run `npm run dev`
2. [ ] Update personal info
3. [ ] Change colors
4. [ ] Add experiences (CRUD UI)

### Intermediate
1. [ ] Edit components in `src/`
2. [ ] Create custom animations
3. [ ] Add new section
4. [ ] Deploy to Netlify

### Advanced
1. [ ] Integrate backend API
2. [ ] Add authentication
3. [ ] Implement PWA
4. [ ] Add analytics

---

## 🎉 You're Ready!

- ✅ Portfolio is production-ready
- ✅ CRUD fully functional
- ✅ Deployment guides included
- ✅ Well documented

### Next: Customize & Deploy! 🚀

---

**Quick Links**
- [Full Documentation](DOCUMENTATION.md)
- [CRUD Guide](CRUD_GUIDE.md)  
- [Deployment Guide](CUSTOMIZATION_DEPLOYMENT.md)
- [GitHub](https://github.com/yourusername/portfolio)

---

**Made with ❤️ using React + TypeScript**

Happy coding! 🎉
