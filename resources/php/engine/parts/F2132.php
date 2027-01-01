<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2132 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
F880::run(($l5 + 40) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l5 + 56);
$l6 = $t0;
$t1 = __loadI32($l5 + 40);
$l1 = $t1;
do {
do {
do {
$t2 = __loadI64($l5 + 48);
$l7 = $t2;
$t3 = !__ltu64((__add64($l7, -3)), -2);
if ($t3) { break 1; }
F347::run($l1, $l7, $l6);
break 2;
} while (false);
$t4 = F832::run($l1, 1246560);
$l8 = $t4;
do {
do {
do {
do {
do {
do {
$t5 = ($l7 !== 2);
if ($t5) { break 1; }
do {
$l9 = ($l1 + (__mul32((($l8 ^ 4294967295) & 1), 24))) & 0xFFFFFFFF;
$t6 = F832::run($l9, 1246560);
$t7 = $t6 & 1;
if ($t7) { break 1; }
F347::run($l1, 2, $l6);
break 8;
} while (false);
$t8 = __loadI64($l9 + 16);
$l10 = $t8;
$t9 = __loadI64($l9 + 8);
$l10 = (($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t9;
$l11 = __add64($l10, -1);
$t10 = __ltu64($l10, $l11);
if ($t10) { break 4; }
F67::run(($l5 + 16) & 0xFFFFFFFF, $l9, 0, $l11);
$t11 = __loadI64($l5 + 32);
$l10 = $t11;
__storeI64($l5 + 80, $l10);
$t12 = __loadI64($l5 + 24);
__storeI64($l5 + 72, $t12);
$t13 = __loadI64($l5 + 16);
__storeI64($l5 + 64, $t13);
F834::run($l5, ($l5 + 64) & 0xFFFFFFFF);
$t14 = __loadI64($l5 + 8);
$l12 = $t14;
$t15 = __loadI64($l5);
$l11 = $t15;
do {
$t16 = ($l10 < 1);
if ($t16) { break 1; }
F64::run(($l5 + 64) & 0xFFFFFFFF);
} while (false);
do {
$t17 = ($l11 !== 1);
if ($t17) { break 1; }
$l13 = \unpack('e', \pack('q', $l12))[1];
$t18 = ($l13 < (0.0));
if ($t18) { break 4; }
$t19 = ($l13 > (100.0));
if ($t19) { break 4; }
$l13 = __fdiv($l13, (100.0));
break 3;
} while (false);
F347::run($l1, 2, $l6);
break 7;
} while (false);
$l13 = -1.0;
$t20 = $l8 & 1;
if ($t20) { break 5; }
} while (false);
$t21 = !__ltu64(($l8 & 1), $l7);
if ($t21) { break 3; }
$l9 = 1;
F2133::run(($l5 + 128) & 0xFFFFFFFF, ($l1 + (__mul32(($l8 & 1), 24))) & 0xFFFFFFFF, $l2, $l3, $l4);
F347::run($l1, $l7, $l6);
$t22 = __loadI328U($l5 + 128);
$t23 = ($t22 !== 1);
if ($t23) { break 5; }
__copy($__bloodpdfEngineM, ($l5 + 88) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF, 40);
__copy($__bloodpdfEngineM, ($l0 + 8) & 0xFFFFFFFF, ($l5 + 88) & 0xFFFFFFFF, 40);
__storeF64($l0 + 48, $l13);
break 6;
} while (false);
F347::run($l1, 2, $l6);
break 4;
} while (false);
F45::run(340640127, 52);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(340640127, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F347::run($l1, 1, $l6);
} while (false);
$l9 = 0;
} while (false);
__storeI328($l0, $l9);
$__bloodpdfEngineG0 = ($l5 + 176) & 0xFFFFFFFF;
}
}
