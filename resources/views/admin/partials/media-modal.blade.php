<dialog class="modal" id="media-modal" data-url="{{ route('admin.media.index') }}" data-upload="{{ route('admin.media.store') }}" aria-labelledby="media-modal-title">
  <div class="modal-head">
    <h2 id="media-modal-title">انتخاب از رسانه</h2>
    <div class="row">
      <label class="btn sm primary">
        آپلود
        <input type="file" id="media-modal-upload" accept="image/*,.svg,video/mp4" multiple hidden>
      </label>
      <button type="button" class="btn sm" id="media-modal-close">بستن</button>
    </div>
  </div>
  <div class="modal-body">
    <div class="media-grid" id="media-modal-grid"></div>
    <div class="row" style="justify-content:center;margin-top:16px">
      <button type="button" class="btn sm" id="media-modal-more" hidden>بیشتر</button>
    </div>
  </div>
</dialog>
