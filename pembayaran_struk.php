<?php
session_start();
    include "koneksi.php";
    $id = $_GET['id'];
    if (isset($_SESSION['user']['level'])) {
    $where =" WHERE id_pembayaran = $id";
    }else{
    $where = " WHERE id_pembayaran = $id and pembayaran.id_pelanggan=" . $_SESSION['user']['id_pelanggan'];
    }
            
  $query = mysqli_query($koneksi, "SELECT*FROM pembayaran left join petugas on petugas.id_petugas = pembayaran.id_petugas left join pelanggan on pelanggan.id_pelanggan = pembayaran.id_pelanggan $where");
 
$data = mysqli_fetch_array($query);
    ?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="struk.css">
    </head>
    <body>

        <div class = "invoice-wrapper" id = "print-area">
            <div class = "invoice">
                <div class = "invoice-container">
                    <div class = "invoice-head">
                        <div class = "invoice-head-top">
                            <div class = "invoice-head-top-left text-start">
                            <a href="index.php"><img style="height: 50px; width: 200px; " src="newlogo.png" alt="Logo" ></a>
                            </div>
                            <div class = "invoice-head-top-right text-end">
                                <h3 style="color: #435ebe; font-family:poppins; font-size:20px;">Cetak Struk Pembayaran Laundry</h3>
                            </div>
                        </div>
                    

                        <div class = "hr"></div>
                        <div class = "invoice-head-middle">
                            <div class = "invoice-head-middle-left text-start">
                                <p><span class = "text-bold">Date</span>: <?php echo $data['tgl_bayar'];?></p>
                            </div>
                            <div class = "invoice-head-middle-right text-end">
                                <p><spanf class = "text-bold">Id. Pelanggan :  </span> <?php echo $data['id_pelanggan']?></p>
                            </div>
                        </div>
                        <div class = "hr"></div>
                        <div class = "invoice-head-bottom">
                            <div class = "invoice-head-bottom-left">
                                <ul>
                        
                                    <li>Nama :</li>
                                    <li>Customer :</li>
                                    <li>Alamat :</li>
                                </ul>
                            </div>
                            <div class = "invoice-head-bottom-right">
                                <ul class = "text-end">
                                    
                                    <li><?php echo $data['nama_pelanggan'];?></li>
                                    <li>Umum</li>
                                    <li><?php echo $data['alamat'];?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class = "overflow-view">
                        <div class = "invoice-body">
                            <table>
                                <thead>
                                    <tr>
                                        <td class = "text-bold">No</td>
                                        <td class = "text-bold">Barang Cucian</td>
                                        <td class = "text-bold">Jumlah</td>
                                        <td class = "text-bold">Diskon</td>
                                        <td class = "text-bold">Harga</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td><?php echo $data['jenis_barang']?></td>
                                        <td>1</td>
                                        <td><?php echo number_format($data['diskon']);?></td>
                                        <td class = "text-end">Rp. <?php echo number_format($data['jumlah_bayar']);?></td>
                                    </tr>
                                   
                                    <!-- <tr>
                                        <td colspan="4">10</td>
                                        <td>$500.00</td>
                                    </tr> -->
                                </tbody>
                            </table>
                            <div class = "invoice-body-bottom">
                                    <div class = "invoice-body-info-item">
                                    <div class = "info-item-td text-end text-bold">Total:</div>
                                    <div class = "info-item-td text-end">Rp. <?php echo number_format($data['jumlah_bayar']);?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class = "invoice-foot text-center">
                        <p><span class = "text-bold text-center">NOTE:&nbsp;</span>This is computer generated receipt and does not require physical signature.</p>

                        <div class = "invoice-btns">
                            <button type = "button" class = "invoice-btn" onclick="printInvoice()">
                                <span>
                                    <i class="fa-solid fa-print"></i>
                                </span>
                                <span>Print</span>
                            </button>
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src = "struk.js"></script>
    </body>
</html>