<h1>{$category->name}</h1>
<p>{$category->description}</p>
<div>Sort: <a href="?sort=date">By date</a> | <a href="?sort=views">By views</a></div>
<hr>
{foreach $articles as $article}
  <div><a href="/article/{$article->articleId}">{$article->title}</a> — {$article->viewCount} views — {$article->createdAt}</div>
{/foreach}
<hr>
<div>Page {$currentPage} of {$totalPages}</div>
{if $currentPage > 1}<a href="?sort={$sort}&page={$currentPage - 1}">Prev</a>{/if}
{if $currentPage < $totalPages}<a href="?sort={$sort}&page={$currentPage + 1}">Next</a>{/if}
