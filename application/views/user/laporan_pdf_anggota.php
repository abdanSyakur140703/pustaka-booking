<!DOCTYPE html>
<html>
    <head>
        <title>
        </title>
    </head>
    <body>
        <style type="text/css">
            .table-data{
                width: 100px;
                border-collapse: collapse
            }

            .table-data tr th,
            .table-data tr td{
                border:1 px solid black;
                font-size:11 pt;
                padding: 10px 10px 10px 10px;
            }
        </style>
        <h3>
            <center>Laporan Data Buku Perpustakaan Online</center>
        </h3>
        <br>
        <table class="table-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Member Sejak</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                 $i = 1;
                 foreach ($anggota as $a) {
                     ?>
                     <tr>
                         <th scope="row"><?= $i++; ?></th>
                         <td><?= $a['nama']; ?></td>
                         <td><?= $a['email']; ?></td>
                         <td><?= date('d F Y', $a['tanggal_input']); ?></td>
                        </tr>
                        <?php
                    }
                ?>
            </tbody>
        </table>
    </body>
</html>