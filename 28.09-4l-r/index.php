<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            color: white;
            background-color: black;
        }
    </style>
</head>

<body>
    <?php
    // $arr = [1, 2, 3, 4, 5];
    // $arr1 = array(1, 2, 3, 4, 5);
    // $arr[1] = 4;
    // // echo $arr[1];
    // // var_dump($arr);
    // print_r($arr);
    // $person = [
    //     "name" => "rodion",
    //     "city" => [
    //         "adress" => "123",
    //         "code" => [
    //             "home" => [
    //                 "house_n" => 12,
    //                 "flat_n" => 321
    //             ]

    //         ]
    //     ]
    // ];
    // $person["surname"] = "this is surname";
    // // unset($person[""]);
    // print_r($person["city"]["code"]["home"]["house_n"]);
    // методы функции для работы с arr
    // $arr = [1, 2, 3];
    // array_unshift($arr, 0);
    // array_push($arr, 4);
    // array_pop($arr);
    // array_shift($arr);
    // print_r($arr);
    // array_unshift($person, "developer")
    // слияние массивов
    // $arr1 = [1, 2, 3, 4];
    // $arr2 = [5, 6, 7, 8];
    // $arr3 = array_merge($arr1, $arr2);
    // // print_r($arr3);
    // $arr_ch = array_chunk($arr2, 2);
    // print_r($arr_ch);
    // print_r(array_slice($arr1, 2, 2)) // 1-массив, 2-индекс с которого будет браться, 2-кол-во элементов которое будет браться 
    // $arr = [1, 2, 3, 4, 5];
    // // array_splice($arr, 1, 2, ["a", "b", "c"]); // 1-массив, 2-индекс с которого будет удаляться, 3-кол-во элементов которые будут удаляться 
    // // print_r($arr);
    // $data = in_array(2, $arr, false);
    // var_dump($data);
    // $arr = [
    //     "a" => "red"
    // ];
    // echo array_search("red", $arr)
    // удаление дубликатов
    // $arr = [1, 2, 3, 2];
    // $d = array_unique($arr, 2);
    // print_r($d);
    // переворачивают массив
    // $arr = [1, 2, 3, 4, 5];
    // print_r(array_reverse($arr));
    // подсчёт элементов
    // $arr = [1, 2, 3, 4, 5, 6, 7, 8];
    // $c = count($arr);
    // // echo $c;
    // $a = 0;
    // do {
    //     echo $a . "</br>";
    //     $a++;
    // } while ($a <= 100);
    // $sum = 0;
    // for ($i = 1; $i <= 20; $i++) {
    //     if ($i % 2 == 0) {
    //         $sum = $sum + $i;
    //     }
    // };
    // echo $sum;

    $arr = [1, 2, 3, 4, "hello", 6, 7, 8];
    foreach ($arr as $i => $arr) {
        echo $i;
    }

    ?>
</body>

</html>