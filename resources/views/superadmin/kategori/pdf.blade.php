<h1 align="center">Data Kategori</h1>
<h3 align="center">Tanggal : {{ $tanggal }}</h1>
<h3 align="center">Pukul : {{ $jam }}</h1>
<hr>
<table width="100%" border="1px" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width='20' align="center">No</th>
            <th width='20' align="center">Kode Kategori</th>
            <th width='20' align="center">Nama Kategori</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($kategori as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $item->kode_kategori }}</td>
                <td align="center">{{ $item->nama_kategori }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
