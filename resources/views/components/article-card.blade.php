@props(['title', 'author'])

<div {{ $attributes->merge(['class' => 'article-card']) }}>
    <h3 class="article-card__title">{{ $title }}</h3>
    <p class="article-card__author">Par {{ $author }}</p>
    <div class="article-card__content">
        {{ $slot }}
    </div>
</div>