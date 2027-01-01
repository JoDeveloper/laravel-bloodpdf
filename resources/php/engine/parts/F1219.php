<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1219 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l10 = 0;
$l11 = 4000000000;
$l12 = 0;
$l13 = $l6 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l12);
if ($t0) { break 2; }
do {
do {
do {
do {
$t1 = !__ltu64($l4, $l5);
if ($t1) { break 1; }
$t2 = F1217::run($l3, $l4, $l5, $l6);
$t3 = $t2 & 1;
if ($t3) { break 2; }
break 3;
} while (false);
do {
do {
do {
$t4 = $l13;
if ($t4 === 0) { break 4; } elseif ($t4 === 1) { break 1; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 3; } else { break 4; }
} while (false);
$t5 = __loadI328U((($l6 + 61) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 3; }
break 4;
} while (false);
$t7 = __loadI328U((($l6 + 62) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 2; }
break 3;
} while (false);
$t9 = __loadI328U((($l6 + 61) & 0xFFFFFFFF));
$t10 = $t9;
if ($t10) { break 2; }
$t11 = __loadI328U((($l6 + 62) & 0xFFFFFFFF));
$t12 = $t11;
if ($t12) { break 2; }
} while (false);
$t13 = __loadI3216U((($l6 + 56) & 0xFFFFFFFF));
$t14 = __loadI3216U((($l6 + 58) & 0xFFFFFFFF));
$t15 = __loadI328U((($l6 + 60) & 0xFFFFFFFF));
$t16 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$t17 = F1220::run($l7, $l8, $l9, $t13, $t14, $t15, $t16);
$l14 = $t17;
$t18 = ($l14 < $l11);
if ($t18) { break 2; }
} while (false);
$l12 = __add64($l12, 1);
$l6 = ($l6 + 64) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l12 = __add64($l12, 1);
$t19 = __loadF64($l6 + 48);
$l15 = $t19;
$t20 = __loadF64($l6 + 40);
$l16 = $t20;
$t21 = __loadF64($l6 + 32);
$l17 = $t21;
$l10 = 1;
$l11 = $l14;
continue 2;
} while (false);
break;
}
__storeF64($l0 + 24, $l15);
__storeF64($l0 + 16, $l16);
__storeF64($l0 + 8, $l17);
__storeI328($l0, $l10);
}
}
