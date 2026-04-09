# Background Images

## Hero Section Background

To use your own background image for the hero section:

1. Place your image file in this directory (`assets/images/`)
2. Name it `hero-bg.jpg` (or update the CSS to use your filename)
3. Recommended image size: 1920x1080px or larger
4. Supported formats: JPG, PNG, WebP

### Current Setup

The hero section will use:
- Local image: `assets/images/hero-bg.jpg` (if it exists)
- Fallback: Online image from Unsplash

### To Change the Image

Edit `style.css` and update the `background-image` property in `.hero-section`:

```css
background-image: url('../assets/images/your-image-name.jpg');
```

Make sure the path is correct relative to the `style.css` file location.

