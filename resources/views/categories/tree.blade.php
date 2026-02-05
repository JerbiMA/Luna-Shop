<ul>
    @foreach ($categories as $category)
        <li>
            {{ $category->name }}
            @if ($category->children)
                @include('categories.tree', ['categories' => $category->children])
            @endif
        </li>
    @endforeach
</ul>