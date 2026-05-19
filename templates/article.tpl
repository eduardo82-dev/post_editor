<h1>{$article->title}</h1>
{if $article->image}<img src="{$article->image}" alt="{$article->title}">{/if}
<p><strong>{$article->description}</strong></p>
<div>{$article->text}</div>
<div>Views: {$article->viewCount} | Published: {$article->createdAt}</div>
<div>Categories: {foreach $article->categories as $cat}<a href="/category/{$cat->categoryId}">{$cat->name}</a> {/foreach}</div>
<hr>
<h3>Similar articles</h3>
{foreach $similar as $s}
  <div><a href="/article/{$s->articleId}">{$s->title}</a></div>
{/foreach}
