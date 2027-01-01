<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2109 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 56) & 0xFFFFFFFF, $l0);
$t0 = __loadI64($l2 + 72);
$l3 = $t0;
__storeI64($l2 + 120, $l3);
$t1 = __loadI64($l2 + 64);
$l4 = $t1;
__storeI64($l2 + 112, $l4);
$t2 = __loadI64($l2 + 56);
__storeI64($l2 + 104, $t2);
do {
do {
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $l4;
$t3 = ($l4 !== 0);
if ($t3) { break 1; }
$t4 = ($l3 < 1);
if ($t4) { break 2; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
$t5 = F832::run(($l2 + 104) & 0xFFFFFFFF, 1229352);
$t6 = $t5 & 1;
if ($t6) { break 1; }
F834::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF);
$t7 = __loadI64($l2 + 48);
$l4 = $t7;
$t8 = __loadI64($l2 + 40);
$l3 = $t8;
$t9 = __loadI64($l2 + 120);
$t10 = ($t9 >= 1);
if ($t10) { break 2; }
break 3;
} while (false);
do {
$l3 = __add64($l4, -2);
$t11 = __ltu64($l4, $l3);
if ($t11) { break 1; }
F67::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 104) & 0xFFFFFFFF, 0, $l3);
$t12 = __loadI64($l2 + 32);
$l3 = $t12;
__storeI64($l2 + 96, $l3);
$t13 = __loadI64($l2 + 24);
__storeI64($l2 + 88, $t13);
$t14 = __loadI64($l2 + 16);
__storeI64($l2 + 80, $t14);
do {
$t15 = __loadI64($l2 + 120);
$t16 = ($t15 < 1);
if ($t16) { break 1; }
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
F834::run($l2, ($l2 + 80) & 0xFFFFFFFF);
$t17 = __loadI64($l2 + 8);
$l4 = $t17;
$t18 = __loadI64($l2);
$l5 = $t18;
do {
$t19 = ($l3 < 1);
if ($t19) { break 1; }
F64::run(($l2 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = (($l5 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
break 4;
} while (false);
F45::run(61489255, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run(($l2 + 104) & 0xFFFFFFFF);
} while (false);
$l1 = (($l3 === 0)) ? (0.0) : (\unpack('e', \pack('q', $l4))[1]);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
return $l1;
}
}
