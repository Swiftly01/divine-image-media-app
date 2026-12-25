{{-- Rendered on the server because social crawlers do not run JavaScript --}}
<meta name="description" content="{{ $meta->description }}">
<link rel="canonical" href="{{ $meta->url }}">

<meta property="og:type" content="article">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $meta->title }}">
<meta property="og:description" content="{{ $meta->description }}">
<meta property="og:url" content="{{ $meta->url }}">
<meta property="og:image" content="{{ $meta->image }}">
@if ($meta->imageWidth && $meta->imageHeight)
<meta property="og:image:width" content="{{ $meta->imageWidth }}">
<meta property="og:image:height" content="{{ $meta->imageHeight }}">
@endif

{{-- X uses its own card type and falls back to the Open Graph tags --}}
<meta name="twitter:card" content="{{ $meta->hasLargeImage ? 'summary_large_image' : 'summary' }}">
