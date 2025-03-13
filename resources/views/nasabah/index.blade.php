@extends('layout.index')
@section('content')

<section class="mb-2">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
          <li class="inline-flex items-center">
            <a href="#" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
              {{-- <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
              </svg> --}}
              Halaman ini merupakan data list nasabah yang melakukan pinjaman kredit
            </a>
          </li>

        </ol>
      </nav>


</section>
<table id="default-table" class="w-screen">
    <thead class="text-xs text-gray-700 uppercase bg-gray-500 dark:text-gray-400">
                <tr>
            <th>
                <span class="flex items-center">
                    No
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th>
                <span class="flex items-center">
                    Nama Nasabah
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th data-type="date" data-format="YYYY/DD/MM">
                <span class="flex items-center">
                    No Hp
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th data-type="date" data-format="YYYY/DD/MM">
                <span class="flex items-center">
                    jt
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>

        </tr>
    </thead>
    <tbody>
        <tr>
            <td class=""></td>
            <td class=""></td>
            <td></td>
            <td></td>
            <td></td>
            {{-- <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td> --}}
            {{-- <td></td> --}}

        </tr>

    </tbody>
</table>
<script>
    document.addEventListener("DOMContentLoaded",function(){
        // $dataSend[] = [
        //                 "#"        => $no ,
        //                 "Kode"=>$data[$k]->kd_cust,
        //                 "NamaNasabah"=>$data[$k]->nama_customer,
        //                 "Hp"=>$telp,
        //                 "action"    => ""
        //                 ];

        const customData = {
    "headings": [
        "#",
        "kode",
        "NamaNasabah",
        "Hp",
        "action",
        // "JTs",

    ],
};
    const dataTable = new DataTable("#default-table", {
        data:customData,
        searchable: true,
        sortable: true, // enable or disable sorting
        // numeric: true, // enable or disable numeric sorting
        })

        let addNewColumn = function() {
        let columnData = "/api/nasabah?opt=kredit"

    fetch(columnData)
    .then(response => response.json())
    .then(datas =>{
        let dataRealisasi = 0;
        let dataAngsuranPokok = 0;
        let no =0;
            for(k = 0; k<datas['data'].length;k++){
                datas["data"][k].action += `<a href='/notify/update/${datas['data'][k].kode}' onclick='event.preventDefault();alert("fitur belum tersedia")' class='disabled p-2 block text-center bg-green-500 font-semibold rounded-lg hover:bg-blue-300 text-white' on>Edit</a>`
                no+=1;
            }


dataTable.insert(datas["data"]);
}
)
}



addNewColumn()


    })
</script>
@endsection
