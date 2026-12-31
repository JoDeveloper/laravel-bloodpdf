<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1023 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F64::run(($l4 + 40) & 0xFFFFFFFF, $l1);
do {
do {
do {
$t0 = __loadI64($l4 + 48);
$l5 = $t0;
$t1 = !__ltu64((__add64($l5, -3)), -2);
if ($t1) { break 1; }
$t2 = __loadI32($l4 + 40);
$t3 = __loadI64($l4 + 56);
F69::run($t2, $l5, $t3);
break 2;
} while (false);
$t4 = __loadI32($l4 + 40);
$l1 = $t4;
F82::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l2);
do {
$t5 = __loadI328U($l4 + 8);
$t6 = ($t5 === 1);
if ($t6) { break 1; }
$t7 = __loadI64($l4 + 56);
F69::run($l1, $l5, $t7);
break 2;
} while (false);
$t8 = __loadF64($l4 + 24);
$l6 = $t8;
$t9 = __loadF64($l4 + 16);
$l7 = $t9;
do {
do {
do {
do {
do {
do {
$t10 = __loadI328U($l4 + 32);
$t11 = ($t10 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { break 3; } elseif ($t11 === 1) { break 1; } elseif ($t11 === 2) { break 2; } else { break 6; }
} while (false);
$l7 = 0.0;
$t12 = ($l6 < (0.0));
if ($t12) { break 3; }
} while (false);
$t13 = F1024::run($l6);
$l8 = $t13;
break 3;
} while (false);
$l8 = 0;
$t14 = (((int)(($l7 < (0.0)))) === 0);
if ($t14) { break 2; }
} while (false);
$t15 = __loadI64($l4 + 56);
F69::run($l1, $l5, $t15);
break 3;
} while (false);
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
do {
do {
do {
$t16 = ($l5 !== 2);
if ($t16) { break 1; }
F82::run(($l4 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF, $l2);
$t17 = __loadI64($l4 + 56);
F69::run($l1, 2, $t17);
$l1 = 0;
$t18 = __loadI328U($l4 + 8);
$t19 = ($t18 !== 1);
if ($t19) { break 16; }
$t20 = __loadF64($l4 + 24);
$l9 = $t20;
$t21 = __loadF64($l4 + 16);
$l6 = $t21;
$t22 = __loadI328U($l4 + 32);
$l2 = $t22;
$t23 = ($l2 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 2; } elseif ($t23 === 1) { break 3; } elseif ($t23 === 2) { break 4; } else { break 16; }
} while (false);
$t24 = __loadI64($l4 + 56);
F69::run($l1, $l5, $t24);
$t25 = $l3 & 255;
if ($t25 === 0) { break 5; } elseif ($t25 === 1) { break 6; } elseif ($t25 === 2) { break 7; } elseif ($t25 === 3) { break 8; } else { break 5; }
} while (false);
$t26 = ($l6 < (0.0));
if ($t26) { break 14; }
$l10 = (($l2 === 2)) ? (0.0) : (__f32($l6));
$l1 = 0;
break 3;
} while (false);
$t27 = ($l9 < (0.0));
if ($t27) { break 13; }
} while (false);
$l10 = (($l2 === 2)) ? (0.0) : (__f32($l6));
$t28 = F1024::run($l9);
$l1 = $t28;
} while (false);
do {
do {
do {
do {
$t29 = $l3 & 255;
if ($t29 === 0) { break 1; } elseif ($t29 === 1) { break 2; } elseif ($t29 === 2) { break 3; } elseif ($t29 === 3) { break 4; } else { break 1; }
} while (false);
__storeI3216($l0 + 56, $l1);
__storeI3216($l0 + 48, $l8);
__storeF32($l0 + 32, $l10);
break 11;
} while (false);
__storeI3216($l0 + 58, $l1);
__storeI3216($l0 + 50, $l8);
__storeF32($l0 + 36, $l10);
break 9;
} while (false);
__storeI3216($l0 + 60, $l1);
__storeI3216($l0 + 52, $l8);
__storeF32($l0 + 40, $l10);
break 7;
} while (false);
__storeI3216($l0 + 62, $l1);
__storeI3216($l0 + 54, $l8);
__storeF32($l0 + 44, $l10);
break 5;
} while (false);
__storeI3216($l0 + 56, 0);
__storeI3216($l0 + 48, $l8);
__storeI32($l0 + 32, 3212836864);
break 7;
} while (false);
__storeI3216($l0 + 58, 0);
__storeI3216($l0 + 50, $l8);
__storeI32($l0 + 36, 3212836864);
break 5;
} while (false);
__storeI3216($l0 + 60, 0);
__storeI3216($l0 + 52, $l8);
__storeI32($l0 + 40, 3212836864);
break 3;
} while (false);
__storeI3216($l0 + 62, 0);
__storeI3216($l0 + 54, $l8);
__storeI32($l0 + 44, 3212836864);
} while (false);
__storeF64($l0 + 24, $l7);
$l1 = 1;
break 6;
} while (false);
__storeF64($l0 + 16, $l7);
$l1 = 1;
break 5;
} while (false);
__storeF64($l0 + 8, $l7);
$l1 = 1;
break 4;
} while (false);
__storeF64($l0, $l7);
$l1 = 1;
break 3;
} while (false);
$t30 = __loadI64($l4 + 56);
F69::run($l1, $l5, $t30);
} while (false);
$l1 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 64) & 0xFFFFFFFF;
return $l1;
}
}
