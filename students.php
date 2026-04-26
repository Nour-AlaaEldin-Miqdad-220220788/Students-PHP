<?php
$student = [
    ["name" => "نور علاء", "grade" => 84, "age" => 20],
    ["name" => "رهف محمد", "grade" => 88, "age" => 21],
    ["name" => "علا ساهر", "grade" => 75, "age" => 22],
    ["name" => "بيان احمد", "grade" => 62, "age" => 19],
    ["name" => "عمرو محمد", "grade" => 99, "age" => 23],
    ["name" => "محمد خالد", "grade" => 55, "age" => 18],
    ["name" => "ايمان بحر", "grade" => 40, "age" => 24],
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز"; 
    } elseif ($grade >= 80) {
        return "جيد جداً"; 
    } elseif ($grade >= 70) {
        return "جيد"; 
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب"; 
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جدول عرض بيانات الطلاب</title>
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f4f7f6; padding: 30px; }
        table { width: 85%; margin: auto; border-collapse: collapse; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        th, td { padding: 15px; border: 1px solid #eee; text-align: center; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .stats-box { width: 85%; margin: 25px auto; padding: 20px; background: #fff; border-right: 5px solid #c0392b; }
    </style>
</head>
<body>

    <h2 style="text-align: center;">جدول نتائج الطلاب</h2>

    <table>
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>العمر</th>
                <th>الدرجة</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($student as $s): ?>
            <tr>
                <td><?php echo $s["name"]; ?></td> 
                <td><?php echo $s["age"]; ?></td>
                <td><?php echo $s["grade"]; ?></td>
                <td><?php echo calculateStatus($s["grade"]); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="stats-box">
        <h3 style="color: #c0392b; font-size: 28px; font-weight: bold; border-bottom: 2px solid #c0392b; display: inline-block;">الإحصائيات:</h3>
        
        <?php
            $totalgrades = 0;
            $successCount = 0;
            $maxgrade = 0;
            $mingrade = 100;
            $count = count($student);

            foreach ($student as $s) {
                $g = $s['grade'];
                $totalgrades += $g;
                
                if ($g >= 60) { $successCount++; }
                if ($g > $maxgrade) {
                     $maxgrade = $g; 
                     }
                if ($g < $mingrade) {
                     $mingrade = $g;
                      }
            }
           if ($count > 0) {
                  $average = $totalgrades / $count;
                } 
                else {  
                $average = 0;
               }
        ?>

        <p><strong>أعلى درجة:</strong> 
        <?php echo $maxgrade; ?></p>   
        <p><strong>أقل درجة:</strong>
        <?php echo $mingrade; ?></p>
        <p><strong>المعدل:</strong> 
        <?php echo number_format($average, 2); ?></p>
        <p><strong>عدد الطلاب الناجحين:</strong>
         <?php echo $successCount; ?></p>
    </div>

</body>
</html>