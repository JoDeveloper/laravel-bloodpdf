<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2712 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI64($l4);
$l6 = $t0;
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
$t1 = __loadI328U($l4 + 24);
$t2 = ($t1 + 4294967295) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 7; } elseif ($t2 === 6) { break 8; } else { break 1; }
} while (false);
__storeI64($l3, $l6);
F177::run($l5, $l1, $l2, $l3, 0, 128);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
$t3 = __loadI328U($l5);
$t4 = $t3;
if ($t4) { break 9; }
__copy($__bloodpdfEngineM, ($l5 + 80) & 0xFFFFFFFF, $l4, 56);
do {
$t5 = __loadI328U($l5 + 80);
$t6 = ($t5 < 2);
if ($t6) { break 1; }
F180::run(($l5 + 80) & 0xFFFFFFFF);
} while (false);
F2667::run($l0, $l1, $l2, $l3, $l6, 1276344);
break 12;
} while (false);
$l2 = __add64($l6, 1);
$t7 = (((int)(($l2 === 0))) === 0);
if ($t7) { break 7; }
F45::run(1635683855, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = __add64($l6, 1);
$t8 = (((int)(($l2 === 0))) === 0);
if ($t8) { break 9; }
F45::run(1635683855, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F2713::run($l0, $l1, $l2, $l3, $l6, 1276296);
break 9;
} while (false);
F2713::run($l0, $l1, $l2, $l3, $l6, 1276272);
break 8;
} while (false);
F2713::run($l0, $l1, $l2, $l3, $l6, 1276248);
break 7;
} while (false);
F2713::run($l0, $l1, $l2, $l3, $l6, 1276224);
break 6;
} while (false);
__storeI64($l3, $l6);
$t9 = __loadI64($l4 + 8);
F2700::run($l5, $l1, $l2, $l3, $l6, $t9, 1276296);
$l4 = ($l5 + 8) & 0xFFFFFFFF;
$t10 = __loadI328U($l5);
$t11 = ($t10 === 0);
if ($t11) { break 3; }
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 5;
} while (false);
__storeI64($l3, $l2);
$t12 = __loadI64($l4 + 16);
F2714::run($l0, $l6, 1, $t12);
break 4;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 3;
} while (false);
$t13 = __loadI64($l4 + 16);
$l7 = $t13;
__storeI64($l5 + 152, $l7);
$t14 = __loadI64($l4 + 8);
__storeI64($l5 + 144, $t14);
$t15 = __loadI64($l4);
__storeI64($l5 + 136, $t15);
do {
$t16 = ($l7 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 136) & 0xFFFFFFFF);
} while (false);
F2667::run($l0, $l1, $l2, $l3, $l6, 1276296);
break 2;
} while (false);
__storeI64($l3, $l2);
$t17 = __loadI64($l4 + 16);
F2714::run($l0, $l6, 0, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 160) & 0xFFFFFFFF;
}
}
