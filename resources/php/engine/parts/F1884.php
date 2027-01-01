<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1884 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 104, 0);
__storeI64($l3 + 96, 0);
__storeI64($l3 + 88, 0);
__storeI64($l3 + 64, 0);
__storeI64($l3 + 72, 0);
__storeI64($l3 + 80, 0);
F879::run(($l3 + 40) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l3 + 56);
$l4 = $t0;
$t1 = __loadI64($l3 + 48);
$l5 = $t1;
$l6 = $l5;
$t2 = __loadI32($l3 + 40);
$l7 = $t2;
$l1 = $l7;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l6 === 0);
if ($t3) { break 2; }
$t4 = __loadF64($l2);
$t5 = __loadF64($l2 + 8);
$t6 = __loadF64($l2 + 16);
$t7 = __loadF64($l2 + 24);
F1031::run(($l3 + 8) & 0xFFFFFFFF, $l1, $t4, $t5, $t6, $t7);
do {
$t8 = __loadI328U($l3 + 8);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$t10 = __loadF64($l3 + 24);
$l8 = $t10;
$t11 = __loadF64($l3 + 16);
$l9 = $t11;
do {
do {
do {
do {
do {
$t12 = __loadI328U($l3 + 32);
$t13 = ($t12 + 4294967295) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 3; } else { break 6; }
} while (false);
$t14 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeF64($t14, (($l9 < (0.0))) ? (0.0) : $l9);
$l10 = 0;
break 4;
} while (false);
$t15 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeI64($t15, 0);
$l10 = 0;
$t16 = (((int)(($l8 < (0.0)))) === 0);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = F74::run(($l3 + 88) & 0xFFFFFFFF, 8, 2052502799);
__storeF64($t17, $l9);
} while (false);
$t18 = F1003::run($l8);
$l10 = $t18;
} while (false);
$t19 = F74::run(($l3 + 64) & 0xFFFFFFFF, 2, 2052502799);
__storeI3216($t19, $l10);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F347::run($l7, $l5, $l4);
$t20 = __loadI64($l3 + 104);
__storeI64($l0 + 16, $t20);
$t21 = __loadI64($l3 + 96);
__storeI64($l0 + 8, $t21);
$t22 = __loadI64($l3 + 88);
__storeI64($l0, $t22);
$t23 = __loadI64($l3 + 64);
__storeI64($l0 + 24, $t23);
$t24 = __loadI64($l3 + 72);
__storeI64($l0 + 32, $t24);
$t25 = __loadI64($l3 + 80);
__storeI64($l0 + 40, $t25);
$__bloodpdfEngineG0 = ($l3 + 112) & 0xFFFFFFFF;
}
}
