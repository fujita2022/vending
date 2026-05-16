@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">商品一覧</h1>

<form id="searchForm" style="margin-bottom: 30px;">
    <div style="display: flex; align-items: end; gap: 20px;">
        <div>
            <label for="keyword">商品名</label><br>
            <input
                type="text"
                name="keyword"
                id="keyword"
                value="{{ request('keyword') }}"
                placeholder="商品名を入力"
                style="width: 300px; height: 38px;"
            >
        </div>

        <div>
            <label for="company_id">メーカー名</label><br>
            <select
                name="company_id"
                id="company_id"
                style="width: 200px; height: 38px;"
            >
                <option value="">全て</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="min_price">価格下限</label><br>
            <input type="number" name="min_price" id="min_price" style="width: 120px; height: 38px;">
        </div>
        <div>
            <label for="max_price">価格上限</label><br>
            <input type="number" name="max_price" id="max_price" style="width: 120px; height: 38px;">
        </div>
        <div>
            <label for="min_stock">在庫下限</label><br>
            <input type="number" name="min_stock" id="min_stock" style="width: 120px; height: 38px;">
        </div>
        <div>
            <label for="max_stock">在庫上限</label><br>
            <input type="number" name="max_stock" id="max_stock" style="width: 120px; height: 38px;">
        </div>
        <div>
            <button type="submit" class="btn btn-primary">検索</button>
        </div>
    </div>
</form>

<div style="border: 1px solid #ccc; padding: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
    <h2 style="margin: 0;">商品情報</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary">商品新規登録</a>
</div>

    <table id="productTable" class="table table-striped">
        <thead>
            <tr>
                <th class="sort" data-sort="product_name">商品名</th>
                <th class="sort" data-sort="company_id">メーカー</th>
                <th class="sort" data-sort="price">価格</th>
                <th class="sort" data-sort="stock">在庫</th>
                <th>コメント</th>
                <th>商品画像</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody id="productTableBody">
            @foreach ($products as $product)
            <tr>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->company->company_name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->comment }}</td>
            <td>
                @if ($product->img_path)
                <img src="{{ url($product->img_path) }}" alt="商品画像" width="100">
                @else
                画像なし
                @endif
            </td>
            <td>
                <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm mx-1">詳細</a>
                <button
                    type="button"
                    class="btn btn-danger btn-sm mx-1 delete-btn"
                    data-id="{{ $product->id }}"
                >
                    削除
                </button>
            </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
$(function () {
    let sortColumn = 'id';
    let sortOrder = 'desc';
    $(document).on('click', '.delete-btn', function () {
        if (!confirm('削除してよろしいですか？')) {
            return;
        }
        let button = $(this);
        let productId = button.data('id');

        $.ajax({
            url: `/products/${productId}/delete`,
            type: 'DELETE',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function () {
            button.closest('tr').remove();
        })
        .fail(function () {
            alert('削除に失敗しました');
        });
    });
    console.log('script読み込みOK');
    if ($.fn.tablesorter) {
        $("#productTable").tablesorter();
    }
    $('#searchForm').on('submit', function (e) {
        e.preventDefault();

        console.log('検索ボタン押された');
        console.log($('#searchForm').serialize());

        $.ajax({
            url: @json(route('products.search')),
            type: "GET",
            data: $('#searchForm').serialize() + '&sort_column=' + sortColumn + '&sort_order=' + sortOrder,
            dataType: "json",
        })
        .done(function (data) {
            console.log('検索結果', data);

            let html = '';

            $.each(data.products, function (index, product) {

                let imageHtml = '画像なし';
                if (product.img_path) {
                    imageHtml = `<img src="${product.img_path}" width="100">`;
                }

                let companyName = product.company ? product.company.company_name : '';

                html += `
                <tr>
                    <td>${product.product_name}</td>
                    <td>${companyName}</td>
                    <td>${product.price}</td>
                    <td>${product.stock}</td>
                    <td>${product.comment ?? ''}</td>
                    <td>${imageHtml}</td>
                    <td>
                        <a href="/products/${product.id}" class="btn btn-info btn-sm">詳細</a>
                        <button
                            type="button"
                            class="btn btn-danger btn-sm mx-1 delete-btn"
                            data-id="${product.id}"
                        >
                            削除
                        </button>
                    </td>
                </tr>
                `;
            });
            $('#productTableBody').html(html);
            if ($.fn.tablesorter) {
                $("#productTable").trigger("update");
            }
        })
        .fail(function (xhr) {
            console.log('検索失敗', xhr.responseText);
        });
    });
    $('.sort').on('click', function () {
        let clickedColumn = $(this).data('sort');

        if (sortColumn === clickedColumn) {
            sortOrder = sortOrder === 'asc' ? 'desc' : 'asc';
        } else {
            sortColumn = clickedColumn;
            sortOrder = 'asc';
        }
        $('#searchForm').submit();
    });
});
</script>
@endsection
