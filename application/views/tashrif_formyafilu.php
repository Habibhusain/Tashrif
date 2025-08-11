<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جدول التصريف</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            text-align: center;
            font-family: 'LPMQ Isep Misbah', Arial, sans-serif;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            cursor: pointer;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>جدول التصريف</h2>

<form action="<?= site_url('tashrif/hasil') ?>" method="post" style="text-align:center; margin-bottom:20px;">
    <input type="text" name="kata" value="<?= htmlspecialchars($kata) ?>" placeholder="Masukkan kata (3 huruf)">
    <button type="submit">Tashrifkan</button>
</form>

<?php if (!empty($result)): ?>
<table border="1">
    <tr>
        <th>الضمير</th>
        <th>فعل ماضى</th>
        <th>فعل مضارع</th>
        <th>فعل مضارع منصوب</th>
        <th>فعل مضارع مجزوم</th>
        <th>فعل مضارع مجهول</th>
        <th>فعل مضارع المؤكد الثقيل</th>
        <th>فعل ماضى مجهول</th>
    </tr>
    <?php foreach($result as $row): ?>
    <tr>
        <td><?= $row['dhomir'] ?></td>
        <td><?= $row['madhi'] ?></td>
        <td><?= $row['mudhori'] ?></td>
        <td><?= $row['mansub'] ?></td>
        <td><?= $row['majzum'] ?></td>
        <td><?= $row['majhul'] ?></td>
        <td><?= $row['muakkad'] ?></td>
        <td><?= $row['madhi_majhul'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>


<script>
function copyColumn(index) {
    const table = document.getElementById("tashrifTable");
    let textToCopy = "";
    for (let i = 1; i < table.rows.length; i++) {
        textToCopy += table.rows[i].cells[index].innerText.trim() + "\n";
    }
    navigator.clipboard.writeText(textToCopy.trim()).then(() => {
        alert("Kolom berhasil disalin!");
    }).catch(() => {
        alert("Gagal menyalin teks.");
    });
}
</script>

</body>
</html>
