@if (isset($categories))
    <p>The following categories can be added:</p>
    @foreach ($categories as $category)
        <ul>
            <li>
                {!! $category->itemCategory->displayName !!}
            </li>
        </ul>
    @endforeach
    <script>
        $(document).ready(function() {
            $('.user-item').removeClass('promptCategory');
            @foreach ($categories as $category)
                $('.user-item.category-' + {{ $category->item_category_id }}).addClass('promptCategory');
            @endforeach

            categoryHide();
        });

        function categoryHide() {
            console.log('hiding category...');
            $('.user-item').not('.promptCategory').addClass('hide');
        }
    </script>
@else
    <script>
        $(document).ready(function() {
            $('.user-item').addClass('promptCategory');
        });
    </script>
@endif
