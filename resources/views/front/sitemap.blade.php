<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset
      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9
            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">

            <url>
          <loc>https://www.comingkeys.com/</loc>
          <lastmod>2024-01-01T06:27:51+00:00</lastmod>
          <priority>1.00</priority>
        </url>
        <url>
          <loc>https://www.comingkeys.com/about-us</loc>
          <lastmod>2024-01-01T06:27:51+00:00</lastmod>
          <priority>0.80</priority>
        </url>
        <url>
          <loc>https://www.comingkeys.com/property/residential</loc>
          <lastmod>2024-01-01T06:27:51+00:00</lastmod>
          <priority>0.80</priority>
        </url>
        <url>
          <loc>https://www.comingkeys.com/property/commercial</loc>
          <lastmod>2024-01-01T06:27:51+00:00</lastmod>
          <priority>0.80</priority>
        </url>

    @foreach ($property as $k => $key)
        <url>
            <loc>{{url('property-detail/'.$key->slug)}}</loc>
            <lastmod>{{ date("c",strtotime($key->created_at)) }}</lastmod>
            <priority>0.80</priority>
        </url>
    @endforeach
    @foreach ($blog as $k => $key)
        <url>
            <loc>{{url('blog/'.$key->slug)}}.html</loc>
            <lastmod>{{ date("c",strtotime($key->created_at)) }}</lastmod>
            <priority>0.80</priority>
        </url>
    @endforeach
    <url>
      <loc>https://www.comingkeys.com/blogs</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>
    <url>
      <loc>https://www.comingkeys.com/news-event</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>
    <url>
      <loc>https://www.comingkeys.com/gallery</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>
    <url>
      <loc>https://www.comingkeys.com/career</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>
    <url>
      <loc>https://www.comingkeys.com/contact-us</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>
    <url>
      <loc>https://www.comingkeys.com/builder</loc>
      <lastmod>2024-01-01T06:27:51+00:00</lastmod>
      <priority>0.80</priority>
    </url>

</urlset>