<!-- Modal Delete-->
<div class="modal fade" id="modalBarangDelete{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus {{ $title }} ?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">
                Kode Kategori
            </div>
            <div class="col-6">
                :
                <span class="badge badge-light">
                    {{ $item->kategori->nama_kategori }}
                </span>
            </div>
        </div>


        <div class="row">
            <div class="col-6">
                Kode Barang
            </div>
            <div class="col-6">
                :
                <span class="badge badge-light">
                    {{ $item->kode_barang }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                Nama Barang
            </div>
            <div class="col-6">
                :
                <span class="badge badge-primary">
                    {{ $item->nama_barang }}
                </span>
            </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i>
            Tutup
        </button>
        <form action="{{ route('barangDelete', $item->id) }}" method="post">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i>
                Hapus
            </button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal Show-->
<div class="modal fade" id="modalBarangShow{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="exampleModalLabel">Detail {{ $title }} </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">
                Kode Barang
            </div>
            <div class="col-6">
                : {{ $item->kode_barang }}
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                Nama Kategori
            </div>
            <div class="col-6">
                :
                <span class="badge badge-primary">
                    {{ $item->kategori->nama_kategori }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                Nama Barang
            </div>
            <div class="col-6">
                :
                <span class="badge badge-primary">
                    {{ $item->nama_barang }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                Jumlah Barang
            </div>
            <div class="col-6">
                :
                <span class="badge badge-primary">
                    {{ $item->jumlah_barang }}
                </span>
            </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
            <i class="fas fa-times"></i>
            Tutup
        </button>
      </div>
    </div>
  </div>
</div>
