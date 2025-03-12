@extends('layout.index');
@section('content')


<!-- Breadcrumb -->
<section class="mb-2">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
          <li class="inline-flex items-center">
            <a href="#" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
              <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
              </svg>
              Dashboard
            </a>
          </li>

        </ol>
      </nav>


</section>
<section class="w-full">


    <div class="grid grid-cols-1 md:grid-cols-3 gap-1 mb-4 w-full">
        <div class="text-center  h-full w-full p-12 rounded-lg bg-gray-900 ">
           <p class="mb-2 text-3xl text-white font-extrabold realisasi">

           </p>
           <p class="text-red-500 text-lg">Total Pinjaman Keluar</p>
        </div>
        <div class="text-center  h-full w-full p-12 rounded-lg bg-gray-900 ">
            <p class="mb-2 text-3xl text-white font-extrabold ang_pokok">

            </p>
            <p class="text-green-400 text-lg">Total Angsuran Pokok (in)</p>
         </div>
         <div class="text-center  h-full w-full p-12 rounded-lg bg-gray-900 ">
            <p class="mb-2 text-3xl text-white font-extrabold jml">

            </p>
            <p class="text-orange-400 text-lg">Total Debitur</p>
         </div>

     </div>
        <div class="w-full p-2  text-center  rounded-xl bg-gray-100 ">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-1 mb-4 w-full">
                <div class="text-center rounded-lg mb-3 md:mb-0 ">
                    <p class="text-gray-800 font-light text-sm mb-3">Kirim Notifikasi untuk nasabah jatuh tempo 1 hari lagi</p>
                    <a href='' id="1" class='p-2 px-6 sendByDay  justify-center text-sm text-center bg-green-500 font-semibold rounded-lg hover:bg-green-300 text-white'>Send</a>
                </div>
                <div class="text-center rounded-lg mb-3 md:mb-0 ">
                    <p class="text-gray-800 font-light text-sm mb-3">Kirim Notifikasi untuk nasabah jatuh tempo 2 hari lagi</p>
                    <a href='' id="2"  class='p-2 px-6  sendByTwoDays justify-center text-sm text-center bg-green-500 font-semibold rounded-lg hover:bg-green-300 text-white'>Send</a>
                </div>
                 <div class="text-center rounded-lg ">
                    <p class="text-gray-800 font-light text-sm mb-3">Kirim Notifikasi untuk nasabah jatuh tempo 3 hari lagi</p>
                    <a href='' id="3"  class='p-2 px-6 sendByThreeDays  justify-center text-sm text-center bg-green-500 font-semibold rounded-lg hover:bg-green-300 text-white'>Send</a>
                </div>

             </div>
        </div>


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
                <td></td>
                {{-- <td></td> --}}

            </tr>

        </tbody>
    </table>
</section>


<script>

document.addEventListener("DOMContentLoaded", function() {
$('.sendByDay').click(function (e) {
    e.preventDefault();
    let id = $('.sendByDay').attr('id')

          Swal.fire({
            title: 'Kirim Notifikasi ? ',
            text: "Mengirim kepada nasabah yang jatuh tempo 1 Hari Lagi",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Kirim',
        //   closeOnConfirm: false,
        //   closeOnCancel: false
          }).then((result) => {
          if (result.isConfirmed) {
              $.ajax({
                  type: 'GET',
                  url: '/notifybyday',
                //   headers: {'x-csrf-token': $('meta[name="csrf-token"]').attr('content')},
                  data: {day:id},
                  beforeSend: function() {
                    Swal.fire({
                title: 'Mohon Menunggu',
                html: 'Sedang Mengirim Notifikasi Kepada Nasabah yang bersangkutan',
                allowOutsideClick: false,
                showCancelButton: false,
                showConfirmButton: false,

                onBeforeOpen: () => {
                    Swal.showLoading()
                        },
                    });
                },
                  success: function(response) {
                  Swal.fire({
                  icon: 'success',
                  title: 'Notification Sent',
                  showConfirmButton: false
                    });
                    console.log(response)
                  }
              });
          }
          })
      })
$('.sendByTwoDays').click(function (e) {
    e.preventDefault();
    let id = $('.sendByTwoDays').attr('id')

        //   var id =  $(this).data('id');
          Swal.fire({
          title: 'Kirim Notifikasi ?',
          text: "Mengirim kepada nasabah yang jatuh tempo 2 Hari Lagi",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Kirim',
        //   closeOnConfirm: false,
        //   closeOnCancel: false
          }).then((result) => {
          if (result.isConfirmed) {
              $.ajax({
                  type: 'GET',
                  url: '/notifybyday',
                //   headers: {'x-csrf-token': $('meta[name="csrf-token"]').attr('content')},
                  data: {day:id},
                  dataType:'json',
                  beforeSend: function() {
                    Swal.fire({
                title: 'Mohon Menunggu',
                html: 'Sedang Mengirim Notifikasi Kepada Nasabah yang bersangkutan',
                allowOutsideClick: false,
                showCancelButton: false,
                showConfirmButton: false,

                onBeforeOpen: () => {
                    Swal.showLoading()
                        },
                    });
                },
                  success: function(response) {
                  Swal.fire({
                  icon: 'success',
                  title: 'Notification Sent',
                  showConfirmButton: false
                    });
                    console.log(response)
                  }
              });
          }
          })
      })
$('.sendByThreeDays').click(function (e) {
    e.preventDefault();
           let id = $('.sendByThreeDays').attr('id')
        //   var id =  $(this).data('id');
          Swal.fire({
          title: 'Kirim Notifikasi ? ',
          text: "Mengirim kepada nasabah yang jatuh tempo 3 Hari Lagi",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Kirim',
        //   closeOnConfirm: false,
        //   closeOnCancel: false
          }).then((result) => {
          if (result.isConfirmed) {
              $.ajax({
                  type: 'GET',
                  url: '/notifybyday',
                //   headers: {'x-csrf-token': $('meta[name="csrf-token"]').attr('content')},
                  data: {day:id},
                  beforeSend: function() {
                    Swal.fire({
                title: 'Mohon Menunggu',
                html: 'Sedang Mengirim Notifikasi Kepada Nasabah yang bersangkutan',
                allowOutsideClick: false,
                showCancelButton: false,
                showConfirmButton: false,

                onBeforeOpen: () => {
                    Swal.showLoading()
                        },
                    });
                },
                  success: function(response) {
                  Swal.fire({
                  icon: 'success',
                  title: 'Notification Sent',
                  showConfirmButton: false
                    });
                    console.log(response)
                  }
              });
          }
          })
      })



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
        "action",
        // "JTs",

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
        sortable: true, // enable or disable sorting
        numeric: true, // enable or disable numeric sorting
    })
    let addNewColumn = function() {
        let columnData = "/api/data"

    fetch(columnData)
    .then(response => response.json())
    .then(datas =>{
        let dataRealisasi = 0;
        let dataAngsuranPokok = 0;
        let no =0;
            for(k = 0; k<datas['data'].length;k++){
                dataRealisasi += datas['data'][k].realisasi
                dataAngsuranPokok += datas['data'][k].ang_pokok;
                datas["data"][k].action += `<a href='/notify/${datas['data'][k].kd_cust}' onclick='event.preventDefault();  const xhttp = new XMLHttpRequest();xhttp.open("GET", "/notify/${datas['data'][k].kd_cust}", true); xhttp.send();alert("Notification Sent !")' class='p-2 block text-center bg-green-500 font-semibold rounded-lg hover:bg-green-300 text-white' on>Send</a>`
                no+=1;


            }
            $('.realisasi').text(dataRealisasi.toLocaleString("id-ID", {style:"currency", currency:"IDR",maximumFractionDigits:0}));
            $('.ang_pokok').text(dataAngsuranPokok.toLocaleString("id-ID", {style:"currency", currency:"IDR",maximumFractionDigits:0}));
            $('.jml').text(no);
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
dataTable.insert(datas["data"]);
}
)
}



addNewColumn()
// $('#sendManual').click(function (e) {
//     e.preventDefault();
//     console.log("success")
// });

})
</script>
@endsection
