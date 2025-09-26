<?php
include "Form.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Produk</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 30px auto;
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
        }
        td {
            padding: 8px;
        }
        input[type="text"], input[type="password"], textarea, select {
            width: 95%;
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background: #28a745;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<?php
$form = new Form("proses.php", "Simpan Data");

// Tambahkan field sesuai tugas
$form->addText("nama", "Nama Produk");
$form->addPassword("password", "Password Admin");
$form->addRadio("jenis", "Jenis Produk", array("barang"=>"Barang", "jasa"=>"Jasa"));
$form->addCheckbox("fitur", "Fitur Tambahan", array(
    "garansi"=>"Garansi", 
    "gratis_ongkir"=>"Gratis Ongkir", 
    "asuransi"=>"Asuransi"
));
$form->addSelect("kategori", "Kategori", array(
    "elektronik"=>"Elektronik", 
    "fashion"=>"Fashion", 
    "makanan"=>"Makanan"
));
$form->addTextarea("deskripsi", "Deskripsi Produk");

$form->displayForm();
?>

</body>
</html>
