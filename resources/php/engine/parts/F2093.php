<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2093 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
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
do {
$t0 = __loadI328U($l4 + 24);
$t1 = $t0;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 2; } else { break 9; }
} while (false);
__storeI64($l5 + 152, 0);
__storeI64($l5 + 144, 3);
__storeI32($l5 + 140, 0);
__storeI32($l5 + 136, 266003);
$t2 = __loadI64($l4);
$l6 = $t2;
$t3 = __loadI64($l4 + 8);
F2089::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l6, $t3, ($l5 + 136) & 0xFFFFFFFF);
$l4 = ($l5 + 16) & 0xFFFFFFFF;
$t4 = __loadI328U($l5 + 8);
$t5 = $t4;
if ($t5) { break 9; }
$t6 = __loadI64($l4 + 16);
$l7 = $t6;
__storeI64($l5 + 328, $l7);
$t7 = __loadI64($l4 + 8);
__storeI64($l5 + 320, $t7);
$t8 = __loadI64($l4);
__storeI64($l5 + 312, $t8);
do {
$t9 = ($l7 < 1);
if ($t9) { break 1; }
F61::run(($l5 + 312) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 128, 0);
__storeI64($l5 + 120, 3);
__storeI32($l5 + 116, 0);
__storeI32($l5 + 112, 266003);
F2081::run($l0, $l1, $l2, $l3, $l6, ($l5 + 112) & 0xFFFFFFFF);
break 13;
} while (false);
$t10 = __loadI64($l4);
$l6 = $t10;
__storeI64($l3, $l6);
F289::run(($l5 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 0, 128);
$l4 = ($l5 + 16) & 0xFFFFFFFF;
$t11 = __loadI328U($l5 + 8);
$t12 = $t11;
if ($t12) { break 9; }
__copy($__bloodpdfEngineM, ($l5 + 256) & 0xFFFFFFFF, $l4, 56);
do {
$t13 = __loadI328U($l5 + 256);
$t14 = ($t13 < 2);
if ($t14) { break 1; }
F292::run(($l5 + 256) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 104, 0);
__storeI64($l5 + 96, 12);
__storeI32($l5 + 92, 0);
__storeI32($l5 + 88, 270024);
F2081::run($l0, $l1, $l2, $l3, $l6, ($l5 + 88) & 0xFFFFFFFF);
break 12;
} while (false);
$t15 = __loadI64($l4);
$l2 = $t15;
$l6 = __add64($l2, 1);
$t16 = (((int)(($l6 === 0))) === 0);
if ($t16) { break 10; }
F38::run(1635683855, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = __loadI64($l4);
$l2 = $t17;
$l6 = __add64($l2, 1);
$t18 = (((int)(($l6 === 0))) === 0);
if ($t18) { break 8; }
F38::run(1635683855, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l5 + 248, 0);
__storeI64($l5 + 240, 3);
__storeI32($l5 + 236, 0);
__storeI32($l5 + 232, 266003);
$t19 = __loadI64($l4);
F2084::run($l0, $l1, $l2, $l3, $t19, ($l5 + 232) & 0xFFFFFFFF);
break 9;
} while (false);
__storeI64($l5 + 224, 0);
__storeI64($l5 + 216, 3);
__storeI32($l5 + 212, 0);
__storeI32($l5 + 208, 272567);
$t20 = __loadI64($l4);
F2084::run($l0, $l1, $l2, $l3, $t20, ($l5 + 208) & 0xFFFFFFFF);
break 8;
} while (false);
__storeI64($l5 + 200, 0);
__storeI64($l5 + 192, 10);
__storeI32($l5 + 188, 0);
__storeI32($l5 + 184, 272545);
$t21 = __loadI64($l4);
F2084::run($l0, $l1, $l2, $l3, $t21, ($l5 + 184) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l5 + 176, 0);
__storeI64($l5 + 168, 10);
__storeI32($l5 + 164, 0);
__storeI32($l5 + 160, 272556);
$t22 = __loadI64($l4);
F2084::run($l0, $l1, $l2, $l3, $t22, ($l5 + 160) & 0xFFFFFFFF);
break 6;
} while (false);
F45::run(1635683855, 4294967295);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 4;
} while (false);
__copy($__bloodpdfEngineM, $l0, $l4, 72);
break 3;
} while (false);
__storeI64($l3, $l6);
$t23 = __loadI64($l4 + 16);
F2083::run($l0, $l2, 0, $t23);
break 2;
} while (false);
__storeI64($l3, $l6);
$t24 = __loadI64($l4 + 16);
F2083::run($l0, $l2, 1, $t24);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 336) & 0xFFFFFFFF;
}
}
