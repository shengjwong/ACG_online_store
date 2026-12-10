export function getImageUrl(image, fallback = 'https://via.placeholder.com/300?text=No+Image') {
  if (!image) return fallback;
  if (image.startsWith('http://') || image.startsWith('https://')) {
    return image;
  }
  const backendBase = (import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api').replace(/\/api\/?$/, '');
  return `${backendBase}/storage/${image}`;
}

export default getImageUrl;