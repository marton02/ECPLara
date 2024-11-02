<div class="modal fade" id="carouselModal" tabindex="-1" aria-labelledby="carouselModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="carouselModalLabel">Képkörhinta szerkesztése</h1>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">✕</button>
      </div>
      <div class="modal-body">
        <form action="{{ route('carousel.store') }}" enctype="multipart/form-data" method="post">
          @csrf
          <input type="hidden" name="page_id" value="{{$page->id}}">
          <div class="row mb-3">
              <div class="col-12 col-sm-6 col-md-10">
                      <label for="newImage">Új kép feltöltése (egyszerre több is lehetséges)</label>
                      <input type="file" name="photos[]" multiple id="newImage" class="form-control" accept=".png,.jpg,.jpeg,.webp">
              </div>
              <div class="col-12 col-sm-6 col-md-2 align-content-end">
                  <button type="submit" class="btn primary-btn">Feltöltés</button>
              </div>
          </div>
        </form>
        <div class="row justify-center">
            @foreach ($page->carousels as $carousel)
                <div class="col-12 col-sm-6 col-md-4 mb-3">
                    <div class="carousel_edit_container" style="background-image: url({{ Storage::url($carousel->file) }});">
                        <button type="button" class="btn primary-btn delBtn" data-img-id="{{ $carousel->id }}">Törlés</button>
                    </div>
                </div>
            @endforeach
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Bezár</button>
      </div>
    </div>
  </div>
</div>