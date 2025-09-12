<div class="modal__overlay" id="modalOverlay" style="display: none;"></div>
<div class="modal" id="contactModal" style="display: none;">
    <div class="modal__content">
        <button class="modal__close" id="modalCloseBtn">×</button>
        <table class="modal__table">
            <tr><th>お名前</th><td id="modalName"></td></tr>
            <tr><th>性別</th><td id="modalGender"></td></tr>
            <tr><th>メールアドレス</th><td id="modalEmail"></td></tr>
            <tr><th>電話番号</th><td id="modalTel"></td></tr>
            <tr><th>住所</th><td id="modalAddress"></td></tr>
            <tr><th>建物名</th><td id="modalBuilding"></td></tr>
            <tr><th>お問い合わせの種類</th><td id="modalCategory"></td></tr>
            <tr><th>お問い合わせ内容</th><td id="modalDetail"></td></tr>
        </table>
        <form method="POST" id="modalDeleteForm">
            @csrf
            @method('DELETE')
            <button type="submit" class="modal__delete">削除</button>
        </form>
    </div>
</div>
