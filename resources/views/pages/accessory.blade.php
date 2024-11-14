<div class="modal fade" id="accessoryModal" tabindex="-1" aria-labelledby="accessoryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="accessoryModalLabel">Kiegészítők szerkesztése</h1>
        <button type="button" class="btn" data-bs-dismiss="modal" aria-label="Close">✕</button>
      </div>
      <div class="modal-body">

        <div class="table-wrapper table-responsive">
          <table class="table table-stripped table-hover">
            <thead>
              <tr>
                <th>
                  <h6>Név (magyarul)</h6>
                </th>
                <th>
                  <h6>Név (angolul)</h6>
                </th>
                <th class="text-center">
                  <h6>Műveletek</h6>
                </th>
              </tr>
              <!-- end table row-->
            </thead>
            <tbody>
              @if (count($Accessories)>0)
                @foreach ($Accessories as $accessory)
                <tr>
                  <td class="text-capitalize">
                    {{ $accessory->name_hun }}
                  </td>
                  <td class="text-capitalize">
                    {{ $accessory->name_eng }}
                  </td>
                  <td>
                    <div class="text-center">
                      @if (!empty($page->accessories()->where("accessory_id",$accessory->id)->first()))
                        <button class="btn btn-danger accessoryActionBtn" data-page-id="{{$page->id}}" data-accessory-id="{{ $accessory->id }}" data-action="remove">
                          Kiegészítő eltávolítása
                        </button>
                      @else
                        <button class="btn primary-btn accessoryActionBtn" data-page-id="{{$page->id}}" data-accessory-id="{{ $accessory->id }}" data-action="add">
                          Kiegészítő hozzáadása
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
                @endforeach
              @else
              <tr>
                <td class="text-center" colspan="3">
                  <i>
                    Nincsenek kiegészítők...
                  </i>
                </td>
              </tr>
              @endif
            </tbody>
          </table>
          <!-- end table -->
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" data-bs-dismiss="modal">Bezár</button>
      </div>
    </div>
  </div>
</div>