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
<table id="tashrifTable">
    <thead>
        <tr>
            <th>الضمير</th>
            <th onclick="copyColumn(7)">فعل ماضى</th>
            <th onclick="copyColumn(6)">فعل مضارع</th>
            <th onclick="copyColumn(5)">فعل مضارع منصوب</th>
            <th onclick="copyColumn(4)">فعل مضارع مجزوم</th>
            <th onclick="copyColumn(3)">فعل مضارع مجهول</th>
            <th onclick="copyColumn(2)">فعل مضارع المؤكد الثقيل</th>
            <th onclick="copyColumn(1)">فعل ماضى مجهول</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($result as $row): ?>
        <tr>
            <td><?= $row['dhamir'] ?></td>
            <td><?= $row['فعل ماضى'] ?></td>
            <td><?= $row['فعل مضارع'] ?></td>
            <td><?= $row['فعل مضارع منصوب'] ?></td>
            <td><?= $row['فعل مضارع مجزوم'] ?></td>
            <td><?= $row['فعل مضارع مجهول'] ?></td>
            <td><?= $row['فعل مضارع المؤكد الثقيل'] ?></td>
            <td><?= $row['فعل ماضى مجهول'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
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
