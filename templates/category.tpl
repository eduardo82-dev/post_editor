{extends file="index.tpl"}

{block name="title"}{$category->name|escape} — PostEditor{/block}

{block name="content"}
    <div class="category-page">
        <h1 class="category-page__title">{$category->name|escape}</h1>
        <p class="category-page__description">{$category->description|escape}</p>

        <div class="sort-bar">
            <span>Sort by:</span>
            <a href="?sort=date" class="sort-bar__link{if $sort === 'date'} sort-bar__link--active{/if}">Date</a>
            <a href="?sort=views" class="sort-bar__link{if $sort === 'views'} sort-bar__link--active{/if}">Views</a>
        </div>

        <div class="cards-grid">
            {foreach $articles as $article}
                {include file="partials/article_card.tpl" article=$article}
            {/foreach}
        </div>

        {include file="partials/pagination.tpl"
            currentPage=$currentPage
            totalPages=$totalPages
            sort=$sort}
    </div>
{/block}
