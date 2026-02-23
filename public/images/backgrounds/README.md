# Background Images Directory

## Required Files

### main-background.jpg

**Location**: `/public/images/backgrounds/main-background.jpg`

**Purpose**: Main background image for VSL player scenes

**Specifications**:
- Format: JPG (recommended for file size) or PNG (for transparency)
- Dimensions: 1920x1080 (Full HD) or higher for best quality
- Aspect Ratio: 16:9 (recommended)
- File Size: Optimized (under 500KB recommended)
- Style: Space-themed, cosmic, or abstract background that complements the VSL content

**Usage**: The VSL player uses this image as the background for all scenes. It's applied via CSS `background-image` with `cover` sizing.

## Adding Your Background Image

1. Place your image file in this directory
2. Name it exactly: `main-background.jpg` (or `.png` if using PNG format)
3. Update the path in `resources/js/vsl-player.js` if using a different filename:
   ```javascript
   background-image: url('/images/backgrounds/main-background.jpg');
   ```
4. Ensure the file is accessible via `/images/backgrounds/main-background.jpg` URL

## Alternative: Using CSS Gradient

If you prefer a gradient background instead of an image, you can modify the CSS in `vsl-player.js`:

```javascript
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```
