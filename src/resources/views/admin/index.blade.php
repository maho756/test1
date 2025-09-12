@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')

<div class="admin__content">
    <div class="admin__heading">
        <h2>Admin</h2>
    </div>

    <form class="admin__filter" method="GET" action="{{ route('admin.index') }}" >
        <input type="text" name="name_or_email" class="admin__input" value="{{ request('name_or_email') }}" placeholder="名前やメールアドレスを入力してください">

        <select name="gender" class="admin__select">
            <option value="" hidden selected disabled>性別</option>
            <option value="all" {{ request('gender') == 'all' ? 'selected' : '' }}>全て</option>
            <option value="1" {{ request('gender') == '1' ? 'selected' : '' }}>男性</option>
            <option value="2" {{ request('gender') == '2' ? 'selected' : '' }}>女性</option>
            <option value="3" {{ request('gender') == '3' ? 'selected' : '' }}>その他</option>
        </select>

        <select name="inquiry_type" class="admin__select">
            <option value="">お問い合わせの種類</option>
            @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('inquiry_type') == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
            </option>
            @endforeach
        </select>

        <input type="date" name="created_at" class="admin__input--date" value="{{ request('created_at') }}">

        <button type="submit" class="admin__button--search">検索</button>
        <a href="{{ route('admin.index') }}" class="admin__button--reset">リセット</a>
    </form>

    <div class="admin__export">
        <form method="GET" action="{{ route('admin.export') }}">
            <input type="hidden" name="name_or_email" value="{{ request('name_or_email') }}">
            <input type="hidden" name="gender" value="{{ request('gender') }}">
            <input type="hidden" name="inquiry_type" value="{{ request('inquiry_type') }}">
            <input type="hidden" name="created_at" value="{{ request('created_at') }}">
            <button class="admin__button--export">エクスポート</button>
        </form>

        <div class="pagination">
            {{ $contacts->appends(request()->query())->links() }}
        </div>
        
    </div>

    <div class="admin__table">
        <table class="admin__table-inner">
            <thead>
                <tr class="admin-table__row">
                    <th class="admin-table__header">お名前</th>
                    <th class="admin-table__header">性別</th>
                    <th class="admin-table__header">メールアドレス</th>
                    <th class="admin-table__header">お問い合わせの種類</th>
                    <th class="admin-table__header"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                <tr class="admin-table__row">
                    <td class="admin-table__item">{{ $contact->last_name }}{{ $contact->first_name }}
                    </td>
                    <td class="admin-table__item">
                        @if ($contact->gender == 1)
                        男性
                        @elseif ($contact->gender == 2)
                        女性
                        @elseif ($contact->gender == 3)
                        その他
                        @endif
                    </td>
                    <td class="admin-table__item">{{ $contact->email }}</td>
                    <td class="admin-table__item">{{ $contact->category->content ?? '―' }}</td>
                    <td class="admin-table__item">
                        <button class="admin__button--detail" data-id="{{ $contact->id }}" data-toggle="modal">詳細</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        
    </div>
</div>


@include('admin.modal')

@section('js')
<script>
    const modal = document.getElementById('contactModal');
    const overlay = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('modalCloseBtn');
    const deleteForm = document.getElementById('modalDeleteForm');

    document.querySelectorAll('.admin__button--detail').forEach(button => {
        button.addEventListener('click', async () => {
            const contactId = button.dataset.id;

            const response = await fetch(`/admin/${contactId}`);
            const data = await response.json();

            document.getElementById('modalName').textContent = data.last_name + ' ' + data.first_name;

            const genderMap = {
                1: '男性',
                2: '女性',
                3: 'その他'
            };

            document.getElementById('modalGender').textContent = genderMap[data.gender] || '―';


            document.getElementById('modalEmail').textContent = data.email;
            document.getElementById('modalTel').textContent = data.tel;
            document.getElementById('modalAddress').textContent = data.address;
            document.getElementById('modalBuilding').textContent = data.building;
            document.getElementById('modalCategory').textContent = data.category?.content || '―';
            document.getElementById('modalDetail').textContent = data.detail;

            deleteForm.action = `/admin/${contactId}`;

            modal.style.display = 'block';
        });
    });

    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
    overlay.addEventListener('click', () => {
        modal.style.display = 'none';
    });
</script>
@endsection


