# 🔧 CRUD Quick Reference Guide

## Implementasi CRUD di Portfolio

### ✅ Existing Data Structure

```typescript
// Experience Interface
interface Experience {
  id: string                    // Unique identifier
  title: string               // Job title
  company: string             // Company name
  description: string         // Job description
  techStack: string[]         // Technologies used
  year: string                // Year of experience
}

// Project Interface
interface Project {
  id: string
  title: string
  description: string
  image?: string
  techStack: string[]
  liveUrl?: string
  githubUrl?: string
  year: string
  featured?: boolean          // Featured projects badge
}
```

---

## 📍 File Locations & Usage

### 1. Global State Management

**File**: `src/context/PortfolioContext.ts`

```typescript
import { useContext } from 'react'
import { PortfolioContext } from '../context/PortfolioContext'

export const MyComponent = () => {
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
}
```

### 2. Component Implementation

#### Experience Section
**File**: `src/sections/Experience.tsx`

```typescript
// READ - Display experiences
experiences.map((exp) => (
  <ExperienceCard
    key={exp.id}
    experience={exp}
    onEdit={updateExperience}
    onDelete={deleteExperience}
    isEditable={true}
  />
))

// CREATE - Add form
<form onSubmit={handleAdd}>
  <input name="title" value={formData.title} onChange={handleChange} />
  {/* ... more fields ... */}
  <button type="submit">Simpan</button>
</form>
```

#### Projects Section
**File**: `src/sections/Projects.tsx`

```typescript
// READ - Display projects
projects.map((proj) => (
  <ProjectCard
    key={proj.id}
    project={proj}
    onEdit={updateProject}
    onDelete={deleteProject}
    isEditable={true}
  />
))

// CREATE - Add form
<form onSubmit={handleAdd}>
  <input name="title" value={formData.title} onChange={handleChange} />
  {/* ... more fields ... */}
  <label>
    <input
      type="checkbox"
      name="featured"
      checked={formData.featured}
      onChange={handleChange}
    />
    Featured Project
  </label>
  <button type="submit">Simpan</button>
</form>
```

### 3. Card Components dengan Edit/Delete

#### ExperienceCard
**File**: `src/components/ExperienceCard.tsx`

```typescript
// Features:
- Display experience details
- Inline edit button (hover)
- Inline delete button (hover)
- Edit form dalam card
- Tech stack badges
- Save/Cancel buttons
```

#### ProjectCard
**File**: `src/components/ProjectCard.tsx`

```typescript
// Features:
- Display project details
- Featured badge (⭐)
- GitHub & Live Demo links
- Inline edit/delete buttons
- Same edit flow as ExperienceCard
```

---

## 📝 Complete CRUD Examples

### CREATE (Tambah Data)

```typescript
const { addExperience } = useContext(PortfolioContext)

const handleAddExperience = (e: React.FormEvent) => {
  e.preventDefault()
  
  addExperience({
    id: Date.now().toString(),  // Auto-generated ID
    title: "Frontend Developer",
    company: "PT Startup Indonesia",
    description: "Build modern web interfaces with React",
    techStack: ["React", "TypeScript", "Tailwind"],
    year: "2024"
  })
  
  // Form akan di-reset
}
```

### READ (Tampilkan Data)

```typescript
const { experiences } = useContext(PortfolioContext)

return (
  <div>
    {experiences.map((exp) => (
      <div key={exp.id}>
        <h3>{exp.title}</h3>
        <p>{exp.company}</p>
        <p>{exp.description}</p>
        <div>
          {exp.techStack.map((tech) => (
            <span key={tech}>{tech}</span>
          ))}
        </div>
      </div>
    ))}
  </div>
)
```

### UPDATE (Edit Data)

```typescript
const { updateExperience } = useContext(PortfolioContext)

const handleUpdate = () => {
  updateExperience({
    id: "existing-id",
    title: "Senior Frontend Developer",
    company: "PT Startup Indonesia",
    description: "Lead frontend team...",
    techStack: ["React", "TypeScript", "Next.js"],
    year: "2024"
  })
}
```

### DELETE (Hapus Data)

```typescript
const { deleteExperience } = useContext(PortfolioContext)

const handleDelete = (id: string) => {
  if (window.confirm('Yakin ingin menghapus?')) {
    deleteExperience(id)
  }
}
```

---

## 💾 Data Persistence

### localStorage Automatic Save

```typescript
// Otomatis disimpan setiap kali data berubah:

// Save experiences
localStorage.setItem(
  'portfolio_experiences',
  JSON.stringify(experiences)
)

// Load experiences saat aplikasi start
const saved = localStorage.getItem('portfolio_experiences')
if (saved) {
  setExperiences(JSON.parse(saved))
}
```

### Clearing Data

```typescript
// Clear all experiences
localStorage.removeItem('portfolio_experiences')

// Clear all projects
localStorage.removeItem('portfolio_projects')

// Clear everything
localStorage.clear()
```

---

## 🎨 Form Handling with useForm Hook

**File**: `src/hooks/useForm.ts`

```typescript
import { useForm } from '../hooks/useForm'

const { formData, errors, handleChange, handleSubmit, handleReset } = 
  useForm(
    {
      title: '',
      company: '',
      description: '',
      techStack: []
    },
    async (data) => {
      // Submit handler - bisa add atau update
      addExperience(data)
    }
  )

return (
  <form onSubmit={handleSubmit}>
    <input
      name="title"
      value={formData.title}
      onChange={handleChange}
    />
    {errors.title && <p>{errors.title}</p>}
    <button type="submit">Submit</button>
    <button type="button" onClick={handleReset}>Reset</button>
  </form>
)
```

---

## ✨ Validation Examples

**File**: `src/utils/helpers.ts`

```typescript
import { validateEmail, validateForm } from '../utils/helpers'

// Email validation
const isValid = validateEmail('user@example.com')

// Form validation
const { isValid, errors } = validateForm({
  name: 'John',
  email: 'john@example.com',
  message: 'Hello!'
})

if (!isValid) {
  console.log(errors)  // { email: 'Email tidak valid', ... }
}
```

---

## 🔗 Hooks untuk Scroll & Navigation

**File**: `src/hooks/useScroll.ts`

```typescript
import { useScrollToSection, useActive } from '../hooks/useScroll'

// Smooth scroll ke section
const { scrollToSection } = useScrollToSection()
scrollToSection('projects')  // Scroll ke #projects

// Detect active section saat scroll
const activeSection = useActive()
console.log(activeSection)  // 'projects', 'contact', dll
```

---

## 📊 Data Flow Diagram

```
┌─────────────────────────────────────────────────────┐
│           PortfolioContext.ts                       │
│  ┌────────────────────────────────────────────┐    │
│  │  State: experiences[], projects[]          │    │
│  │  Methods: add, update, delete              │    │
│  │  Persistence: localStorage integration     │    │
│  └────────────────────────────────────────────┘    │
└────────────────┬────────────────────────────────────┘
                 │
       ┌─────────┼─────────┐
       │         │         │
       ▼         ▼         ▼
┌──────────┐ ┌────────┐ ┌──────────┐
│Experience│ │Projects│ │  Contact │
│Section   │ │Section │ │  Section │
└──────────┘ └────────┘ └──────────┘
       │         │
       ▼         ▼
┌──────────────────────────┐
│  ExperienceCard &        │
│  ProjectCard Components  │
│  (Edit/Delete inline)    │
└──────────────────────────┘
```

---

## 🚀 Common Patterns

### Pattern 1: Add with Form Modal

```typescript
const [isAdding, setIsAdding] = useState(false)

return (
  <>
    <button onClick={() => setIsAdding(!isAdding)}>
      {isAdding ? 'Cancel' : 'Add'}
    </button>
    
    {isAdding && (
      <form onSubmit={handleAdd}>
        {/* Form fields */}
      </form>
    )}
  </>
)
```

### Pattern 2: Inline Edit on Card

```typescript
const [isEditing, setIsEditing] = useState(false)

if (isEditing) {
  return <EditForm onSave={handleSave} onCancel={() => setIsEditing(false)} />
}

return (
  <div>
    <CardDisplay data={data} />
    <button onClick={() => setIsEditing(true)}>Edit</button>
    <button onClick={handleDelete}>Delete</button>
  </div>
)
```

---

## 🐛 Debugging Tips

```typescript
// Log state changes
useEffect(() => {
  console.log('Experiences updated:', experiences)
}, [experiences])

// Check localStorage
console.log(localStorage.getItem('portfolio_experiences'))

// Validate data
console.log(JSON.parse(localStorage.getItem('portfolio_experiences')))

// Clear & reset
localStorage.clear()
location.reload()
```

---

## ✅ Testing Checklist

- [ ] Add new experience (works, saves to localStorage)
- [ ] Edit existing experience (updates correctly)
- [ ] Delete experience (removed from list)
- [ ] Add new project
- [ ] Edit project (including featured toggle)
- [ ] Delete project
- [ ] Data persists after page reload
- [ ] Form validation works
- [ ] Clear localStorage & refresh - data gone ✓
- [ ] Animations work smoothly
- [ ] Responsive on mobile

---

## 🎯 Next Steps untuk Customization

1. **Modify Data Fields**: Edit interfaces di `src/types/`
2. **Change Styles**: Update Tailwind classes di components
3. **Add Validations**: Extend helpers di `src/utils/helpers.ts`
4. **Add Animations**: Create variants di `src/animations/motionVariants.ts`
5. **Backend Integration**: Create service layer di `src/services/`

---

Semua CRUD logic sudah production-ready dan siap untuk dikembangkan lebih lanjut! 🚀
