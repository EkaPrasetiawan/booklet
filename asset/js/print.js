function createDocument(data) {
  return `
    <div class="doc">
        <div class="inner">
            <table class="main-table">
                <tr>
                    <td class="logo">
                        <img src="../asset/logo1.png" alt="logo"/>
                    </td>
                    <td class="title">
                        <div class="header">
                            <div class="title-main">
                                <b>SURAT SERAH TERIMA BOOKLET</b>
                            </div>
                            <div class="header-number">
                                NO : ${data.kode_pengambilan}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <table class="info-table">
                <tr>
                    <td><b>Tanggal :</b> ${data.tanggal_pengambilan}</td>
                </tr>
                <tr>
                    <td><b>PIC :</b> ${data.pic}</td>
                </tr>
            </table>

            <div class="content">
                Telah Diserahkan Sebanyak ${data.total} Eksemplar Booklet Water Kingdom<br>
                dengan nomor :<br>
                ${formatNomorBooklet(data.nomor_booklet)}
            </div>

            <table class="ttd">
                <tr>
                    <td>Diserahkan Oleh :</td>
                    <td>Mengetahui :</td>
                    <td>Diterima Oleh :</td>
                </tr>
                <tr class="space">
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>
    `;
}

function renderPrint() {
  const container = document.getElementById("printArea");

  // DUPLIKASI 2X (ATAS & BAWAH)
  container.innerHTML = `
        <div class="page">
            ${createDocument(data)}
            <hr class="cut-line">
            ${createDocument(data)}
        </div>
    `;

  window.print();
}

renderPrint();

function formatNomorBooklet(nomor) {
  if (!nomor) return "-";

  return nomor
    .split(",") // pisahkan berdasarkan koma
    .map((n) => n.trim()) // hapus spasi
    .map((n) => `<div>${n}</div>`) // bungkus per baris
    .join("");
}
