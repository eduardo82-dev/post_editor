{if $totalPages > 1}
<nav class="pagination">
    {if $currentPage > 1}
        <a href="?sort={$sort}&page={$currentPage - 1}" class="pagination__link">&laquo; Prev</a>
    {/if}

    {for $p = 1 to $totalPages}
        {if $p == $currentPage}
            <span class="pagination__link pagination__link--active">{$p}</span>
        {else}
            <a href="?sort={$sort}&page={$p}" class="pagination__link">{$p}</a>
        {/if}
    {/for}

    {if $currentPage < $totalPages}
        <a href="?sort={$sort}&page={$currentPage + 1}" class="pagination__link">Next &raquo;</a>
    {/if}
</nav>
{/if}
