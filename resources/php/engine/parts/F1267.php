<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1267 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l7 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI64($l0 + 32);
$l8 = $t0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l8 === 0);
if ($t1) { break 2; }
do {
$t2 = __loadI32($l0 + 24);
$t3 = __loadI328U((($t2 + $l9) & 0xFFFFFFFF));
$t4 = ($t3 < 2);
if ($t4) { break 1; }
__storeI328($l5, 0);
__storeI328($l3, 1);
} while (false);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t5 = __loadI64($l0 + 8);
$l10 = $t5;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t6 = ($l11 === $l10);
if ($t6) { break 1; }
$t7 = __loadI32($l0);
$l12 = ($t7 + (((($l11 & 0xFFFFFFFF)) << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = __loadI64($l12 + 80);
$l8 = $t8;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l8 === 0);
if ($t9) { break 2; }
__storeI64($l7 + 24, 0);
__storeI64($l7 + 16, 5);
__storeI32($l7 + 12, 0);
__storeI32($l7 + 8, 265447);
do {
$t10 = __loadI32($l12 + 72);
$t11 = F674::run(($t10 + $l9) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
__storeI328($l5, 0);
} while (false);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t13 = __loadI64($l12 + 104);
$l13 = $t13;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l14 === $l13);
if ($t14) { break 3; }
$l9 = ($l14 & 0xFFFFFFFF);
$l14 = __add64($l14, 1);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t15 = __loadI32($l12 + 96);
$l15 = ($t15 + (__mul32($l9, 40))) & 0xFFFFFFFF;
$t16 = __loadI328U($l15);
$t17 = $t16;
if ($t17 === 0) { break 5; } elseif ($t17 === 1) { break 7; } elseif ($t17 === 2) { break 7; } elseif ($t17 === 3) { break 2; } elseif ($t17 === 4) { break 2; } elseif ($t17 === 5) { break 2; } elseif ($t17 === 6) { break 6; } elseif ($t17 === 7) { break 1; } elseif ($t17 === 8) { break 2; } elseif ($t17 === 9) { break 2; } elseif ($t17 === 10) { continue 11; } elseif ($t17 === 11) { break 8; } elseif ($t17 === 12) { break 8; } elseif ($t17 === 13) { break 8; } elseif ($t17 === 14) { break 8; } elseif ($t17 === 15) { break 8; } elseif ($t17 === 16) { break 8; } elseif ($t17 === 17) { break 8; } elseif ($t17 === 18) { break 8; } elseif ($t17 === 19) { break 8; } elseif ($t17 === 20) { break 8; } elseif ($t17 === 21) { break 8; } elseif ($t17 === 22) { break 3; } elseif ($t17 === 23) { break 3; } elseif ($t17 === 24) { break 3; } elseif ($t17 === 25) { break 4; } elseif ($t17 === 26) { continue 11; } else { break 8; }
} while (false);
__storeI328($l2, 1);
__storeI328($l1, 1);
$l9 = 0;
__storeI328($l5, 0);
$t18 = __loadI64($l15 + 24);
$l8 = $t18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l8 === 0);
if ($t19) { continue 11; }
$t20 = __loadI32($l15 + 16);
F1267::run(($t20 + $l9) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l5, 0);
__storeI328($l4, 1);
continue 9;
} while (false);
$t21 = __loadI64($l15 + 16);
$l8 = $t21;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t22 = ($l8 === 0);
if ($t22) { continue 9; }
$t23 = __loadI32($l15 + 8);
F1267::run(($t23 + $l9) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l9 = 0;
__storeI328($l5, 0);
__storeI328($l3, 1);
$t24 = __loadI64($l15 + 16);
$l8 = $t24;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t25 = ($l8 === 0);
if ($t25) { continue 8; }
$t26 = __loadI32($l15 + 8);
F1267::run(($t26 + $l9) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 88) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI328($l6, 1);
__storeI328($l1, 1);
continue 6;
} while (false);
$t27 = __loadI32($l15 + 12);
$l16 = $t27;
$t28 = __loadI32($l15 + 8);
$l9 = $t28;
__storeI328($l1, 1);
$l8 = 0;
$l17 = ($l15 + 24) & 0xFFFFFFFF;
$t29 = __loadI64($l17);
$t30 = ($t29 !== 0);
if ($t30) { break 3; }
$t31 = ($l9 !== 2);
if ($t31) { break 3; }
$t32 = ($l16 > 1);
if ($t32) { break 3; }
break 4;
} while (false);
__storeI328($l2, 1);
__storeI328($l1, 1);
} while (false);
__storeI328($l5, 0);
continue 3;
} while (false);
__storeI328($l5, 0);
$t33 = __loadI64($l17);
$l8 = $t33;
} while (false);
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l8 === 0);
if ($t34) { continue 2; }
$t35 = __loadI32($l15 + 16);
F1267::run(($t35 + $l9) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 80) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l7 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l11 = __add64($l11, 1);
continue 1;
}
}
}
