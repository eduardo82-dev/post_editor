{foreach $sections as $section}
<h2>{$section.category->name}</h2>
<p>{$section.category->description}</p>
{foreach $section.articles as $article}
  <div>- {$article->title} ({$article->viewCount} views)</div>
{/foreach}
<a href="/category/{$section.category->categoryId}">All articles</a>
<hr>
{/foreach}
