<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2007 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
do {
$t0 = ($l2 !== 0);
if ($t0) { break 1; }
F1216::run(($l7 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
$t1 = __loadI64($l7 + 24);
$l6 = $t1;
$t2 = __loadI64($l7 + 16);
$l8 = $t2;
$t3 = __loadI32($l7 + 12);
$l9 = $t3;
$t4 = __loadI32($l7 + 8);
$l10 = $t4;
break 2;
} while (false);
$t5 = __ltu64(281474976710655, $l2);
if ($t5) { break 2; }
$t6 = !__ltu64($l5, (__sub64(281474976710656, $l2)));
if ($t6) { break 2; }
do {
$l8 = __add64($l2, $l5);
$t7 = __ltu64(23, $l8);
if ($t7) { break 1; }
$t8 = F2008::run($l1, $l2, $l4, 0, (__ltu64($l8, 8)) ? $l8 : 8);
$l5 = $t8;
$l6 = 0;
$l11 = 0;
do {
$t9 = __ltu64($l8, 9);
if ($t9) { break 1; }
$t10 = F2008::run($l1, $l2, $l4, 8, __add64(((__ltu64($l8, 16)) ? $l8 : 16), -8));
$l6 = $t10;
do {
$t11 = !__ltu64($l8, 17);
if ($t11) { break 1; }
$l11 = 0;
break 2;
} while (false);
$t12 = F2008::run($l1, $l2, $l4, 16, __add64($l8, -16));
$l11 = $t12;
} while (false);
$l2 = (($l8 << (56 & 63)) | $l11) | (PHP_INT_MIN);
$l9 = ((int)(($l5 === 0))) & ((int)(__ltu64(-6917529027641081857, $l2)));
$l8 = ($l9) ? 0 : $l6;
do {
$t13 = __ltu64($l2, -6917529027641081856);
if ($t13) { break 1; }
$t14 = !__ltu64($l8, 2147483648);
if ($t14) { break 5; }
} while (false);
$l6 = ($l9) ? 0 : $l2;
$l10 = ($l9) ? 309766 : (($l5 & 0xFFFFFFFF));
$l9 = ($l9) ? 0 : (((__shru64($l5, 32)) & 0xFFFFFFFF));
break 2;
} while (false);
F2009::run(($l7 + 32) & 0xFFFFFFFF, $l8, $l6);
$t15 = __loadI64($l7 + 40);
$l6 = $t15;
$t16 = __loadI64($l7 + 32);
$l11 = $t16;
F2010::run($l11, $l1, $l2);
F2010::run(__add64($l11, $l2), $l4, $l5);
do {
$t17 = ($l6 < -6917529027641081856);
if ($t17) { break 1; }
$t18 = ((int)(__ltu64(2147483647, $l8))) | ((int)(($l6 > 2147483647)));
if ($t18) { break 4; }
} while (false);
$l10 = ($l11 & 0xFFFFFFFF);
$l9 = 0;
} while (false);
do {
$t19 = ($l1 === 0);
if ($t19) { break 1; }
$t20 = ($l3 < 1);
if ($t20) { break 1; }
$t21 = (((int)((($l1 & 7) === 0))) === 0);
if ($t21) { break 4; }
F15::run(($l1 & 0xFFFFFFFF));
} while (false);
__storeI32($l0, $l10);
__storeI32($l0 + 4, $l9);
__storeI64($l0 + 8, $l8);
__storeI64($l0 + 16, $l6);
$__bloodpdfEngineG0 = ($l7 + 48) & 0xFFFFFFFF;
return;
} while (false);
F22::run(7, $l6);
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F22::run(19, 0);
throw new \RuntimeException('wasm trap: unreachable');
}
}
