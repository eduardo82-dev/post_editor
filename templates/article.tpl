{extends file="index.tpl"}

{block name="title"}{$article->title|escape} — PostEditor{/block}

{block name="content"}
    <article class="article-page">
        {if $article->image}
            <div class="article-page__hero">
                <img src="{$article->image}" alt="{$article->title|escape}">
            </div>
        {/if}

        <h1 class="article-page__title">{$article->title|escape}</h1>

        <div class="article-page__meta">
            <span>{$article->createdAt|date_format:"%d.%m.%Y"}</span>
            <span>{$article->viewCount} views</span>
        </div>

        <div class="article-page__categories">
            {foreach $article->categories as $cat}
                <a href="/category/{$cat->categoryId}" class="badge">{$cat->name|escape}</a>
            {/foreach}
        </div>

        <p class="article-page__lead">{$article->description|escape}</p>

        <div class="article-page__content">
            {$article->text}
        </div>
    </article>

    {if $similar}
        <section class="similar">
            <h2 class="similar__title">Similar articles</h2>
            <div class="cards-grid">
                {foreach $similar as $article}
                    {include file="partials/article_card.tpl" article=$article}
                {/foreach}
            </div>
        </section>
    {/if}
{/block}
