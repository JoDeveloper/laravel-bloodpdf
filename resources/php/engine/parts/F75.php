<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F75 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 64) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 80);
$l3 = $t0;
__storeI64($l2 + 152, $l3);
$t1 = __loadI64($l2 + 72);
$l4 = $t1;
__storeI64($l2 + 144, $l4);
$t2 = __loadI64($l2 + 64);
__storeI64($l2 + 136, $t2);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$t3 = ($l4 !== 0);
if ($t3) { break 1; }
$l4 = 1;
$l5 = 4607182418800017408;
$t4 = ($l3 < 1);
if ($t4) { break 2; }
F61::run(($l2 + 136) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 128, 0);
__storeI64($l2 + 120, 1);
__storeI32($l2 + 116, 0);
__storeI32($l2 + 112, 302843);
do {
do {
$t5 = F76::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t6 = $t5 & 1;
if ($t6) { break 1; }
F77::run(($l2 + 48) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF);
$t7 = __loadI64($l2 + 56);
$l5 = $t7;
$t8 = __loadI64($l2 + 48);
$l4 = $t8;
$t9 = __loadI64($l2 + 152);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
F78::run(($l2 + 24) & 0xFFFFFFFF, ($l2 + 136) & 0xFFFFFFFF, 0, __add64($l4, -1));
$t11 = __loadI64($l2 + 40);
$l3 = $t11;
__storeI64($l2 + 104, $l3);
$t12 = __loadI64($l2 + 32);
__storeI64($l2 + 96, $t12);
$t13 = __loadI64($l2 + 24);
__storeI64($l2 + 88, $t13);
do {
$t14 = __loadI64($l2 + 152);
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
F77::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 88) & 0xFFFFFFFF);
$t16 = __loadI64($l2 + 16);
$l6 = $t16;
$t17 = __loadI64($l2 + 8);
$l7 = $t17;
do {
$t18 = ($l3 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 88) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
$l5 = 0;
$t19 = ($l7 !== 1);
if ($t19) { break 2; }
$l5 = \unpack('q', \pack('e', (__fdiv((\unpack('e', \pack('q', $l6))[1]), (100.0)))))[1];
$l4 = 1;
break 2;
} while (false);
F61::run(($l2 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 8, $l5);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l2 + 160) & 0xFFFFFFFF;
}
}
