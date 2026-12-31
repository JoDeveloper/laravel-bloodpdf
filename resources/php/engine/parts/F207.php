<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F207 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F208::run(($l2 + 32) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = __loadI328U($l2 + 32);
$t1 = ($t0 !== 1);
if ($t1) { break 1; }
$l3 = ($l2 + 57) & 0xFFFFFFFF;
$l4 = ($l1 + 112) & 0xFFFFFFFF;
$t2 = __loadF64($l2 + 48);
$l5 = $t2;
$t3 = __loadF64($l2 + 40);
$l6 = $t3;
$t4 = __loadI328U($l2 + 56);
$l7 = $t4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F205::run($l1);
do {
do {
$t5 = __loadI64($l1 + 168);
$l8 = $t5;
$t6 = __loadI64($l1 + 128);
$l9 = $t6;
$t7 = __loadI64($l1 + 120);
$l10 = (int)(($l9 < -6917529027641081856));
$t8 = !__ltu64($l8, (($l10) ? ((__shru64($l9, 56)) & 31) : $t7));
if ($t8) { break 1; }
do {
$t9 = __loadI32($l4);
$t10 = __loadI328U((((($l10) ? $l4 : $t9) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = ($l10 + 4294967253) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 1; } else { break 2; }
} while (false);
__storeI64($l1 + 168, __add64($l8, 1));
F208::run($l2, $l1);
$t12 = __loadI328U($l2);
$t13 = ($t12 === 1);
if ($t13) { break 2; }
__storeI328($l0, 0);
break 5;
} while (false);
__storeF64($l0 + 8, $l6);
__storeI328($l0 + 24, $l7);
__storeI328($l0, 1);
__storeF64($l0 + 16, $l5);
$t14 = __loadI32($l3);
__storeI32($l0 + 25, $t14);
$t15 = __loadI32($l3 + 3);
__storeI32($l0 + 28, $t15);
break 4;
} while (false);
do {
$t16 = __loadI328U($l2 + 24);
$l11 = $t16;
$t17 = ($l11 ^ $l7) & 1;
if ($t17) { break 1; }
$l7 = ($l11 & $l7) & 1;
$t18 = __loadF64($l2 + 8);
$l12 = $t18;
$l10 = (int)(($l10 === 43));
$l6 = $l6 + (($l10) ? $l12 : (-$l12));
$t19 = __loadF64($l2 + 16);
$l12 = $t19;
$l5 = $l5 + (($l10) ? $l12 : (-$l12));
continue 2;
} while (false);
break;
}
__storeI328($l0, 0);
break 2;
} while (false);
__storeI328($l0, 0);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 64) & 0xFFFFFFFF;
}
}
