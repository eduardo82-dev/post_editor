{extends file="index.tpl"}

{block name="title"}PostEditor — Blog{/block}

{block name="content"}
    {foreach $sections as $section}
        <section class="category-section">
            <div class="category-section__header">
                <h2 class="category-section__title">{$section.category->name|escape}</h2>
                <a href="/category/{$section.category->categoryId}" class="btn">All articles</a>
            </div>
            <p class="category-section__description">{$section.category->description|escape}</p>

            <div class="cards-grid">
                {foreach $section.articles as $article}
                    {include file="partials/article_card.tpl" article=$article}
                {/foreach}
            </div>
        </section>
    {/foreach}
{/block}
