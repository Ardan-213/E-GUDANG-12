<h1 align="center">Data Barang</h1>
<h3 align="center">Tanggal : {{ $tanggal }}</h1>
<h3 align="center">Pukul : {{ $jam }}</h1>
<hr>
<table width="100%" border="1px" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width='20' align="center">No</th>
            <th width='20' align="center">Kode Barang</th>
            <th width='20' align="center">Nama Kategori</th>
            <th width='20' align="center">Nama Barang</th>
            <th width='20' align="center">Jumlah Barang</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($barang as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $item->kode_barang }}</td>
                <td align="center">{{ $item->kategori->nama_kategori }}</td>
                <td align="center">{{ $item->nama_barang }}</td>
                <td align="center">{{ $item->jumlah_barang }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
