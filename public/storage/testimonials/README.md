# Testimonials Management System

## Overview
Complete testimonial system for managing both **Video** and **Text** testimonials from admin panel.

## Features

### Admin Features
- ✅ Add/Edit/Delete testimonials
- ✅ Two types: Video (YouTube) and Text testimonials
- ✅ Automatic YouTube video ID extraction
- ✅ Auto-generate thumbnails from YouTube or upload custom
- ✅ Rating system for text testimonials (1-5 stars)
- ✅ Display order management
- ✅ Active/Inactive status toggle

### Frontend Features
- ✅ Separate sections for video and text testimonials
- ✅ YouTube video modal with autoplay
- ✅ Responsive grid layout
- ✅ Star ratings display
- ✅ Conditional rendering (only shows if testimonials exist)

## Database Structure

### Testimonials Table
```sql
- id (primary key)
- type (enum: 'video', 'text')
- name (customer name)
- designation (optional)
- description (testimonial text)
- video_url (YouTube URL, nullable)
- video_id (extracted YouTube ID, nullable)
- thumbnail (custom thumbnail path, nullable)
- use_default_thumbnail (boolean, default: true)
- image (customer photo for text testimonials, nullable)
- rating (1-5 stars, default: 5)
- is_active (boolean, default: true)
- order (display order, default: 0)
- timestamps
```

## How to Use

### Adding Video Testimonial

1. Go to Admin Panel → Website Module → Testimonials
2. Click "Add New Testimonial"
3. Select "Video Testimonial (YouTube)"
4. Fill in:
   - Name
   - Designation (optional)
   - Description
   - **YouTube URL** (required) - supports both formats:
     - Full: `https://www.youtube.com/watch?v=VIDEO_ID`
     - Short: `https://youtu.be/VIDEO_ID`
   - Custom Thumbnail (optional) - leave empty for auto-generated
5. Set display order
6. Click "Create Testimonial"

### Adding Text Testimonial

1. Go to Admin Panel → Website Module → Testimonials
2. Click "Add New Testimonial"
3. Select "Text Testimonial"
4. Fill in:
   - Name
   - Designation (optional)
   - Description/Testimonial text
   - Rating (1-5 stars)
   - Customer Photo (optional)
5. Set display order
6. Click "Create Testimonial"

## YouTube Integration

### Supported URL Formats
- ✅ `https://www.youtube.com/watch?v=dQw4w9WgXcQ`
- ✅ `https://youtu.be/dQw4w9WgXcQ`
- ✅ `https://www.youtube.com/embed/dQw4w9WgXcQ`

### Thumbnail Generation
The system automatically extracts the video ID and generates thumbnail URLs:
- Default: `https://img.youtube.com/vi/VIDEO_ID/maxresdefault.jpg`

### Custom Thumbnails
If you want to override YouTube's auto-generated thumbnail:
1. Upload custom image in "Custom Thumbnail" field
2. Uncheck "Use YouTube's default thumbnail"
3. Save testimonial

## Frontend Display

### Location
Testimonials appear on homepage below "Tools We Use" section.

### Conditional Display
- If only video testimonials exist → Only video section shows
- If only text testimonials exist → Only text section shows
- If both exist → Both sections show
- If none exist → Entire testimonial section is hidden

### Video Modal
Clicking on video thumbnail opens YouTube video in modal with:
- Autoplay enabled
- Full-screen support
- Responsive design

## File Storage

### Uploaded Files Location
```
storage/app/public/testimonials/
├── thumbnails/    # Custom video thumbnails
└── images/        # Text testimonial customer photos
```

Public access via symbolic link:
```
public/storage/testimonials/
├── thumbnails/
└── images/
```

## Permissions Required

To manage testimonials, admin user needs these permissions:
- `view-testimonials` - View testimonials list
- `create-testimonials` - Create new testimonials
- `edit-testimonials` - Edit existing testimonials
- `delete-testimonials` - Delete testimonials

## Routes

```
GET  /admin/testimonials          → List all testimonials
GET  /admin/testimonials/create   → Create form
POST /admin/testimonials          → Store new testimonial
GET  /admin/testimonials/{id}/edit → Edit form
PUT  /admin/testimonials/{id}      → Update testimonial
DELETE /admin/testimonials/{id}    → Delete testimonial
```

## Tips

### Best Practices
1. **Video Quality**: Use high-quality YouTube videos for better presentation
2. **Thumbnails**: Custom thumbnails should be 1280x720px (16:9 ratio)
3. **Photos**: Customer photos should be square (300x300px recommended)
4. **Descriptions**: Keep them concise but meaningful (100-150 characters)
5. **Order**: Use lower numbers for testimonials you want to appear first

### Common Issues

**Issue**: YouTube video not loading
- **Solution**: Check if video URL is correct and video is public/unlisted

**Issue**: Thumbnail not showing
- **Solution**: Ensure video ID was extracted correctly or custom thumbnail uploaded

**Issue**: Section not appearing on homepage
- **Solution**: Make sure at least one testimonial is active

## Testing

### Sample Test Data
A sample video testimonial has been created:
- Name: John Doe
- Type: Video
- Video: https://www.youtube.com/watch?v=dQw4w9WgXcQ

You can delete this after testing.

---

**Created**: March 22, 2026
**Version**: 1.0
