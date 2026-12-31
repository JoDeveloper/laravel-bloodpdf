<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1369 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? ((__shru64($l2, 56)) & 31) : $t1;
$l2 = $l4;
$t2 = __loadI32($l0);
$l5 = ($l3) ? $l0 : $t2;
$l0 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$l2 = __add64($l2, -1);
$t4 = __loadI328U($l0);
$l3 = $t4;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t5 = ($l3 <= 213);
if ($t5) { continue 1; }
break;
}
do {
$t6 = __loadI328S($l5);
$t7 = (__s32($t6) <= __s32(4294967231));
if ($t7) { break 1; }
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, $l4);
__storeI32($l1 + 8, $l5);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = F112::run(($l1 + 8) & 0xFFFFFFFF);
$l0 = $t8;
$t9 = ($l0 === 1114112);
if ($t9) { break 3; }
$t10 = F1609::run($l0);
$t11 = (($t10 & 1) === 0);
if ($t11) { continue 1; }
$l3 = ($l0 + 4294965520) & 0xFFFFFFFF;
$l5 = 1;
$t12 = ((($l0 + 4294965664) & 0xFFFFFFFF) < 10);
if ($t12) { continue 1; }
$t13 = ($l3 >= 10);
if ($t13) { break 4; }
continue 1;
}
} while (false);
F46::run(1414180788, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l5;
}
}
