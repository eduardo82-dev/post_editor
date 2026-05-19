<article class="card">
    {if $article->image}
        <a href="/article/{$article->articleId}" class="card__image">
            <img src="{$article->image}" alt="{$article->title|escape}">
        </a>
    {/if}
    <div class="card__body">
        <h3 class="card__title">
            <a href="/article/{$article->articleId}">{$article->title|escape}</a>
        </h3>
        <p class="card__description">{$article->description|escape|truncate:120}</p>
        <div class="card__meta">
            <span>{$article->createdAt|date_format:"%d.%m.%Y"}</span>
            <span>{$article->viewCount} views</span>
        </div>
    </div>
</article>
