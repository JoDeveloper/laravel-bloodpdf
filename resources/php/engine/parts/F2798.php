<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2798 {
public static function run($l0) {
$l1 = (namespace\__loadI328U($l0));
$t1 = ($l1 + 4294967275) & 0xFFFFFFFF;
if ($t1 === 0) { goto B6; } elseif ($t1 === 1) { goto B5; } elseif ($t1 === 2) { goto B4; } elseif ($t1 === 3) { goto B3; } elseif ($t1 === 4) { goto B2; } else { goto B7; }
B7:
$t2 = ($l1 + 4294967290) & 0xFFFFFFFF;
if ($t2 === 0) { goto B14; } elseif ($t2 === 1) { goto B13; } else { goto B1; }
B14:
$t3 = namespace\__loadI32($l0 + 16);
$t4 = namespace\__loadI64($l0 + 24);
$t5 = namespace\__loadI64($l0 + 32);
F2109::run($t3, $t4, $t5);
return;
B13:
$t6 = namespace\__loadI32($l0 + 16);
$t7 = namespace\__loadI64($l0 + 24);
$t8 = namespace\__loadI64($l0 + 32);
F2109::run($t6, $t7, $t8);
return;
B6:
namespace\f64(($l0 + 8) & 0xFFFFFFFF);
return;
B5:
$t9 = namespace\__loadI32($l0 + 8);
$t10 = namespace\__loadI64($l0 + 16);
$t11 = namespace\__loadI64($l0 + 24);
F2109::run($t9, $t10, $t11);
return;
B4:
$t12 = namespace\__loadI32($l0 + 8);
$t13 = namespace\__loadI64($l0 + 16);
$t14 = namespace\__loadI64($l0 + 24);
F2109::run($t12, $t13, $t14);
return;
B3:
$t15 = namespace\__loadI32($l0 + 8);
$t16 = namespace\__loadI64($l0 + 16);
$t17 = namespace\__loadI64($l0 + 24);
F2109::run($t15, $t16, $t17);
return;
B2:
$t18 = namespace\__loadI32($l0 + 8);
$t19 = namespace\__loadI64($l0 + 16);
$t20 = namespace\__loadI64($l0 + 24);
F2104::run($t18, $t19, $t20);
B1:
}
}
