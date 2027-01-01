<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1549 {
public static function run($l0, $l1) {
$l2 = (namespace\__loadI328U($l1));
$l3 = $l2;
$t1 = $l2;
if ($t1 === 0) { goto B4; } elseif ($t1 === 1) { goto B9; } elseif ($t1 === 2) { goto B8; } elseif ($t1 === 3) { goto B4; } elseif ($t1 === 4) { goto B7; } elseif ($t1 === 5) { goto B6; } elseif ($t1 === 6) { goto B5; } else { goto B4; }
B9:
$l3 = 3;
$l2 = 0;
goto B4;
B8:
$l3 = 0;
$l2 = 3;
goto B4;
B7:
$l2 = 1;
$l3 = 1;
goto B4;
B6:
$l2 = 2;
$l3 = 2;
goto B4;
B5:
$l2 = (namespace\__loadI328U($l1 + 1));
$l3 = (namespace\__loadI328U($l1 + 2));
B4:
namespace\__storeI328($l0 + 1, $l3);
namespace\__storeI328($l0, $l2);
}
}
