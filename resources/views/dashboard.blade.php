@extends('layout.index');
@section('content')

<table id="default-table">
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
                    Nama
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th data-type="date" data-format="YYYY/DD/MM">
                <span class="flex items-center">
                    Pinjaman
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
            {{-- <th>
                <span class="flex items-center">
                    Total Angsuran Pokok
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th>
                <span class="flex items-center">
                    Tanggal Real
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th>
                <span class="flex items-center">
                    Tanggal Jatuh Tempo
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th>
            <th>
                <span class="flex items-center">
                    Hari JT
                    <svg class="w-4 h-4 ms-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m8 15 4 4 4-4m0-6-4-4-4 4"/>
                    </svg>
                </span>
            </th> --}}
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class=""></td>
            <td class=""></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>

        </tr>

    </tbody>
</table>


<script>

document.addEventListener("DOMContentLoaded", function() {

// console.log(reqData.data)
const customData = {
    "headings": [
        "#",
        "Nama Nasabah",
        "Total Pinjaman",
        "Total Angsuran Pokok",
        "Hp",
        "t_real",
        "Hari JT",
        "JT",

    ],
//     "data": [
//         [
//             "Flowbite",
//             "Bergside",
//             "05/23/2023",
//         ],
//         [
//             "Next.js",
//             "Vercel",
//             "03/12/2024",
//     ]
// ]
};

    const dataTable = new DataTable("#default-table", {
        data:customData,
        searchable: true,
    })
    let addNewColumn = function() {
        let columnData = "/api/data"

    fetch(columnData)
    .then(response => response.json())
    .then(datas =>{
//         let newData = [
//     {
//         "No": "Cell 1",
//         "Nama": "Cell 2",
//         "Pinjaman": "Cell 3",
//         // "Heading 4": "Cell 4",
//     },
//     {
//         "No": "Cell 5",
//         "Nama": "Cell 6",
//         "Pinjaman": "Cell 7",
//         // "Heading 4": "Cell 8",
//     }
// ];


    // datas.forEach(element => {

    // });
    console.log(datas["data"])
    dataTable.insert(datas["data"]);
    // console.log(datas["data"][0].jt)
}
)
}
// let newRow = ["Cell 1", "Cell 2", "Cell 3"]
addNewColumn()
// dataTable.insert(newRow);

})

</script>
@endsection
