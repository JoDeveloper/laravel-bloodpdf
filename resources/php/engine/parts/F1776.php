<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1776 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 104, 0);
__storeI64($l2 + 96, 1);
__storeI32($l2 + 92, 0);
__storeI32($l2 + 88, 302843);
do {
do {
$t0 = F76::run($l1, ($l2 + 88) & 0xFFFFFFFF);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
do {
$t2 = __loadI64($l1 + 16);
$l3 = $t2;
$t3 = __loadI64($l1 + 8);
$l3 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t3;
$l4 = __add64($l3, -1);
$t4 = __ltu64($l3, $l4);
if ($t4) { break 1; }
$l3 = 0;
F78::run(($l2 + 24) & 0xFFFFFFFF, $l1, 0, $l4);
$t5 = __loadI64($l2 + 40);
$l4 = $t5;
__storeI64($l2 + 80, $l4);
$t6 = __loadI64($l2 + 32);
__storeI64($l2 + 72, $t6);
$t7 = __loadI64($l2 + 24);
__storeI64($l2 + 64, $t7);
F77::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 64) & 0xFFFFFFFF);
$t8 = __loadI64($l2 + 16);
$l5 = $t8;
$t9 = __loadI64($l2 + 8);
$l6 = $t9;
do {
$t10 = ($l4 < 1);
if ($t10) { break 1; }
F61::run(($l2 + 64) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
$t11 = ($l6 !== 1);
if ($t11) { break 3; }
$l4 = \unpack('q', \pack('e', (__fdiv((\unpack('e', \pack('q', $l5))[1]), (100.0)))))[1];
$l3 = 1;
break 3;
} while (false);
F38::run(68088602, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F77::run(($l2 + 48) & 0xFFFFFFFF, $l1);
$t12 = __loadI64($l2 + 56);
$l4 = $t12;
$t13 = __loadI64($l2 + 48);
$l3 = $t13;
} while (false);
__storeI64($l0 + 8, $l4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 112) & 0xFFFFFFFF;
}
}
